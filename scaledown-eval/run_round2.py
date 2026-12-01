#!/usr/bin/env python3
"""Tuning round 2: ThinkTank OS manuscript synthesis decomposition.

Round 1 lessons applied:
- sd_extract is a span extractor: use the schema variant (user-message only,
  arrays of objects), unwrap structured_result. Verbatim spans are the expected
  output shape; score coverage of baseline items, not paraphrase match.
- Per-sample error handling + incremental save so one timeout can't kill the run.

Baseline: gpt-4o (matches the openai driver). Candidate: sd_extract (schema
variant) + sd_summarize. Samples: 12 real manuscripts (title + abstract).
"""
import json
import re
import subprocess
import sys
import time
from pathlib import Path

EVAL = Path("/tmp/scaledown-eval-thinktank")
OPENAI_HELPER = "/home/hatch/workspace/custom-connectors/custom.openai/bin/openai_api.py"
SD_HELPER = "/home/hatch/workspace/custom-connectors/custom.scaledown/bin/scaledown_api.py"

SD_SCHEMA = {
    "type": "object",
    "properties": {
        "key_findings": {"type": "array", "items": {"type": "object", "properties": {
            "finding": {"type": "string", "description": "One empirical finding or result the text states, in the text's own terms"}}}},
        "entities": {"type": "array", "items": {"type": "object", "properties": {
            "entity": {"type": "string", "description": "One named entity in the text: an organization, system, contract, person, or place, by its exact name"}}}},
        "figures": {"type": "array", "items": {"type": "object", "properties": {
            "figure": {"type": "string", "description": "One quantitative claim in the text: a number, ratio, percentage, or price, with its context"}}}},
        "problem_statement": {"type": "string",
            "description": "The problem the manuscript addresses, in the text's own words"},
        "recommendations_stated": {"type": "array", "items": {"type": "object", "properties": {
            "recommendation": {"type": "string", "description": "One recommendation the text itself makes"}}}},
    },
}

EXTRACT_SYSTEM = (
    "You extract structured fields from a research manuscript's title and abstract. "
    "Return valid JSON only, with exactly these fields: key_findings (array of strings), "
    "entities (array of strings), figures (array of strings), problem_statement (string), "
    "recommendations_stated (array of strings). Use only information present in the text."
)
SUMMARIZE_SYSTEM = (
    "Summarize this research manuscript for an executive policy brief. Focus on the problem, "
    "the key findings, and any recommendations. Plain language, no jargon. Maximum 250 words."
)


def run_helper(helper, method, path, body, retries=2):
    last = None
    for attempt in range(retries + 1):
        out = subprocess.run(["python3", helper, method, path, json.dumps(body)],
                             capture_output=True, text=True, timeout=180)
        if out.returncode == 0:
            return json.loads(out.stdout)
        last = out.stderr[:400]
        time.sleep(3 * (attempt + 1))
    raise RuntimeError(f"{helper} {path} failed after retries: {last}")


def baseline_extract(text):
    r = run_helper(OPENAI_HELPER, "POST", "/chat/completions", {
        "model": "gpt-4o",
        "messages": [{"role": "system", "content": EXTRACT_SYSTEM},
                     {"role": "user", "content": text}],
        "max_completion_tokens": 1200, "temperature": 0.2,
        "response_format": {"type": "json_object"},
    })
    return json.loads(r["choices"][0]["message"]["content"]), r.get("usage", {})


def baseline_summarize(text):
    r = run_helper(OPENAI_HELPER, "POST", "/chat/completions", {
        "model": "gpt-4o",
        "messages": [{"role": "system", "content": SUMMARIZE_SYSTEM},
                     {"role": "user", "content": text}],
        "max_completion_tokens": 600, "temperature": 0.2,
    })
    return r["choices"][0]["message"]["content"], r.get("usage", {})


def sd_extract(text):
    r = run_helper(SD_HELPER, "POST", "/v1/chat/completions", {
        "model": "extract",
        "messages": [{"role": "user", "content": text}],
        "response_format": {"type": "json_schema",
                            "json_schema": {"name": "manuscript_fields", "schema": SD_SCHEMA}},
    })
    content = r["choices"][0]["message"]["content"]
    parsed = json.loads(content) if isinstance(content, str) else content
    sr = parsed.get("structured_result", {}) or {}
    def strs(field, key):
        return [str(item.get(key, "")) for item in (sr.get(field) or []) if isinstance(item, dict) and item.get(key)]
    return {
        "key_findings": strs("key_findings", "finding"),
        "entities": strs("entities", "entity"),
        "figures": strs("figures", "figure"),
        "problem_statement": sr.get("problem_statement") or "",
        "recommendations_stated": strs("recommendations_stated", "recommendation"),
    }, r.get("usage", {})


def sd_summarize(text):
    r = run_helper(SD_HELPER, "POST", "/v1/chat/completions", {
        "model": "summarize",
        "messages": [{"role": "system", "content": SUMMARIZE_SYSTEM},
                     {"role": "user", "content": text}],
        "max_tokens": 600,
    })
    return r["choices"][0]["message"]["content"], r.get("usage", {})


