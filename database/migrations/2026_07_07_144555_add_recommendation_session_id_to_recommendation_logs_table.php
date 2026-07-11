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

            $table->unsignedBigInteger('recommendation_session_id')
                ->after('id');

            $table->foreign('recommendation_session_id')
                ->references('id')
                ->on('recommendation_sessions')
                ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recommendation_logs', function (Blueprint $table) {

            $table->dropForeign(['recommendation_session_id']);

            $table->dropColumn('recommendation_session_id');

        });
    }
};
