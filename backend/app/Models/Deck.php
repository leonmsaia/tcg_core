<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Deck model representing a player's deck of cards.
 */
class Deck extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user who owns this deck.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all cards in this deck with quantities.
     */
    public function cards(): BelongsToMany
    {
        return $this->belongsToMany(Card::class, 'deck_cards')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Get the deck cards pivot records.
     */
    public function deckCards(): HasMany
    {
        return $this->hasMany(DeckCard::class);
    }

    /**
     * Get total number of cards in the deck.
     */
    public function getTotalCardsAttribute(): int
    {
        return $this->deckCards->sum('quantity');
    }

    /**
     * Get all card IDs as a flat array (respecting quantities).
     */
    public function getCardIdsArray(): array
    {
        $cardIds = [];
        foreach ($this->deckCards as $deckCard) {
            for ($i = 0; $i < $deckCard->quantity; $i++) {
                $cardIds[] = $deckCard->card_id;
            }
        }
        return $cardIds;
    }

    /**
     * Add a card to the deck.
     */
    public function addCard(Card $card, int $quantity = 1): void
    {
        $existing = $this->deckCards()->where('card_id', $card->id)->first();
        
        if ($existing) {
            $existing->increment('quantity', $quantity);
        } else {
            $this->deckCards()->create([
                'card_id' => $card->id,
                'quantity' => $quantity,
            ]);
        }
    }

    /**
     * Remove a card from the deck.
     */
    public function removeCard(Card $card, int $quantity = 1): void
    {
        $existing = $this->deckCards()->where('card_id', $card->id)->first();
        
        if ($existing) {
            if ($existing->quantity <= $quantity) {
                $existing->delete();
            } else {
                $existing->decrement('quantity', $quantity);
            }
        }
    }
}

