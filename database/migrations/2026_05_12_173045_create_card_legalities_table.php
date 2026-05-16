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
        Schema::create('card_legalities', function (Blueprint $table) {
            $table->unsignedBigInteger('card_id');
            $table->enum('eternal', ['legal', 'banned', 'limited to 1', 'limited to 2', 'limited to 20', 'excluded'])->nullable();
            $table->enum('standard', ['legal', 'banned', 'limited to 1', 'limited to 2', 'limited to 20', 'excluded'])->nullable();
            $table->enum('diva', ['legal', 'banned', 'limited to 1', 'limited to 2', 'limited to 20', 'excluded'])->nullable();
            $table->enum('diva_producer_cup', ['legal', 'banned', 'limited to 1', 'limited to 2', 'limited to 20', 'excluded'])->nullable();
            $table->enum('collaboration', ['legal', 'banned', 'limited to 1', 'limited to 2', 'limited to 20', 'excluded'])->nullable();
            $table->enum('collaboration_extreme', ['legal', 'banned', 'limited to 1', 'limited to 2', 'limited to 20', 'excluded'])->nullable();

            $table->primary('card_id');
            $table->foreign('card_id')->references('id')->on('cards')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_legalities');
    }
};
