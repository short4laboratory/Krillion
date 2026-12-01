<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * QRank scores (long-term views across all Wikimedia projects) for the Wikidata items on our answer keys,
 * indexed from the local QRank dump so lookups don't re-read the whole file.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('qrank_entries', function (Blueprint $table) {
            $table->string('qid', 32)->primary();
            $table->unsignedBigInteger('score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qrank_entries');
    }
};
