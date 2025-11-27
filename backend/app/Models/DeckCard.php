<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * DeckCard pivot model representing a card entry in a deck.
 */
class DeckCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'deck_id',
        'card_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    /**
     * Get the deck this entry belongs to.
     */
    public function deck(): BelongsTo
    {
        return $this->belongsTo(Deck::class);
    }

    /**
     * Get the card this entry references.
     */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }
}

