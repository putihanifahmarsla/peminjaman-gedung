<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('recommendation_logs', function (Blueprint $table) {
            $table->integer('priority_score')
                ->nullable()
                ->after('recommendation_reason');

            $table->integer('ranking')
                ->nullable()
                ->after('priority_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recommendation_logs', function (Blueprint $table) {
            $table->dropColumn([
                'priority_score',
                'ranking'
            ]);
        });
    }
};
