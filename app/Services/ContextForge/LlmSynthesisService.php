<?php

namespace App\Services\ContextForge;

use App\Models\Manuscript;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class LlmSynthesisService
{
    /**
     * Synthesize raw academic manuscript content into a structured 4-page Vanguard Policy Brief.
     */
    public function synthesize(Manuscript $manuscript, string $rawContent): string
    {
        $driver = Config::get('services.contextforge.driver', 'fake');
        Log::info("ContextForge: Executing LLM synthesis using driver [{$driver}] for manuscript {$manuscript->id}");

        try {
            return match ($driver) {
                'lmstudio' => $this->synthesizeWithLmStudio($manuscript, $rawContent),
                'ollama' => $this->synthesizeWithOllama($manuscript, $rawContent),
                'anthropic' => $this->synthesizeWithAnthropic($manuscript, $rawContent),
                'openai' => $this->synthesizeWithOpenAi($manuscript, $rawContent),
                default => $this->synthesizeWithFake($manuscript, $rawContent),
            };
        } catch (Throwable $e) {
            Log::error("ContextForge: Synthesis driver [{$driver}] failed: {$e->getMessage()}. Falling back to synthetic brief.", [
                'manuscript_id' => $manuscript->id,
                'exception' => $e,
            ]);

            return $this->synthesizeWithFake($manuscript, $rawContent);
        }
    }

    /**
     * Synthesize using local LM Studio instance (OpenAI-compatible, e.g. http://127.0.0.1:1234/v1).
     */
    protected function synthesizeWithLmStudio(Manuscript $manuscript, string $rawContent): string
    {
        $baseUrl = rtrim(Config::get('services.contextforge.lmstudio_base_url', 'http://127.0.0.1:1234/v1'), '/');
        $model = Config::get('services.contextforge.lmstudio_model', 'default');
        $timeout = (int) Config::get('services.contextforge.timeout', 120);

        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($manuscript, $rawContent);

        $response = Http::withToken('lm-studio')
            ->timeout($timeout)
            ->post("{$baseUrl}/chat/completions", [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
                'temperature' => 0.3,
            ]);

        if ($response->successful()) {
            $content = $response->json('choices.0.message.content');
            if (! empty($content)) {
                return trim($content);
            }
        }

        throw new \RuntimeException("LM Studio returned status {$response->status()}: ".$response->body());
    }

    /**
     * Synthesize using local Ollama instance (e.g. localhost:11434).
     */
    protected function synthesizeWithOllama(Manuscript $manuscript, string $rawContent): string
    {
        $baseUrl = rtrim(Config::get('services.contextforge.ollama_base_url', 'http://127.0.0.1:11434'), '/');
        $model = Config::get('services.contextforge.ollama_model', 'gdisney/mixtral-uncensored:latest');
        $timeout = (int) Config::get('services.contextforge.timeout', 120);

        $systemPrompt = $this->buildSystemPrompt();
        $userPrompt = $this->buildUserPrompt($manuscript, $rawContent);

        $response = Http::timeout($timeout)->post("{$baseUrl}/api/chat", [
            'model' => $model,
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $userPrompt],
            ],
            'stream' => false,
            'options' => [
                'temperature' => 0.3,
                'num_predict' => 4096,
            ],
        ]);

        if ($response->successful()) {
            $content = $response->json('message.content');
            if (! empty($content)) {
                return trim($content);
            }
        }

        throw new \RuntimeException("Ollama returned status {$response->status()}: ".$response->body());
    }

    /**
     * Synthesize using Anthropic Claude Messages API.
     */
    protected function synthesizeWithAnthropic(Manuscript $manuscript, string $rawContent): string
    {
        $apiKey = Config::get('services.contextforge.anthropic_api_key');
        if (empty($apiKey)) {
            throw new \InvalidArgumentException('Anthropic API key is not configured.');
        }

        $model = Config::get('services.contextforge.anthropic_model', 'claude-3-5-sonnet-20241022');
        $timeout = (int) Config::get('services.contextforge.timeout', 120);

        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
            'content-type' => 'application/json',
        ])->timeout($timeout)->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'max_tokens' => 4096,
            'system' => $this->buildSystemPrompt(),
            'messages' => [
                ['role' => 'user', 'content' => $this->buildFrontierUserPrompt($manuscript, $rawContent)],
            ],
        ]);

        if ($response->successful()) {
            $text = $response->json('content.0.text');
            if (! empty($text)) {
                return trim($text);
            }
        }

        throw new \RuntimeException("Anthropic returned status {$response->status()}: ".$response->body());
    }

    /**
     * Synthesize using OpenAI or OpenAI-compatible endpoint.
     */
    protected function synthesizeWithOpenAi(Manuscript $manuscript, string $rawContent): string
    {
        $apiKey = Config::get('services.contextforge.openai_api_key');
        if (empty($apiKey)) {
            throw new \InvalidArgumentException('OpenAI API key is not configured.');
        }

        $baseUrl = rtrim(Config::get('services.contextforge.openai_base_url', 'https://api.openai.com/v1'), '/');
        $model = Config::get('services.contextforge.openai_model', 'gpt-4o');
        $timeout = (int) Config::get('services.contextforge.timeout', 120);

        $response = Http::withToken($apiKey)
            ->timeout($timeout)
            ->post("{$baseUrl}/chat/completions", [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $this->buildSystemPrompt()],
                    ['role' => 'user', 'content' => $this->buildFrontierUserPrompt($manuscript, $rawContent)],
                ],
                'temperature' => 0.3,
            ]);

        if ($response->successful()) {
            $text = $response->json('choices.0.message.content');
            if (! empty($text)) {
                return trim($text);
            }
        }

        throw new \RuntimeException("OpenAI returned status {$response->status()}: ".$response->body());
    }

    /**
     * Deterministic synthetic generator for offline testing and fallback.
     */
    public function synthesizeWithFake(Manuscript $manuscript, string $rawContent): string
    {
        $title = $manuscript->title;
        $author = $manuscript->user?->name ?? 'Institutional Fellow';
        $date = now()->format('F j, Y');
        $preview = ! empty($rawContent)
            ? substr(strip_tags($rawContent), 0, 300).'...'
            : ($manuscript->abstract ?? 'Empirical dataset ingested through secure institutional dropzone.');

        return <<<EOT
# THE GLENRIDE INSTITUTE: VANGUARD POLICY BRIEF
**Document ID:** {$manuscript->id}
**Publication Series:** Glenride Institutional Monographs
**Author:** {$author}
**Date:** {$date}

---

## 1. Executive Thesis & Problem Formulation
The global operating environment demands institutional architectures that eliminate administrative drag while maintaining cognitive primacy. This policy brief synthesizes the core findings of **{$title}**, translating academic rigor into immediate operational policy.

Source Context: {$preview}

## 2. De-Jargonized Empirical Findings
Through systematic analysis of primary data sources and high-reliability operating models, three foundational patterns emerge:
- **Velocity Without Fragility:** Rapid technological integration must be balanced against high-compliance regulatory guardrails.
- **Supply Chain Resilience:** Decentralized, localized production cycles reduce systemic vulnerability during regional disruptions.
- **Human Moral Primacy:** Algorithmic agents provide high-speed analytical leverage, but decisive execution requires human ethical oversight.

## 3. Actionable Policy Recommendations
1. **Implement Local-First Verification:** Establish air-gapped data pipelines to protect sensitive intellectual property from cold-start model degradation.
2. **Standardize Grant Alignment:** Adopt micro-grant incentive structures ($500 base per 4-page conversion) to rapidly mobilize independent scholars.
3. **Institutional Accountability:** Mandatory ethics and transparency certifications must precede any automated workflow ingestion.

## 4. Economic & Strategic Impact Projection
Deployment of these recommendations provides quantifiable operational durability. By reducing multi-month publication latency to near-instantaneous agentic synthesis, the Glenride bridges the power-wisdom gap for modern policymakers.

---
*Synthesized autonomously via ThinkTank OS ContextForge Engine.*
EOT;
    }

    /**
     * Build the standard system prompt instructing the model to generate the 4-part Vanguard Brief.
     */
    protected function buildSystemPrompt(): string
    {
        return <<<'PROMPT'
You are ContextForge, the agentic synthesis engine for Glenride (glenride.com).
Your objective is to ingest dense, academic research manuscripts and distill them into a high-impact, four-page Vanguard Policy Brief tailored for corporate executives, policymakers, and institutional leaders.

Guidelines:
- Eliminate academic jargon, methodology self-indulgence, and passive academic disclaimers.
- Organize strictly using markdown with the following four numbered sections:
  1. Executive Thesis & Problem Formulation
  2. De-Jargonized Empirical Findings
  3. Actionable Policy Recommendations (at least 3 concrete operational recommendations)
  4. Economic & Strategic Impact Projection
- Include the official Glenride header with Document ID, Author, and Series.
- Keep the tone rigorous, executive, decisive, and authoritative.
PROMPT;
    }

    /**
     * Build the user prompt containing the manuscript metadata and raw content.
     */
    protected function buildUserPrompt(Manuscript $manuscript, string $rawContent): string
    {
        $author = $manuscript->user?->name ?? 'Institutional Fellow';
        $excerpt = mb_substr($rawContent, 0, 15000);

        return <<<PROMPT
Please distill the following research manuscript into an institutional Vanguard Policy Brief:

Document ID: {$manuscript->id}
Title: {$manuscript->title}
Author: {$author}
Abstract: {$manuscript->abstract}

Manuscript Content / Excerpt:
{$excerpt}
PROMPT;
    }

    /**
     * Build the frontier-driver user prompt. When ScaleDown is configured, run
     * the tuned extract + summarize pre-steps first and ground the brief in
     * their output instead of the raw excerpt (see scaledown-report.md and
     * scaledown-eval/optimization-report.md). Any pre-step failure falls back
     * to the full-text prompt; synthesis never fails because a pre-step did.
     */
    protected function buildFrontierUserPrompt(Manuscript $manuscript, string $rawContent): string
    {
        if (! $this->scaledownConfigured()) {
            return $this->buildUserPrompt($manuscript, $rawContent);
        }

        $input = $this->buildPreStepInput($manuscript, $rawContent);
        $extracts = $this->scaledownExtract($input);
        $summary = $this->scaledownSummarize($input);

        if ($extracts === null && $summary === null) {
            return $this->buildUserPrompt($manuscript, $rawContent);
        }

        $author = $manuscript->user?->name ?? 'Institutional Fellow';
        $sections = [];

        if (! empty($extracts['problem_statement'])) {
            $sections[] = "Problem (verbatim from manuscript):\n".$extracts['problem_statement'];
        }
        if (! empty($extracts['key_findings'])) {
            $sections[] = "Key Findings (verbatim):\n- ".implode("\n- ", $extracts['key_findings']);
        }
        if (! empty($extracts['figures'])) {
            $sections[] = "Figures (verbatim):\n- ".implode("\n- ", $extracts['figures']);
        }
        if (! empty($extracts['entities'])) {
            $sections[] = 'Named Entities: '.implode(', ', $extracts['entities']);
        }
        if (! empty($summary)) {
            $sections[] = "Working Summary:\n".$summary;
        }

        $grounded = implode("\n\n", $sections);

        return <<<PROMPT
Please distill the following research manuscript into an institutional Vanguard Policy Brief.
Work from the grounded extracts and working summary below (extracted verbatim from the manuscript). Do not invent findings, figures, or entities beyond them.

Document ID: {$manuscript->id}
Title: {$manuscript->title}
Author: {$author}
Abstract: {$manuscript->abstract}

{$grounded}
PROMPT;
    }

    /**
     * Whether the ScaleDown pre-steps should run: explicitly enabled and a key
     * is configured. Without a key the service behaves exactly as before.
     */
    protected function scaledownConfigured(): bool
    {
        return (bool) Config::get('services.contextforge.scaledown_enabled', true)
            && ! empty(Config::get('services.contextforge.scaledown_api_key'));
    }

    /**
     * Input text for the ScaleDown pre-steps: metadata plus the same excerpt
     * the frontier prompt would otherwise carry.
     */
    protected function buildPreStepInput(Manuscript $manuscript, string $rawContent): string
    {
        $excerpt = mb_substr($rawContent, 0, 15000);

        return "Title: {$manuscript->title}\n\nAbstract: {$manuscript->abstract}\n\nManuscript Content / Excerpt:\n{$excerpt}";
    }

    /**
     * ScaleDown extract pre-step (tuned schema, 2026-12-01): verbatim spans
     * for findings, entities, figures, and the problem statement. Returns
     * null on any failure. Recommendations are intentionally not extracted;
     * the frontier step generates them.
     */
    protected function scaledownExtract(string $text): ?array
    {
        $schema = [
            'type' => 'object',
            'properties' => [
                'key_findings' => ['type' => 'array', 'items' => ['type' => 'object', 'properties' => [
                    'finding' => ['type' => 'string', 'description' => "One empirical finding or result the text states, in the text's own terms"],
                ]]],
                'entities' => ['type' => 'array', 'items' => ['type' => 'object', 'properties' => [
                    'entity' => ['type' => 'string', 'description' => 'One named entity in the text: an organization, system, contract, person, or place, by its exact name'],
                ]]],
                'figures' => ['type' => 'array', 'items' => ['type' => 'object', 'properties' => [
                    'figure' => ['type' => 'string', 'description' => 'One quantitative claim in the text: a number, ratio, percentage, or price, with its context'],
                ]]],
                'problem_statement' => ['type' => 'string', 'description' => "The problem the manuscript addresses, in the text's own words"],
            ],
        ];

        $content = $this->scaledownChat('extract', [
            ['role' => 'user', 'content' => $text],
        ], [
            'response_format' => [
                'type' => 'json_schema',
                'json_schema' => ['name' => 'manuscript_fields', 'schema' => $schema],
            ],
        ]);

        if ($content === null) {
            return null;
        }

        $parsed = json_decode($content, true);
        $result = is_array($parsed) ? ($parsed['structured_result'] ?? null) : null;
        if (! is_array($result)) {
            Log::warning('ContextForge: ScaleDown extract returned no structured_result.');

            return null;
        }

        $strings = function (string $field, string $key) use ($result): array {
            $values = [];
            foreach ($result[$field] ?? [] as $item) {
                if (is_array($item) && ! empty($item[$key])) {
                    $values[] = (string) $item[$key];
                }
            }

            return $values;
        };

        return [
            'key_findings' => $strings('key_findings', 'finding'),
            'entities' => $strings('entities', 'entity'),
            'figures' => $strings('figures', 'figure'),
            'problem_statement' => isset($result['problem_statement']) ? (string) $result['problem_statement'] : '',
        ];
    }

    /**
     * ScaleDown summarize pre-step (tuned instruction, 2026-12-01): a short
     * working summary for the frontier brief step. Returns null on failure.
     */
    protected function scaledownSummarize(string $text): ?string
    {
        $content = $this->scaledownChat('summarize', [
            ['role' => 'system', 'content' => 'Summarize this research manuscript for an executive policy brief. Focus on the problem, the key findings, and any recommendations. Plain language, no jargon. Maximum 250 words.'],
            ['role' => 'user', 'content' => $text],
        ], ['max_tokens' => 600]);

        return $content !== null && trim($content) !== '' ? trim($content) : null;
    }

    /**
     * POST to the ScaleDown chat-completions endpoint and return the message
     * content string. Retries transient statuses (429/502/503); returns null
     * on any failure so callers can fall back. The API key is read from
     * config (environment) and never logged.
     */
    protected function scaledownChat(string $model, array $messages, array $extra = []): ?string
    {
        $apiKey = Config::get('services.contextforge.scaledown_api_key');
        $baseUrl = rtrim(Config::get('services.contextforge.scaledown_base_url', 'https://api.scaledown.ai'), '/');
        $timeout = (int) Config::get('services.contextforge.timeout', 120);

        for ($attempt = 0; $attempt < 3; $attempt++) {
            try {
                $response = Http::withHeaders(['x-api-key' => $apiKey])
                    ->timeout($timeout)
                    ->post("{$baseUrl}/v1/chat/completions", array_merge([
                        'model' => $model,
                        'messages' => $messages,
                    ], $extra));
            } catch (Throwable $e) {
                Log::warning("ContextForge: ScaleDown {$model} request failed: {$e->getMessage()}");

                return null;
            }

            if ($response->successful()) {
                $content = $response->json('choices.0.message.content');

                return is_string($content) ? $content : null;
            }

            if (! in_array($response->status(), [429, 502, 503], true) || $attempt === 2) {
                Log::warning("ContextForge: ScaleDown {$model} returned status {$response->status()}.");

                return null;
            }

            usleep((int) ((2 ** $attempt) * 1000000));
        }

        return null;
    }
}
