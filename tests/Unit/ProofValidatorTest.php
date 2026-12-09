<?php

namespace Tests\Unit;

use App\Services\Attestation\ProofValidator;
use PHPUnit\Framework\TestCase;

class ProofValidatorTest extends TestCase
{
    private function proof(): array { return ['public_id'=>'GLR-AT-2026-ABC123','subject_kind'=>'report','subject_title'=>'Digest','subject_hash'=>str_repeat('a',64),'claim'=>'c','issued_at'=>'2026-12-09T00:00:00Z','issuer_name'=>'Glenride','status'=>'issued','signature'=>'s','signature_method'=>'ed25519','version'=>1]; }
    public function test_valid_proof_passes(): void { $this->assertTrue((new ProofValidator)->validate($this->proof())['valid']); }
    public function test_missing_fields_named(): void { $p=$this->proof(); unset($p['claim'],$p['issued_at']); $r=(new ProofValidator)->validate($p); $this->assertFalse($r['valid']); $this->assertContains('claim',$r['errors']); }
    public function test_expired_named(): void { $p=$this->proof(); $p['expires_at']='2020-01-01T00:00:00Z'; $this->assertContains('expired',(new ProofValidator)->validate($p)['errors']); }
}
