<?php

namespace App\Services\Attestation;

/** Validates one attestation proof array against docs/attestation/proof.schema.json rules. Returns failing field names, never a bare boolean. Read-only. */
class ProofValidator
{
    public function validate(array $proof): array
    {
        $errors = [];
        foreach (['public_id','subject_kind','subject_title','subject_hash','claim','issued_at','issuer_name','status','signature','signature_method','version'] as $f) {
            if (!array_key_exists($f, $proof) || $proof[$f] === null || $proof[$f] === '') $errors[] = $f;
        }
        if (isset($proof['public_id']) && !preg_match('/^GLR-AT-[0-9]{4}-[A-Z0-9]{6}$/', (string)$proof['public_id'])) $errors[] = 'public_id';
        if (isset($proof['subject_hash']) && !preg_match('/^[a-f0-9]{64}$/', (string)$proof['subject_hash'])) $errors[] = 'subject_hash';
        if (isset($proof['status']) && !in_array($proof['status'], ['issued','challenged','revoked'], true)) $errors[] = 'status';
        if (($proof['status'] ?? null) === 'revoked' && empty($proof['revoked_at'])) $errors[] = 'revoked_at';
        if (!empty($proof['expires_at']) && strtotime((string)$proof['expires_at']) !== false && strtotime((string)$proof['expires_at']) < time()) $errors[] = 'expired';
        return ['valid' => $errors === [], 'errors' => array_values(array_unique($errors))];
    }
}
