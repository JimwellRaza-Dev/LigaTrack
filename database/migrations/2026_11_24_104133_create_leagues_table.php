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
        Schema::create('leagues', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreignId('management_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->string('league_name');
            $table->boolean('ongoing')->default(true);
            $table->timestamp('finished_at')->nullable();

            $table->timestamps();

            $table->unique(['management_id', 'league_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leagues');
    }
};
