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
        Schema::create('card_set', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_id')->constrained('cards')->cascadeOnDelete();
            $table->foreignId('set_id')->constrained('sets')->cascadeOnDelete();
            $table->string('rarity', 10)->nullable();
            $table->string('artist', 45)->nullable();
            $table->text('flavor')->nullable();
            $table->text('flavor_jp')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->text('image_path')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('card_set');
    }
};
