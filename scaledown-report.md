# ScaleDown Migration Plan — thinktank-os

> Generated: 2026-12-01T18:36:16.675Z
> Report version: 1

## Current AI Architecture

Laravel think-tank OS (Glenride). One AI service, ContextForge LlmSynthesisService, distills an academic manuscript (excerpt capped at 15,000 chars) into a structured four-page Vanguard Policy Brief with four fixed sections, run as a queued job. Four interchangeable drivers (LM Studio, Ollama, Anthropic, OpenAI) plus a deterministic fake fallback; the configured default driver is 'fake', so frontier API spend only occurs when CONTEXTFORGE_LLM_DRIVER is set to anthropic or openai.

| Usage Pattern | Provider | Files | Purpose |
|---|---|---|---|
| Manuscript synthesis (Anthropic driver) | anthropic | `app/Services/ContextForge/LlmSynthesisService.php`, `app/Jobs/SynthesizeManuscript.php` | Distill a manuscript into a 4-section Vanguard Policy Brief (thesis, findings, recommendations, impact) via claude-3-5-sonnet |
| Manuscript synthesis (OpenAI driver) | openai | `app/Services/ContextForge/LlmSynthesisService.php`, `app/Jobs/SynthesizeManuscript.php` | Same synthesis via gpt-4o when the OpenAI driver is configured |
| Manuscript synthesis (local drivers) | ollama/lmstudio | `app/Services/ContextForge/LlmSynthesisService.php` | Same synthesis on local models at $0 marginal cost; no ScaleDown savings available |

## Summary

| Metric | Value |
|---|---|
| Files scanned | 518 |
| Files with AI API calls | 1 |
| Total integration opportunities | 4 |
| Providers detected | anthropic, openai |

### Call Complexity Breakdown

| Complexity | Count |
|---|---|
| complex | 2 |

## Prompt tuning status

> **Do not ship prompts, rubrics or tool descriptions written for another model as-is** (GPT, Claude, Jev, ...). They are drafts. Run `/slm-agent:optimize` on each call site against your own samples, then use the tuned winner. A call site is only **Ready** once it is Tuned (or you explicitly waive tuning).

**2 of 2 call sites are untuned.**

| File | Line | Opportunity | Status |
|---|---|---|---|
| `app/Services/ContextForge/LlmSynthesisService.php` | 124 | extraction, summarization | **Untuned** |
| `app/Services/ContextForge/LlmSynthesisService.php` | 159 | extraction, summarization | **Untuned** |

## 1. Replace Extraction Calls with `sd_extract`

**Estimated savings: ~95% per call**

| File | Line | Complexity | Confidence |
|---|---|---|---|
| `app/Services/ContextForge/LlmSynthesisService.php` | 124 | complex (4/5) | high |
| `app/Services/ContextForge/LlmSynthesisService.php` | 159 | complex (4/5) | high |

**Action:** Replace the frontier LLM call with a POST to `/v1/chat/completions` (`model: "extract"`).

## 2. Replace Summarization Calls with `sd_summarize`

**Estimated savings: ~90% per call**

| File | Line | Complexity | Confidence |
|---|---|---|---|
| `app/Services/ContextForge/LlmSynthesisService.php` | 124 | complex (4/5) | medium |
| `app/Services/ContextForge/LlmSynthesisService.php` | 159 | complex (4/5) | medium |

**Action:** Replace the frontier LLM call with a POST to `/v1/chat/completions` (`model: "summarize"`).

## 3. Complex Call Decompositions

The following calls handle multiple tasks in a single LLM prompt.
Breaking them into focused sub-calls reduces cost and improves reliability.

### `app/Services/ContextForge/LlmSynthesisService.php` (line 124)

**Complexity:** complex (4/5)
**Reasons:** Single prompt performs 4 distinct tasks: distill findings, de-jargonize, generate 3+ policy recommendations, project economic/strategic impact.; Large dynamic input: manuscript excerpt up to 15,000 chars plus title, abstract, author.; Output is a structured 4-section markdown brief up to 4096 tokens.

