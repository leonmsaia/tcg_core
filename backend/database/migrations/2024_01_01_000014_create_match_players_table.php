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
        Schema::create('match_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('life_total')->default(20);
            $table->json('deck_state')->nullable(); // Card IDs in library (order matters)
            $table->json('hand_state')->nullable(); // Card data in hand
            $table->json('battlefield_state')->nullable(); // Card instances on board
            $table->json('graveyard_state')->nullable(); // Discarded/destroyed cards
            $table->boolean('gold_played_this_turn')->default(false);
            $table->timestamps();

            $table->unique(['match_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_players');
    }
};

