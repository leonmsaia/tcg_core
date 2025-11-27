<?php

namespace App\Enums;

/**
 * Enum representing the types of cards in the TCG game.
 */
enum CardType: string
{
    case CREATURE = 'CREATURE';
    case INSTANT = 'INSTANT';
    case ENCHANTMENT = 'ENCHANTMENT';
    case ARTIFACT = 'ARTIFACT';
    case GOLD = 'GOLD';

    /**
     * Check if this card type stays on the battlefield.
     */
    public function isPermanent(): bool
    {
        return match($this) {
            self::CREATURE, self::ENCHANTMENT, self::ARTIFACT, self::GOLD => true,
            self::INSTANT => false,
        };
    }

    /**
     * Get a human-readable label for this card type.
     */
    public function label(): string
    {
        return match($this) {
            self::CREATURE => 'Creature',
            self::INSTANT => 'Instant',
            self::ENCHANTMENT => 'Enchantment',
            self::ARTIFACT => 'Artifact',
            self::GOLD => 'Gold',
        };
    }
}

