<?php

namespace App\Console\Commands;

use App\Models\Attestation;
use App\Services\Attestation\AttestationService;
use App\Services\Attestation\SigningKeyService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class BackfillAttestationStatements extends Command
{
    protected $signature = 'attestations:backfill-statements {--base-url=* : Additional candidate canonical base URLs to try}';

    protected $description = 'Store the exact statement signed at issuance on Ed25519 attestations missing it, so verification no longer depends on the live canonical URL';

    public function handle(AttestationService $service, SigningKeyService $keys): int
    {
        $records = Attestation::query()
            ->where('signature_method', SigningKeyService::METHOD_ED25519)
            ->where(function ($query) {
                $query->whereNull('statement_text')->orWhere('statement_text', '');
            })
            ->orderBy('issued_at')
            ->get();

        if ($records->isEmpty()) {
            $this->info('No Ed25519 attestations are missing a stored statement.');

            return self::SUCCESS;
        }

        // The statement embeds the site's canonical URL as it stood at
        // issuance. The live URL is tried first; the pre-migration base
        // covers every record signed before the November 2026 move from
        // dvaughnhouse.org to glenride.com. A candidate is accepted
        // only when the record's own signature verifies against it, so
        // a wrong guess can never store a false statement.
        $candidates = array_values(array_unique(array_filter(array_merge(
            [(string) config('site.url', 'https://glenride.com')],
            (array) $this->option('base-url'),
            ['https://dvaughnhouse.org'],
        ))));

        $originalBase = (string) config('site.url', 'https://glenride.com');

        $stored = 0;
        $unresolved = [];

        try {
            foreach ($records as $record) {
                $found = null;
                $foundBase = null;

                foreach ($candidates as $base) {
                    Config::set('site.url', $base);

                    $fresh = $record->fresh();

                    if ($fresh === null) {
                        continue;
                    }

                    if ($keys->verify(
                        $service->signedPayload($fresh),
                        (string) $record->signature,
                        (string) $record->key_id,
                    )) {
                        $found = $fresh->statement();
                        $foundBase = $base;

                        break;
                    }
                }

                if ($found === null) {
                    $unresolved[] = $record->public_id;
                    $this->error("{$record->public_id}: no candidate base URL verifies; left unchanged for human review.");

                    continue;
                }

                $record->update(['statement_text' => $found]);
                $stored++;
                $this->info("{$record->public_id}: stored statement signed under {$foundBase}.");
            }
        } finally {
            Config::set('site.url', $originalBase);
        }

        if ($unresolved !== []) {
            $this->error(count($unresolved).' record(s) could not be backfilled: '.implode(', ', $unresolved));

            return self::FAILURE;
        }

        $this->info("Stored statements for {$stored} attestation(s). Verification now reads the stored statement, not the live canonical URL.");

        return self::SUCCESS;
    }
}
