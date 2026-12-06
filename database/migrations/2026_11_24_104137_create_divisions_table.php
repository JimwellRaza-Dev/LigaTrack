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
        Schema::create('divisions', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignUuid('league_id')
                ->references('id')
                ->on('leagues')
                ->onDelete('cascade');
            
            $table->enum('division_type', ['Junior/Senior', 'Senior', 'Junior', 'Midget', 'Mini-Midget']);
            $table->timestamps();

            $table->unique(['league_id', 'division_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};
