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
        Schema::create('match_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('match_id')->constrained()->onDelete('cascade');
            $table->foreignId('player_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action_type'); // PLAY_CARD, ATTACK, END_TURN, DRAW_CARD, etc.
            $table->json('payload')->nullable(); // Action details (card IDs, targets, etc.)
            $table->unsignedInteger('turn_number');
            $table->timestamp('created_at')->nullable();

            $table->index(['match_id', 'turn_number']);
            $table->index('action_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('match_actions');
    }
};

