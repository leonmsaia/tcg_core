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
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('card_type'); // CREATURE, INSTANT, ENCHANTMENT, ARTIFACT, GOLD
            $table->unsignedTinyInteger('cost')->default(0); // Gold cost
            $table->unsignedTinyInteger('attack')->nullable(); // Only for creatures
            $table->unsignedTinyInteger('defense')->nullable(); // Only for creatures
            $table->string('rarity')->nullable(); // COMMON, UNCOMMON, RARE, LEGENDARY
            $table->json('metadata')->nullable(); // Extra effects/abilities
            $table->timestamps();

            $table->index('card_type');
            $table->index('cost');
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

