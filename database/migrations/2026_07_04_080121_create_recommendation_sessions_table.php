<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendation_sessions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('borrowing_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->decimal('execution_time_ms', 10, 3);

            $table->unsignedInteger('checked_buildings');

            $table->unsignedInteger('valid_candidates');

            $table->unsignedInteger('backtracking_count');

            $table->boolean('solution_found');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendation_sessions');
    }
};
