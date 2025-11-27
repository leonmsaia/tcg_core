<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MatchAction model representing a logged action in a match.
 * Used for game history and replay functionality.
 */
class MatchAction extends Model
{
    use HasFactory;

    const UPDATED_AT = null; // Only track created_at

    protected $fillable = [
        'match_id',
        'player_id',
        'action_type',
        'payload',
        'turn_number',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'turn_number' => 'integer',
        ];
    }

    /**
     * Get the match this action belongs to.
     */
    public function match(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    /**
     * Get the player who performed this action.
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    /**
     * Check if this is a play card action.
     */
    public function isPlayCard(): bool
    {
        return $this->action_type === 'PLAY_CARD';
    }

    /**
     * Check if this is an attack action.
     */
    public function isAttack(): bool
    {
        return $this->action_type === 'ATTACK';
    }

    /**
     * Check if this is an end turn action.
     */
    public function isEndTurn(): bool
    {
        return $this->action_type === 'END_TURN';
    }

    /**
     * Get a human-readable description of this action.
     */
    public function getDescription(): string
    {
        $playerName = $this->player?->name ?? 'Unknown';
        
        return match($this->action_type) {
            'PLAY_CARD' => "{$playerName} played a card",
            'ATTACK' => "{$playerName} attacked",
            'END_TURN' => "{$playerName} ended their turn",
            'DRAW_CARD' => "{$playerName} drew a card",
            'GAME_START' => "Game started",
            'GAME_END' => "Game ended",
            default => "{$playerName} performed {$this->action_type}",
        };
    }
}

