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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('card_code', 20);
            $table->string('name_oracle', 200);
            $table->string('name_en', 200);
            $table->string('name_jp', 60)->nullable();
            $table->string('name_jp_reading', 100)->nullable();
            $table->enum('type', ['spirit', 'nexus', 'magic', 'brave', 'ultimate', 'otherworld'])->nullable();
            $table->string('color', 10)->nullable();
            $table->boolean('is_revival')->default(false);
            $table->boolean('is_contract')->default(false);
            $table->unsignedTinyInteger('cost')->nullable();
            $table->string('reduction', 10)->nullable();
            $table->text('effect_raw')->nullable();
            $table->text('effect_raw_jp')->nullable();
            $table->string('symbols', 10)->nullable();
            $table->text('extra')->nullable();
            $table->boolean('need_review')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
