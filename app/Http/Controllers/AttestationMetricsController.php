<?php

namespace App\Http\Controllers;

use App\Models\Attestation;
use Illuminate\Http\Response;

/** Prometheus text exposition for attestation counts. Counts only, no record contents. */
class AttestationMetricsController extends Controller
{
    public function __invoke(): Response
    {
        $lines = ['# HELP witness_attestations Attestations by status', '# TYPE witness_attestations gauge'];
        foreach (['issued', 'challenged', 'revoked'] as $status) {
            $lines[] = 'witness_attestations{status="'.$status.'"} '.Attestation::where('status', $status)->count();
        }
        $lines[] = '# HELP witness_attestations_anchored Anchored attestations';
        $lines[] = '# TYPE witness_attestations_anchored gauge';
        $lines[] = 'witness_attestations_anchored '.Attestation::whereNotNull('anchor_tx')->count();
        $lines[] = '# HELP witness_attestations_timestamp_failed Failed timestamps';
        $lines[] = '# TYPE witness_attestations_timestamp_failed gauge';
        $lines[] = 'witness_attestations_timestamp_failed '.Attestation::where('timestamp_status', 'failed')->count();

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; version=0.0.4']);
    }

    /** Public revocation list: public ID, revoked-at, reason. No key material. */
    public function revocations(): Response
    {
        $rows = Attestation::where('status', 'revoked')->orderBy('revoked_at')
            ->get(['public_id', 'revoked_at', 'revocation_reason'])
            ->map(fn ($a) => ['public_id' => $a->public_id, 'revoked_at' => optional($a->revoked_at)->toIso8601String(), 'reason' => $a->revocation_reason]);

        return response(json_encode(['revoked' => $rows], JSON_PRETTY_PRINT), 200, ['Content-Type' => 'application/json']);
    }
}
