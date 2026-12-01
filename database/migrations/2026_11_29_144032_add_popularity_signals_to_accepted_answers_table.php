<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Popularity now comes from several free signals (QRank, Wikidata sitelinks, 12-month median page views and
 * SUBTLEX-US word frequency), combined per question into a prior share of guesses that sums to 1.
 *
 * The old page-view, dictionary-frequency and weight columns stay for comparison. Every answer is marked
 * as unmeasured so `krillion:fetch-popularity` measures it again with the new signals.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('accepted_answers', function (Blueprint $table) {
            $table->string('wikidata_qid', 32)->nullable()->index()->after('resolved_article');
            $table->boolean('is_disambiguated')->default(false)->after('wikidata_qid');
            $table->unsignedInteger('sitelinks_count')->nullable()->after('weight');
            $table->unsignedBigInteger('qrank_score')->nullable()->after('sitelinks_count');
            $table->unsignedBigInteger('median_monthly_views')->nullable()->after('qrank_score');
            $table->float('subtlex_zipf')->nullable()->after('median_monthly_views');
            $table->float('salience_score')->nullable()->after('subtlex_zipf');
            $table->double('prior_share')->nullable()->after('salience_score');
            $table->string('popularity_source')->nullable()->after('prior_share');
        });

        DB::table('accepted_answers')->update(['popularity_fetched_at' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accepted_answers', function (Blueprint $table) {
            $table->dropIndex(['wikidata_qid']);
            $table->dropColumn([
                'wikidata_qid', 'is_disambiguated', 'sitelinks_count', 'qrank_score', 'median_monthly_views',
                'subtlex_zipf', 'salience_score', 'prior_share', 'popularity_source',
            ]);
        });
    }
};