def tokens(s):
    return set(re.findall(r"[a-z0-9]+", str(s).lower()))


def f1(a, b):
    ta, tb = tokens(a), tokens(b)
    if not ta and not tb:
        return 1.0
    if not ta or not tb:
        return 0.0
    p = len(ta & tb) / len(tb)
    r = len(ta & tb) / len(ta)
    return 2 * p * r / (p + r) if (p + r) else 0.0


def coverage(base_list, cand_list, threshold=0.3):
    """Fraction of baseline items with a candidate match at token-F1 >= threshold,
    plus mean best-match F1. Empty-vs-empty = 1.0; empty-vs-nonempty = 0.0."""
    if not base_list and not cand_list:
        return 1.0, 1.0
    if not base_list or not cand_list:
        return 0.0, 0.0
    best = [max(f1(b, c) for c in cand_list) for b in base_list]
    cov = sum(1 for x in best if x >= threshold) / len(best)
    return cov, sum(best) / len(best)


def main():
    samples = [json.loads(l) for l in (EVAL / "samples.jsonl").read_text().splitlines() if l.strip()]
    results_path = EVAL / "round2-results.json"
    results = []
    for s in samples:
        print(f"--- {s['id']} ---", flush=True)
        row = {"id": s["id"]}
        try:
            b_ext, b_ext_u = baseline_extract(s["input_text"])
            c_ext, c_ext_u = sd_extract(s["input_text"])
            b_sum, b_sum_u = baseline_summarize(s["input_text"])
            c_sum, c_sum_u = sd_summarize(s["input_text"])
            src_tokens = tokens(s["input_text"])
            cand_sum_tokens = tokens(c_sum)
            row.update({
                "baseline_extract": b_ext, "candidate_extract": c_ext,
                "baseline_summary": b_sum, "candidate_summary": c_sum,
                "usage": {"b_ext": b_ext_u, "c_ext": c_ext_u, "b_sum": b_sum_u, "c_sum": c_sum_u},
                "scores": {},
            })
            for field in ["key_findings", "entities", "figures", "recommendations_stated"]:
                cov, mean_f1 = coverage(b_ext.get(field, []) or [], c_ext.get(field, []) or [])
                row["scores"][field] = {"coverage": cov, "mean_best_f1": mean_f1,
                                        "n_baseline": len(b_ext.get(field, []) or []),
                                        "n_candidate": len(c_ext.get(field, []) or [])}
            row["scores"]["problem_statement"] = {"f1": f1(b_ext.get("problem_statement", ""), c_ext.get("problem_statement", ""))}
            row["scores"]["summary"] = {
                "f1_vs_baseline": f1(b_sum, c_sum),
                "words_baseline": len(b_sum.split()), "words_candidate": len(c_sum.split()),
                "faithfulness_proxy": (len(cand_sum_tokens & src_tokens) / len(cand_sum_tokens)) if cand_sum_tokens else 0.0,
            }
            print(json.dumps(row["scores"], indent=1), flush=True)
        except Exception as e:
            row["error"] = str(e)[:400]
            print(f"ERROR {s['id']}: {row['error']}", flush=True)
        results.append(row)
        results_path.write_text(json.dumps(results, indent=1))

    ok = [r for r in results if "scores" in r]
    print(f"\n=== ROUND 2 MEANS (n={len(ok)}/{len(results)} completed) ===")
    for field in ["key_findings", "entities", "figures", "recommendations_stated"]:
        covs = [r["scores"][field]["coverage"] for r in ok]
        f1s = [r["scores"][field]["mean_best_f1"] for r in ok]
        print(f"{field}: coverage {sum(covs)/len(covs):.3f} | mean-best-F1 {sum(f1s)/len(f1s):.3f}")
    ps = [r["scores"]["problem_statement"]["f1"] for r in ok]
    print(f"problem_statement: F1 {sum(ps)/len(ps):.3f}")
    sf = [r["scores"]["summary"]["f1_vs_baseline"] for r in ok]
    fa = [r["scores"]["summary"]["faithfulness_proxy"] for r in ok]
    print(f"summary: F1-vs-baseline {sum(sf)/len(sf):.3f} | faithfulness-proxy {sum(fa)/len(fa):.3f}")
    # real-vs-empty split for recommendations
    real = [r for r in ok if r["scores"]["recommendations_stated"]["n_baseline"] > 0]
    empty = [r for r in ok if r["scores"]["recommendations_stated"]["n_baseline"] == 0]
    print(f"recommendations_stated: {len(real)} real, {len(empty)} empty in baseline")
    if empty:
        ok_empty = sum(1 for r in empty if r["scores"]["recommendations_stated"]["n_candidate"] == 0)
        print(f"  empty-row correct: {ok_empty}/{len(empty)}")


if __name__ == "__main__":
    main()
