<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * MatchPlayer model representing a player's state in a match.
 * Stores life total, deck state, hand, battlefield, and graveyard.
 */
class MatchPlayer extends Model
{
    use HasFactory;

    protected $fillable = [
        'match_id',
        'user_id',
        'life_total',
        'deck_state',
        'hand_state',
        'battlefield_state',
        'graveyard_state',
        'gold_played_this_turn',
    ];

    protected function casts(): array
    {
        return [
            'life_total' => 'integer',
            'deck_state' => 'array',
            'hand_state' => 'array',
            'battlefield_state' => 'array',
            'graveyard_state' => 'array',
            'gold_played_this_turn' => 'boolean',
        ];
    }

    /**
     * Get the match this player state belongs to.
     */
    public function match(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'match_id');
    }

    /**
     * Get the user this player state belongs to.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if this player is alive (has positive life).
     */
    public function isAlive(): bool
    {
        return $this->life_total > 0;
    }

    /**
     * Get the number of Gold cards on the battlefield.
     */
    public function getAvailableGold(): int
    {
        $battlefield = $this->battlefield_state ?? [];
        $goldCards = array_filter($battlefield, fn($card) => ($card['card_type'] ?? '') === 'GOLD');
        return count($goldCards);
    }

    /**
     * Get creatures on the battlefield.
     */
    public function getCreatures(): array
    {
        $battlefield = $this->battlefield_state ?? [];
        return array_filter($battlefield, fn($card) => ($card['card_type'] ?? '') === 'CREATURE');
    }

    /**
     * Get number of cards in hand.
     */
    public function getHandSize(): int
    {
        return count($this->hand_state ?? []);
    }

    /**
     * Get number of cards in deck.
     */
    public function getDeckSize(): int
    {
        return count($this->deck_state ?? []);
    }

    /**
     * Draw a card from the deck to hand.
     */
    public function drawCard(): ?array
    {
        $deck = $this->deck_state ?? [];
        $hand = $this->hand_state ?? [];

        if (empty($deck)) {
            return null;
        }

        $drawnCard = array_shift($deck);
        $hand[] = $drawnCard;

        $this->deck_state = $deck;
        $this->hand_state = $hand;

        return $drawnCard;
    }

    /**
     * Remove a card from hand by index.
     */
    public function removeFromHand(int $index): ?array
    {
        $hand = $this->hand_state ?? [];

        if (!isset($hand[$index])) {
            return null;
        }

        $card = $hand[$index];
        array_splice($hand, $index, 1);
        $this->hand_state = array_values($hand);

        return $card;
    }

    /**
     * Add a card to the battlefield.
     */
    public function addToBattlefield(array $cardInstance): void
    {
        $battlefield = $this->battlefield_state ?? [];
        $cardInstance['instance_id'] = uniqid('card_');
        $battlefield[] = $cardInstance;
        $this->battlefield_state = $battlefield;
    }

    /**
     * Add a card to the graveyard.
     */
    public function addToGraveyard(array $card): void
    {
        $graveyard = $this->graveyard_state ?? [];
        $graveyard[] = $card;
        $this->graveyard_state = $graveyard;
    }

    /**
     * Take damage (reduce life total).
     */
    public function takeDamage(int $amount): void
    {
        $this->life_total = max(0, $this->life_total - $amount);
    }

    /**
     * Reset per-turn flags.
     */
    public function resetTurnFlags(): void
    {
        $this->gold_played_this_turn = false;
    }
}