| Step | Purpose | Handler | Notes |
|---|---|---|---|
| 1 | Extract key findings, entities and figures from the manuscript excerpt | ScaleDown `sd_extract → POST /v1/chat/completions (model: extract)` | sd_extract with a json_schema for findings/entities/figures. Tune schema against real manuscripts first. |
| 2 | Condense the manuscript into a <=1000-token working summary | ScaleDown `sd_summarize → POST /v1/chat/completions (model: summarize)` | sd_summarize as an intermediate step only; the final brief exceeds the 1000-token cap. |
| 3 | Write the 4-section Vanguard Brief: executive thesis, recommendations, impact projection | Frontier LLM | Open-ended executive writing and recommendation generation stay on the frontier model, now fed extracts + summary instead of the raw 15,000 chars. |

### `app/Services/ContextForge/LlmSynthesisService.php` (line 159)

**Complexity:** complex (4/5)
**Reasons:** Single prompt performs 4 distinct tasks: distill findings, de-jargonize, generate 3+ policy recommendations, project economic/strategic impact.; Large dynamic input: manuscript excerpt up to 15,000 chars plus title, abstract, author.; Output is a structured 4-section markdown brief.

| Step | Purpose | Handler | Notes |
|---|---|---|---|
| 1 | Extract key findings, entities and figures from the manuscript excerpt | ScaleDown `sd_extract → POST /v1/chat/completions (model: extract)` | sd_extract with a json_schema for findings/entities/figures. Tune schema against real manuscripts first. |
| 2 | Condense the manuscript into a <=1000-token working summary | ScaleDown `sd_summarize → POST /v1/chat/completions (model: summarize)` | sd_summarize as an intermediate step only; the final brief exceeds the 1000-token cap. |
| 3 | Write the 4-section Vanguard Brief: executive thesis, recommendations, impact projection | Frontier LLM | Open-ended executive writing stays on the frontier model, fed extracts + summary instead of raw text. |

## 4. Model limits and what is NOT a fit

| Model | Endpoint | Limits |
|---|---|---|
| `sd_classify` | POST /classify (also POST /v1/scaledown, the Jev-compatible Decisions API) | Single-label: up to 20 labels. Multi-label (`multi_label: true`): up to 16 labels. Every label needs a rubric: a positive yes/no question. `chunks` batches up to 50 inputs against one label set (profile billed once). `reasoning` defaults to true and roughly doubles billed input tokens; send false unless you read it. |
| `sd_extract` | POST /v1/chat/completions (model: extract) | Define fields with `response_format` json_schema (preferred) or a flat top-level `entities` map. Up to 30 distinct values returned per entity type. Enum / oneOf-const properties are routed to the classifier (2-20 labels each). `$ref` / `$defs` are not supported: inline the schema. `threshold`, `top_n`, `context_chars`, `document`, `document_mime_type` are passed via extra_body. |
| `sd_summarize` | POST /v1/chat/completions (model: summarize) | `max_tokens` is capped at 1000 (default). `finish_reason: "length"` means the summary was cut off. System message carries optional style/focus instructions; last user message is the text. |
| `sd_toolcall` | POST /v1/chat/completions (model: toolcall) with `tools` | Exactly ONE tool call per response: no parallel tool calls. 1-64 tools per request, unique names, `type: "function"` only. Always returns a tool call (`content` is always null); cannot decline. `tool_choice: "none"`, `stream: true` and `response_format` are rejected (400). Sampling params are accepted but ignored. Arguments always validate against the tool's JSON Schema. |
| `sd_compress` | POST /compress/raw/ | Compresses `context`; the `prompt` (question) is kept intact and must still be sent to your LLM. Result is nested under `results`: check `results.success`, fall back to the original context if false. |

**Keep these on a frontier LLM:**

- Streaming responses (toolcall does not stream).
- Parallel tool calls in a single response (toolcall returns exactly one).
- Free-form generation, chat, code writing, reasoning chains: keep a frontier LLM.
- Calls whose prompt mixes several tasks: decompose first; only move the narrow sub-tasks.

### What to tune per model

