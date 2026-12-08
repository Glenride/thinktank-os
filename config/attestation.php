<?php

/*
|--------------------------------------------------------------------------
| Glenride attestation signing keys and trusted timestamping
|--------------------------------------------------------------------------
|
| Public keys are PUBLIC material: they are published on the key
| statement page and in the protocol so anyone can verify a signature
| without trusting Glenride's server. The private signing key is NEVER
| in this file: it lives only in the application environment
| (ATTESTATION_SIGNING_KEY, base64) on the issuing host, mode 600,
| and is never copied, printed, logged, or committed.
|
| Rotation: add the new key here under a new key ID, set
| ATTESTATION_KEY_ID to the new ID, and replace the environment secret.
| Old public keys stay listed (status retired/revoked) forever, so
| signatures made under them keep verifying. See ATTESTATION-PROTOCOL.md
| section 18 (key management) for the full procedure.
|
| No FIPS 140-3 validated module is in use; none is claimed.
|
*/

return [
    /*
     * The key ID new issuances sign under. Records carry the key ID they
     * were signed with, so verification always uses the right public key.
     */
    'active_key_id' => env('ATTESTATION_KEY_ID', 'glenride-ed25519-2026-11'),

    /*
     * Base64-encoded Ed25519 secret key (libsodium). Read from the
     * environment only. Tests override this config value with an
     * ephemeral keypair; production reads the host environment.
     */
    'signing_key' => env('ATTESTATION_SIGNING_KEY'),

    /*
     * Encrypted-at-rest signing key (custody Option A, decided
     * 2026-11-26): the Ed25519 secret is stored as a libsodium
     * secretbox blob in a file delivered as a Docker secret, with the
     * key-encryption key in a separate secret file. When both paths
     * are configured, SigningKeyService decrypts at runtime and the
     * plaintext ATTESTATION_SIGNING_KEY value is not used.
     */
    'signing_key_file' => env('ATTESTATION_SIGNING_KEY_FILE'),
    'kek_file' => env('ATTESTATION_KEK_FILE'),

    /*
     * Published public keys, by key ID. The fingerprint is the SHA-256
     * (hex) of the raw 32-byte public key. The binding below is Glenride's
     * published statement; it is NOT a certificate issued by a
     * certificate authority.
     */
    'keys' => [
        'glenride-ed25519-2026-11' => [
            'algorithm' => 'Ed25519',
            'public_key' => '/WCuHz/Zurc3HM7hCf1ygLmKA3lgEA1/ju7YbFn5UIc=',
            'fingerprint' => 'ccd5920c4541b769e8a084cf1753dda6f33edd85b6c6479f25ddcc7d3327a600',
            'identity' => "D'Vaughn House, principal of Glenride",
            'effective_from' => '2026-11-17',
            'status' => 'active',
        ],
    ],

    /*
     * RFC 3161 trusted timestamping. A timestamp token is requested
     * for each new issuance and stored on the record. If the TSA is
     * unreachable, issuance still completes and the record is marked
     * timestamp-pending; the attestations:timestamp-missing command
     * retries. No timestamp is ever invented.
     *
     * Active authority (since 2026-12-08): DigiCert's public TSA at
     * http://timestamp.digicert.com — free, no account, in continuous
     * operation for code-signing timestamping. FreeTSA was the
     * authority from launch until 2026-12-07, when its server began
     * rejecting every request ("Error during serial number
     * generation"); it stays listed below so tokens already issued
     * under it keep verifying. Verification accepts a token from any
     * listed authority; the record's timestamp_source names which
     * authority issued that record's token.
     */
    'timestamp_enabled' => env('ATTESTATION_TIMESTAMP_ENABLED', true),
    'tsa_url' => env('ATTESTATION_TSA_URL', 'http://timestamp.digicert.com'),
    'timestamp_authorities' => [
        'http://timestamp.digicert.com' => [
            'cacert' => resource_path('certs/digicert/cacert.pem'),
            'cert' => resource_path('certs/digicert/tsa.crt'),
        ],
        'https://freetsa.org/tsr' => [
            'cacert' => resource_path('certs/freetsa/cacert.pem'),
            'cert' => resource_path('certs/freetsa/tsa.crt'),
        ],
    ],
];
