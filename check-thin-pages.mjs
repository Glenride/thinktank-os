#!/usr/bin/env node
// check-thin-pages.mjs — fail if a page component carries a long visible
// text block outside a collapsible control.
//
// D'Vaughn's thin-page rule, enforced by numbers (Nov 29, 2026):
//   - No visible text block longer than 2 sentences or ~40 words outside
//     a <details> collapsible.
//   - Hero (the <section> holding the <h1>): headline + at most ONE short
//     supporting line + the tagline + CTAs — at most 2 <p> elements.
//
// Usage:
//   node check-thin-pages.mjs [file.jsx ...]
// With no arguments it scans the homepage and About page components.
// Exit 0 = thin. Exit 1 = violation found (listed on stdout).
//
// Heuristic, not a parser: it reads JSX text nodes and prose string
// literals (data-array copy), skips <details> content, comments, class
// strings, paths, and URLs. Sentence counting ignores common
// abbreviations (U.S., e.g., Dr., ...).

import { readFileSync } from 'node:fs';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = dirname(fileURLToPath(import.meta.url));
const MAX_WORDS = 40;
const MAX_SENTENCES = 2;
const MAX_HERO_PARAGRAPHS = 2; // one supporting line + the tagline

const DEFAULT_FILES = [
    'resources/js/Pages/Home/Landing.jsx',
    'resources/js/Pages/About.jsx',
];

const files = process.argv.slice(2).length
    ? process.argv.slice(2)
    : DEFAULT_FILES;

function decodeEntities(text) {
    return text
        .replace(/&apos;/g, "'")
        .replace(/&quot;/g, '"')
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&nbsp;/g, ' ');
}

function normalize(text) {
    return decodeEntities(text).replace(/\s+/g, ' ').trim();
}

function wordCount(text) {
    return text ? text.split(/\s+/).filter(Boolean).length : 0;
}

function sentenceCount(text) {
    const cleaned = text.replace(
        /\b(U\.S\.A\.|U\.S\.|e\.g\.|i\.e\.|Dr\.|Mr\.|Mrs\.|Ms\.|vs\.|No\.)/g,
        (m) => m.replace(/\./g, ''),
    );
    const marks = cleaned.match(/[.!?]+(?=\s|$)/g);
    return Math.max(marks ? marks.length : 0, text ? 1 : 0);
}

function stripComments(src) {
    return src
        .replace(/\{\/\*[\s\S]*?\*\/\}/g, '') // JSX comments
        .replace(/\/\*[\s\S]*?\*\//g, '') // block comments
        .replace(/^\s*\/\/.*$/gm, ''); // whole-line // comments
}

function stripDetails(src) {
    let out = src;
    for (;;) {
        const open = out.indexOf('<details');
        if (open === -1) return out;
        let depth = 0;
        let i = open;
        let end = -1;
        while (i < out.length) {
            const nextOpen = out.indexOf('<details', i);
            const nextClose = out.indexOf('</details>', i);
            if (nextClose === -1) return out; // unbalanced; leave as-is
            if (nextOpen !== -1 && nextOpen < nextClose) {
                depth++;
                i = nextOpen + '<details'.length;
            } else {
                depth--;
                i = nextClose + '</details>'.length;
                if (depth === 0) {
                    end = i;
                    break;
                }
            }
        }
        if (end === -1) return out;
        out = out.slice(0, open) + ' ' + out.slice(end);
    }
}

function lineOf(src, index) {
    return src.slice(0, index).split('\n').length;
}

function checkBlock(violations, file, src, index, rawText, kind) {
    const text = normalize(rawText);
    if (!text || text.includes('{') || text.includes('}')) return;
    const words = wordCount(text);
    if (words < 2) return;
    const sentences = sentenceCount(text);
    if (words > MAX_WORDS || sentences > MAX_SENTENCES) {
        violations.push(
            `${file}:${lineOf(src, index)} [${kind}] ${words} words, ` +
                `${sentences} sentences (limit ${MAX_WORDS} words / ` +
                `${MAX_SENTENCES} sentences): "${text.slice(0, 90)}..."`,
        );
    }
}

let violations = [];

for (const file of files) {
    const path = resolve(ROOT, file);
    let src;
    try {
        src = readFileSync(path, 'utf8');
    } catch {
        console.error(`check-thin-pages: cannot read ${file}`);
        process.exit(1);
    }

    const clean = stripDetails(stripComments(src));

    // JSX text nodes: text between > and <.
    for (const match of clean.matchAll(/>([^<]+)</g)) {
        checkBlock(violations, file, clean, match.index, match[1], 'jsx-text');
    }

    // Prose string literals (data-array copy, meta descriptions, ...).
    for (const match of clean.matchAll(
        /'([^'\\\n]+)'|"([^"\\\n]+)"|`([^`\\]+)`/g,
    )) {
        const raw = match[1] ?? match[2] ?? match[3] ?? '';
        if (raw.includes('${') || raw.includes('://')) continue;
        const text = normalize(raw);
        const words = wordCount(text);
        const looksLikeProse =
            words >= 4 && (text.includes('. ') || /[.!?]$/.test(text));
        if (looksLikeProse) {
            checkBlock(violations, file, clean, match.index, raw, 'string');
        }
    }

    // Hero rule: the <section> holding the <h1> gets at most 2 <p>s.
    const h1 = clean.indexOf('<h1');
    if (h1 !== -1) {
        const sectionStart = clean.lastIndexOf('<section', h1);
        const sectionEnd = clean.indexOf('</section>', h1);
        if (sectionStart !== -1 && sectionEnd !== -1) {
            const hero = clean.slice(sectionStart, sectionEnd);
            const paragraphs = (hero.match(/<p[\s>]/g) || []).length;
            if (paragraphs > MAX_HERO_PARAGRAPHS) {
                violations.push(
                    `${file}:${lineOf(clean, sectionStart)} [hero] ` +
                        `${paragraphs} <p> elements in the hero section ` +
                        `(limit ${MAX_HERO_PARAGRAPHS}: one supporting line ` +
                        `+ the tagline)`,
                );
            }
        }
    }
}

if (violations.length) {
    console.log('Thin-page check FAILED:');
    for (const v of violations) console.log(`  ${v}`);
    console.log(
        'Move dense copy into a <details> collapsible or split the block.',
    );
    process.exit(1);
}

console.log(
    `Thin-page check passed: no visible block over ${MAX_WORDS} words / ` +
        `${MAX_SENTENCES} sentences outside a collapsible; hero within ` +
        `${MAX_HERO_PARAGRAPHS} paragraphs.`,
);