| Model | Prompt surface | Metric | First levers |
|---|---|---|---|
| `sd_classify` | label names + per-label rubrics (+ optional system_prompt) | Macro-F1 + confusion matrix (single-label); per-label precision/recall at the chosen threshold (multi-label); calibration (Brier / reliability) for noul-style yes/no questions; expected-value error for ordered scores | Rewrite each rubric as a specific positive yes/no question (no negations); Make rubrics independent: remove overlap that splits probability mass |
| `sd_extract` | entity names + descriptions (+ system instruction) | Per-field precision / recall / F1 with a real-vs-empty split (a field can't look good by returning nothing); exact-match for classification keys | Phrase descriptions as instructions ('Find the first and last name of the person'), not bare nouns; Use lowercase / Title Case labels; test synonyms for the label name |
| `sd_summarize` | system-message instructions (style, focus, length) | Faithfulness (no unsupported claims) + ROUGE vs. baseline + length/format compliance + truncation rate | State format and focus explicitly (bullets, audience, what to omit); Cap length via max_tokens (<= 1000) and watch finish_reason |
| `sd_toolcall` | tool names/descriptions, parameter descriptions/enums, system disambiguation rules | Tool-name accuracy + argument exact-match + schema-valid rate (BFCL-style), plus latency | Put formats in parameter descriptions ('city and state, e.g. Portland, OR'); Use enum for closed vocabularies; describe units/conventions |
| `sd_compress` | compression rate + what is passed as `prompt` vs `context` | Compression ratio AND downstream answer correctness with your LLM (never ratio alone) | Sweep `rate` ('auto' vs fixed values); Make sure the question goes in `prompt`, bulk text in `context` |

## ScaleDown HTTP API

All ScaleDown SLMs are called via REST. No SDK required.

**Base URL:** `https://api.scaledown.ai`
**Auth:** `x-api-key: $SCALEDOWN_API_KEY` (`/v1/chat/completions` also accepts `Authorization: Bearer $SCALEDOWN_API_KEY`)
**Docs:** https://docs.scaledown.ai/api-reference/

### sd_classify

```http
POST /classify
Content-Type: application/json
x-api-key: $SCALEDOWN_API_KEY

{
  "text": "<input text>",
  "labels": [
    { "name": "billing",   "rubric": "Does this describe a billing issue?" },
    { "name": "technical", "rubric": "Does this describe a technical issue?" }
  ],
  "reasoning": false
}
```

`reasoning` defaults to `true`, which adds a written explanation and roughly doubles the billed input tokens. Send `false` unless you read the `reasoning` field.

Response: `{ "top_label": "billing", "scores": { "billing": 0.99, "technical": 0.01 }, "labels": [...], "results": [...], "chunk_count": 1, "input_tokens": 250, "reasoning": "", "ocr_text": null }` — read `top_label` (and `scores` for the full distribution).

### sd_extract

```http
POST /v1/chat/completions
Content-Type: application/json
x-api-key: $SCALEDOWN_API_KEY

{
  "model": "extract",
  "messages": [
    { "role": "system", "content": "<optional global instruction>" },
    { "role": "user",   "content": "<input text>" }
  ],
  "entities": {
    "Name":  "Full name of a person",
    "Email": "Email address"
  }
}
```

Response: a standard `chat.completion`. The result is a JSON **string** in `choices[0].message.content`; parse it to get `{ "entities": [{ "text": "Alice", "type": "Name", "confidence": 0.98, "start": 0, "end": 5, "context": "..." }], "structured_result": null, "input_tokens": 229, "ocr_text": null }`. Group `entities[]` by `type` to get per-field values (up to 30 distinct values per type). `structured_result` is `null` for flat fields like these; it is only filled for nested object or array schemas.

### sd_compress

```http
POST /compress/raw/
Content-Type: application/json
x-api-key: $SCALEDOWN_API_KEY

{
  "context": "<retrieved documents or long background text>",
  "prompt":  "<user query or instruction>",
  "scaledown": { "rate": "auto" }
}
```

Response: `{ "results": { "success": true, "compressed_prompt": "...", "original_prompt": "...", "original_prompt_tokens": 4200, "compressed_prompt_tokens": 1400, "compression_ratio": 0.33 }, "successful": true, "total_original_tokens": 4200, "total_compressed_tokens": 1400, "num_successful": 1, "latency_ms": 52, "model_used": "gpt-4o" }`

The compression result is nested under `results` (a single object). Check `results.success`, then send `results.compressed_prompt` (the compressed **context**; the prompt is not folded in) together with your original prompt to the LLM.

### sd_summarize

```http
POST /v1/chat/completions
Content-Type: application/json
x-api-key: $SCALEDOWN_API_KEY

{
  "model": "summarize",
  "messages": [
    { "role": "system", "content": "Be concise." },
    { "role": "user",   "content": "<document to summarize>" }
  ],
  "max_tokens": 1000
}
```

Response: a standard `chat.completion`. Parse `choices[0].message.content` (a JSON string) to get `{ "summary": "...", "input_chars": 4200, "output_chars": 380, "latency_ms": 120, "input_tokens": 1050, "finish_reason": "stop", "notice": null, "ocr_text": null }` and read `summary`. `max_tokens` is capped at 1000; `finish_reason: "length"` means the summary was cut off.

### sd_toolcall

```http
POST /v1/chat/completions
Content-Type: application/json
x-api-key: $SCALEDOWN_API_KEY

{
  "model": "toolcall",
  "messages": [{ "role": "user", "content": "Book Le Petit Bistro for 2 tonight at 8pm" }],
  "tools": [{ "type": "function", "function": { "name": "book_restaurant", "description": "Book a table", "parameters": { "type": "object", "properties": { "restaurant": { "type": "string" }, "party_size": { "type": "integer" }, "time": { "type": "string" } }, "required": ["restaurant", "party_size", "time"] } } }]
}
```

Response: a standard `chat.completion` with `content: null` and exactly one `choices[0].message.tool_calls[0]` (`function.name` is always one of your tools; `function.arguments` is a JSON string that validates against its schema). `finish_reason` is always `"tool_calls"`. Not supported (400): `stream`, `response_format`, `tool_choice: "none"`, empty `tools`; max 64 tools. Accepts text, image (url/base64) and file inputs in messages.

### Decisions API (Jev-compatible classify)

```http
POST /v1/scaledown
{ "model": "classify-1", "state": "<text>", "questions": { "category": { "type": "choice", "criteria": { "billing": "..." } }, "angry": { "type": "noul", "instructions": "..." }, "severity": { "type": "score", "criteria": ["low", "mid", "high"] } } }
```

Response: `{ "answers": { "category": { "type": "choice", "choice": "billing", "probabilities": {...}, "confidence": 0.9 }, "angry": { "type": "noul", "noul": 0.12 }, "severity": { "type": "score", "score": 1.43 } }, "usage": {...} }`

### Batch API

```http
POST /v1/batches        # JSONL, max 50 lines: {"custom_id","method":"POST","url":"/v1/chat/completions","body":{"model":"extract|summarize|classify", ...}}
GET  /v1/batches/{id}   # poll until status is completed | failed
GET  /v1/batches/{id}/output   # JSONL, one line per custom_id; parse choices[0].message.content as JSON
```

### OpenAI SDK / OpenRouter

Point an unmodified OpenAI client at `https://api.scaledown.ai/v1` with your ScaleDown key and `model` set to `extract`, `summarize` or `toolcall` (`-1` suffix pins version 1). Also listed on OpenRouter as `scaledown/<model>`.

### Errors

| Status | Meaning | Fix |
|---|---|---|
| 401/403 | Missing or wrong key | Send the key in `x-api-key` (chat completions also accepts `Authorization: Bearer`) |
| 404 / DNS | Wrong host or path | The API host is api.scaledown.ai; check the path (e.g. /v1/chat/completions, /classify) |
| 400 | Contract violation | Toolcall: non-empty tools, no stream/response_format/tool_choice none. Batch: <= 50 items, model must be extract/summarize/classify |
| 422 | Malformed body | classify: labels need name+rubric and <= 20; extract: classification key needs 2-20 labels; unreadable document |
| 429 / 503 | Backpressure | Retry with exponential backoff + jitter; never silently fall back to a wrong answer |
| 502 | Transient upstream | Idempotent: safe to retry with backoff |

Get a free API key (50M tokens free) at: https://scaledown.ai/dashboard

---
*Generated by ScaleDown Migration Agent at 2026-12-01T18:36:16.675Z · Report schema v1*
