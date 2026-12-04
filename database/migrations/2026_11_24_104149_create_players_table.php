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
        Schema::create('players', function (Blueprint $table) {
            $table->id();

            $table->foreignUuid('team_id')
                ->references('id')
                ->on('teams')
                ->onDelete('cascade');

            $table->string('player_first_name');
            $table->string('player_last_name');

            $table->integer('player_jersey_number');

            $table->boolean('paid')->default(false);
            
            $table->timestamps();

            $table->unique(['team_id', 'player_jersey_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
