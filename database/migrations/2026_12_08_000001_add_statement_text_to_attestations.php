<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Store the exact attestation statement signed at issuance.
     *
     * The signed payload embeds the rendered statement, and the
     * statement embeds the site's canonical URL, read live from
     * config at signing and at verification time. When the site moved
     * from dvaughnhouse.org to glenride.com (November 2026), every
     * previously issued Ed25519 record stopped verifying: the
     * statement rebuilt at verification no longer matched the bytes
     * signed at issuance. Storing the statement makes verification
     * reproducible from stored fields alone, so no later config,
     * wording, or URL change can break an issued record. Nullable so
     * already-issued records keep verifying through the live render
     * until backfilled (attestations:backfill-statements).
     */
    public function up(): void
    {
        Schema::table('attestations', function (Blueprint $table) {
            $table->text('statement_text')->nullable()->after('claim');
        });
    }

    public function down(): void
    {
        Schema::table('attestations', function (Blueprint $table) {
            $table->dropColumn('statement_text');
        });
    }
};
