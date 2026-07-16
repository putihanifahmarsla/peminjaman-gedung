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
        Schema::create('recommendation_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('recommendation_session_id')->constrained('recommendation_sessions')->cascadeOnDelete();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();

            $table->integer('step')->nullable();

            $table->enum('constraint_result', ['valid', 'invalid']);

            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            $table->string('reason_code')->nullable();
            $table->string('recommendation_reason')->nullable();
            $table->integer('priority_score')->nullable();
            $table->integer('capacity_gap')->nullable();
            $table->integer('ranking')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommendation_logs');
    }
};
