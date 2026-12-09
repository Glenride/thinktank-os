# Witness attestation incident checklist

Draft Dec 9, 2026. Key-handling steps are D'Vaughn's hands only. Halt rule for every mode: stop issuing until cleared; never re-sign as a diagnostic.

## Signing key unavailable
Detect: issuance fails signing; check container secret mount presence (names only, never values). Recover: restore Docker secret delivery per custody Option A, verify sign+verify on a test payload, resume.

## Signature shows not verified
Detect: public page state vs artisan verify. Recover: reconstruct payload from stored fields incl. statement_text, verify offline against published key. Do not re-sign.

## Timestamp failure
Detect: timestamp_status failed/pending; inspect RFC 3161 status, not HTTP code. Recover: attestations:timestamp-missing retry; DigiCert active, FreeTSA legacy verify only.

## Anchor failure / RPC outage
Detect: anchor_tx missing or tx reverted. Recover: issuance stands; re-anchor when chain/RPC returns; mainnet still gated (audit + his word + 25 attestations).

## Hash parity / claim mismatch
Detect: gate 3/4 failure. Recover: preserve bytes, hold edition, escalate. Never re-record hash to fit.

## Suspected key compromise
Detect: his call. Recover: halt issuance, mark key, rotate to new key ID, review every record signed under old key, publish status. His hands only.

## Revocation needed
Human act with reason; record stays readable, status revoked, issuance log entry remains.
