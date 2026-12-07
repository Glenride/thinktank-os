<?php

namespace App\Support\Markdown\Renderers;

use App\Http\Controllers\EssayController;
use App\Models\Attestation;
use App\Models\Manuscript;
use App\Support\Markdown\Markdown;
use App\Support\Markdown\MarkdownDocument;

class HomeRenderer implements MarkdownRenderer
{
    public static function render(array $params): ?MarkdownDocument
    {
        $featured = Manuscript::published()
            ->latest('published_at')
            ->take(3)
            ->get(['id', 'title', 'abstract', 'published_at']);

        $publishedCount = Manuscript::published()->count();
        $attestationCount = Attestation::active()->count();
        $essayCount = count(EssayController::publishedSlugs());
        $latest = Manuscript::published()->max('published_at');

        $briefLines = [];
        foreach ($featured as $brief) {
            $line = '- '.Markdown::link($brief->title, '/briefs/'.$brief->id);
            if ($brief->abstract) {
                $line .= ' — '.$brief->abstract;
            }
            $briefLines[] = $line;
        }

        if ($briefLines === []) {
            $briefLines[] = '- '.Markdown::link('Autonomous Agentic Governance in High-Assurance Sectors', '/briefs/featured-monograph-1').' — A strategic framework addressing the latency gap between rapid algorithmic decision-making and human moral verification across clinical trial data pipelines and defense infrastructure.';
        }

        return new MarkdownDocument(
            title: 'Glenride — Intelligence Infrastructure',
            summary: 'Glenride is developing intelligence infrastructure designed to transform fragmented information into structured, persistent, verifiable, and actionable knowledge.',
            path: '/',
            updatedAt: Markdown::date($latest),
            sections: [
                ['heading' => 'What Glenride is', 'body' => "Glenride is developing intelligence infrastructure designed to transform fragmented information into structured, persistent, verifiable, and actionable knowledge.\n\nAt the center of this effort is SpinWave, a foundational platform that supports information preservation, retrieval, provenance, verification, and exchange. SpinWave provides the infrastructure for specialized intelligence frameworks and applications while supporting the licensing and distribution of intellectual works.\n\nIts Pearls framework establishes a methodology for collecting, evaluating, structuring, and monitoring information across complex systems. Pearls' first application, ShortageSignal, demonstrates this approach through pharmaceutical supply intelligence.\n\nAdditional capabilities, including Witness and blockchain integration, extend the platform's ability to establish cryptographic attestations, support cross-chain transactions, and facilitate trusted information exchange. Its existing licensing workflow supports conventional payments, document delivery, and contributor rewards, with cross-chain Stanza rewards demonstrated on testnet.\n\nGlenride's long-term vision is to build infrastructure for a more accessible and interconnected knowledge economy, where valuable information can be preserved, independently verified, discovered, licensed, and exchanged, creating opportunities for both individuals and institutions to benefit from the knowledge they produce and use."],
                ['heading' => 'Research areas', 'body' => "- **Supply-Chain Resilience** — How critical supply chains fail, where they bend, and what keeps them running.\n- **Pharmaceutical Data Evaluation** — Clinical and regulatory data, evaluated for what it actually shows.\n- **Applied AI & Enterprise Software Systems** — Autonomous systems under non-negotiable human primacy — AI prepares, humans decide."],
                ['heading' => 'Proof, not promises', 'body' => "Every attested work carries a signed Glenride record: the claim, the evidence behind it, the verifier who checked it, and the timestamp. The record is public, and anyone can verify it — or challenge it.\n\nThe registry currently holds {$attestationCount} attestations across {$publishedCount} published briefs in the Vanguard Library."],
                ['heading' => 'From the Vanguard Library', 'body' => implode("\n", $briefLines)],
                ['heading' => 'Go deeper', 'body' => "- ".Markdown::link('Essays', '/essays')." — Long-form foundational writing".($essayCount > 0 ? " — {$essayCount} published" : '')."\n- ".Markdown::link('Standards', '/standards')." — The standards Glenride works to\n- ".Markdown::link('The Store', '/store')." — Commercial work and executive salons\n- ".Markdown::link('Attestations', '/attestations')." — The public registry\n- ".Markdown::link('Research', '/research')." — Original statistics from Glenride's own data"],
            ],
            related: [
                ['text' => 'Vanguard Library', 'path' => '/library'],
                ['text' => 'Attestations', 'path' => '/attestations'],
                ['text' => 'Essays', 'path' => '/essays'],
                ['text' => 'Standards', 'path' => '/standards'],
                ['text' => 'The Store', 'path' => '/store'],
                ['text' => 'Contact', 'path' => 'https://dvaughnhouse.com/#contact'],
            ],
        );
    }
}
