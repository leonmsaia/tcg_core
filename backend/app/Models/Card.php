<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Enums\CardType;

/**
 * Card model representing a card template in the TCG game.
 * 
 * Cards can be of types: CREATURE, INSTANT, ENCHANTMENT, ARTIFACT, GOLD
 */
class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'card_type',
        'cost',
        'attack',
        'defense',
        'rarity',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'card_type' => CardType::class,
            'cost' => 'integer',
            'attack' => 'integer',
            'defense' => 'integer',
            'metadata' => 'array',
        ];
    }

    /**
     * Get decks that contain this card.
     */
    public function decks(): BelongsToMany
    {
        return $this->belongsToMany(Deck::class, 'deck_cards')
            ->withPivot('quantity')
            ->withTimestamps();
    }

    /**
     * Check if this card is a creature.
     */
    public function isCreature(): bool
    {
        return $this->card_type === CardType::CREATURE;
    }

    /**
     * Check if this card is a Gold resource card.
     */
    public function isGold(): bool
    {
        return $this->card_type === CardType::GOLD;
    }

    /**
     * Check if this card is an instant spell.
     */
    public function isInstant(): bool
    {
        return $this->card_type === CardType::INSTANT;
    }

    /**
     * Get the cost display string.
     */
    public function getCostDisplayAttribute(): string
    {
        return $this->cost > 0 ? "{$this->cost} Gold" : "Free";
    }

    /**
     * Get the stats display for creatures.
     */
    public function getStatsDisplayAttribute(): ?string
    {
        if (!$this->isCreature()) {
            return null;
        }
        return "{$this->attack}/{$this->defense}";
    }
}

