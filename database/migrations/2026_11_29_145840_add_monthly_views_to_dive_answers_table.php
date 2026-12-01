<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Answers now record the median monthly Wikipedia views of their article, shown to players as evidence.
 * Older answers keep their 60-day `pageviews`.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('dive_answers', function (Blueprint $table) {
            $table->unsignedBigInteger('monthly_views')->nullable()->after('pageviews');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dive_answers', function (Blueprint $table) {
            $table->dropColumn('monthly_views');
        });
    }
};
