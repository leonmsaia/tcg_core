<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Enums\MatchStatus;

/**
 * GameMatch model representing a match between two players.
 * Named GameMatch to avoid conflict with PHP's reserved 'match' keyword.
 */
class GameMatch extends Model
{
    use HasFactory;

    protected $table = 'matches';

    protected $fillable = [
        'status',
        'current_player_id',
        'winner_player_id',
        'turn_number',
        'configuration',
    ];

    protected function casts(): array
    {
        return [
            'status' => MatchStatus::class,
            'turn_number' => 'integer',
            'configuration' => 'array',
        ];
    }

    /**
     * Default configuration for a new match.
     */
    public static function defaultConfiguration(): array
    {
        return [
            'starting_life' => 20,
            'starting_hand_size' => 5,
            'max_hand_size' => 7,
            'first_player_draws' => false, // First player doesn't draw on turn 1
        ];
    }

    /**
     * Get the current player (whose turn it is).
     */
    public function currentPlayer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'current_player_id');
    }

    /**
     * Get the winner of the match.
     */
    public function winner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'winner_player_id');
    }

    /**
     * Get all players participating in this match.
     */
    public function players(): HasMany
    {
        return $this->hasMany(MatchPlayer::class, 'match_id');
    }

    /**
     * Get all actions logged for this match.
     */
    public function actions(): HasMany
    {
        return $this->hasMany(MatchAction::class, 'match_id');
    }

    /**
     * Check if the match is still ongoing.
     */
    public function isOngoing(): bool
    {
        return $this->status === MatchStatus::ONGOING;
    }

    /**
     * Check if the match is finished.
     */
    public function isFinished(): bool
    {
        return $this->status === MatchStatus::FINISHED;
    }

    /**
     * Get the opponent player for a given user.
     */
    public function getOpponent(User $user): ?MatchPlayer
    {
        return $this->players()->where('user_id', '!=', $user->id)->first();
    }

    /**
     * Get the MatchPlayer record for a user.
     */
    public function getPlayerState(User $user): ?MatchPlayer
    {
        return $this->players()->where('user_id', $user->id)->first();
    }

    /**
     * Get configuration value with default fallback.
     */
    public function getConfig(string $key, mixed $default = null): mixed
    {
        return $this->configuration[$key] ?? self::defaultConfiguration()[$key] ?? $default;
    }
}

