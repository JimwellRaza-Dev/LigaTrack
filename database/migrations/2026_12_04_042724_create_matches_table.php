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
        Schema::create('matches', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('division_id')
                ->references('id')
                ->on('divisions')
                ->onDelete('cascade');

            $table->enum('match_type', ['elimination_round', 'quarter_finals', 'semi_finals', 'battle_for_third', 'finals']);

            $table->string('team_A');
            $table->string('team_B');

            $table->unsignedInteger('quarter_1_to_3_duration');
            $table->unsignedInteger('quarter_4_duration');
            $table->unsignedInteger('overtime_duration');

            $table->boolean('started')->default(false);
            $table->boolean('postponed')->default(false);

            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};