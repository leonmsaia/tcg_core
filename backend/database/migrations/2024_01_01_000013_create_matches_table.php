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
            $table->id();
            $table->string('status')->default('PENDING'); // PENDING, ONGOING, FINISHED
            $table->foreignId('current_player_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('winner_player_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('turn_number')->default(1);
            $table->json('configuration')->nullable(); // Game rules config
            $table->timestamps();

            $table->index('status');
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

