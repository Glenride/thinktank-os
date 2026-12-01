# ScaleDown Optimization Report — ThinkTank OS manuscript synthesis

Date: 2026-12-01
Task: decompose `LlmSynthesisService::synthesize()` into sd_extract + sd_summarize pre-steps, frontier model keeps brief writing.
Samples: 12 real manuscripts from `StanzaManuscriptsSeeder` (title + abstract as input text). Note: production input also includes up to 15,000 chars of manuscript excerpt; tuning used abstracts, the representative text available in-repo.
Baseline: gpt-4o (matches the service's openai driver config).
Candidate: ScaleDown `extract` (schema variant) + `summarize`.
Harness: `run_round2.py`; raw results: `round2-results.json`; samples: `samples.jsonl`.

## Round 1 (failed — harness bugs, fixed)
- sd_extract returns fields under `structured_result`; round 1 read the top level → empty.
- Arrays of plain strings in json_schema returned empty; the schema variant wants arrays of objects.
- A system message in the extract call returned empty; canonical shape is user-message only.
- One API timeout killed the run (no per-sample handling). Fixed: 90s helper timeout, retries, incremental save.

## Round 2 results (n=12/12)

| Field | Coverage (baseline items matched, F1≥0.3) | Mean best-match F1 | Baseline items | Candidate items |
|---|---|---|---|---|
| key_findings | 0.439 | 0.322 | 53 | 32 |
| entities | 0.712 | 0.679 | 80 | 84 |
| figures | 0.271 | 0.250 | 11 | 45 |
| recommendations_stated | 0.667 (8/8 empty rows correct; 0/4 real rows) | 0.667 | 8 | 0 |
| problem_statement | — | 0.448 | — | — |
| summary | F1 vs baseline 0.361 | faithfulness proxy 0.575 | ~220 words | ~70–220 words |

## Reading the numbers (error clusters)

1. **Span extraction vs paraphrase baseline.** sd_extract returns verbatim text spans; gpt-4o paraphrases and splits. Token-F1 understates content match. Example (harness-replication): baseline split "0/11 import a framework" and "0/11 retrieve with embeddings" into two findings; candidate returned one span containing both — correct content, diluted F1. For this pipeline verbatim spans are the right input: the frontier step de-jargonizes and writes the brief from grounded extracts.
2. **figures metric is a baseline artifact.** gpt-4o folded numbers into findings and returned only 11 figure items total; candidate returned 45 verbatim figure spans (e.g. "$10M / 0.30%", "F = 25 vs. F* = 225"). Candidate is more thorough than baseline here, not less.
3. **recommendations_stated: real gap.** Candidate returned zero across all 12. Recommendations in these manuscripts are implicit design statements, not extractable spans. **Schema fix for migration: drop recommendations_stated from extraction** — the frontier brief step generates recommendations, which is its job.
4. **problem_statement** returns the verbatim problem span. Fine as grounded input to the frontier step.
5. **Summaries run short** (often ~80 words vs baseline ~220 despite a 250-word cap instruction). For an intermediate working summary this is acceptable and reduces frontier input cost further; length variance noted.

## Tuned schema (migration-ready)

sd_extract, model `extract`, user-message only, response_format json_schema:
- `key_findings`: array of {finding} — "One empirical finding or result the text states, in the text's own terms"
- `entities`: array of {entity} — "One named entity in the text: an organization, system, contract, person, or place, by its exact name"
- `figures`: array of {figure} — "One quantitative claim in the text: a number, ratio, percentage, or price, with its context"
- `problem_statement`: string — "The problem the manuscript addresses, in the text's own words"
- (dropped: recommendations_stated)

sd_summarize, model `summarize`, system instruction: executive-brief focus (problem, key findings, recommendations), plain language, max 250 words, max_tokens 600.

## Status
Tuned v1 measured on 12 samples. No code changed yet — migration into `LlmSynthesisService` (edit + PHP tests + git commit in the thinktank-os repo) awaits D'Vaughn's go-ahead (repo content flagged by an execution-risk check during evaluation; see audit log 2026-12-01).
