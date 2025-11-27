<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Card;

/**
 * Seeder for the initial card pool.
 * Creates a basic set of cards for the TCG demo.
 */
class CardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Gold Cards (Resource)
        $this->createGoldCards();

        // Creatures
        $this->createCreatures();

        // Instants
        $this->createInstants();

        // Enchantments
        $this->createEnchantments();

        // Artifacts
        $this->createArtifacts();
    }

    /**
     * Create Gold resource cards.
     */
    protected function createGoldCards(): void
    {
        $goldCards = [
            [
                'name' => 'Gold Coin',
                'slug' => 'gold-coin',
                'description' => 'A single gold coin. The basic currency of the realm.',
                'rarity' => 'COMMON',
            ],
            [
                'name' => 'Gold Nugget',
                'slug' => 'gold-nugget',
                'description' => 'A raw gold nugget, fresh from the mines.',
                'rarity' => 'COMMON',
            ],
            [
                'name' => 'Gold Bar',
                'slug' => 'gold-bar',
                'description' => 'A refined gold bar, symbol of wealth.',
                'rarity' => 'COMMON',
            ],
        ];

        foreach ($goldCards as $card) {
            Card::create(array_merge($card, [
                'card_type' => 'GOLD',
                'cost' => 0,
            ]));
        }
    }

    /**
     * Create Creature cards.
     */
    protected function createCreatures(): void
    {
        $creatures = [
            // Cost 1 creatures
            [
                'name' => 'Goblin Scout',
                'slug' => 'goblin-scout',
                'description' => 'A sneaky goblin that lurks in the shadows.',
                'cost' => 1,
                'attack' => 1,
                'defense' => 1,
                'rarity' => 'COMMON',
            ],
            [
                'name' => 'Forest Sprite',
                'slug' => 'forest-sprite',
                'description' => 'A tiny magical creature of the woods.',
                'cost' => 1,
                'attack' => 2,
                'defense' => 1,
                'rarity' => 'COMMON',
            ],
            // Cost 2 creatures
            [
                'name' => 'Elven Archer',
                'slug' => 'elven-archer',
                'description' => 'A skilled marksman from the ancient forests.',
                'cost' => 2,
                'attack' => 2,
                'defense' => 2,
                'rarity' => 'COMMON',
            ],
            [
                'name' => 'Stone Golem',
                'slug' => 'stone-golem',
                'description' => 'A construct of animated stone, slow but sturdy.',
                'cost' => 2,
                'attack' => 1,
                'defense' => 4,
                'rarity' => 'UNCOMMON',
            ],
            // Cost 3 creatures
            [
                'name' => 'Knight of the Realm',
                'slug' => 'knight-of-the-realm',
                'description' => 'A valiant knight sworn to protect the kingdom.',
                'cost' => 3,
                'attack' => 3,
                'defense' => 3,
                'rarity' => 'UNCOMMON',
            ],
            [
                'name' => 'Shadow Assassin',
                'slug' => 'shadow-assassin',
                'description' => 'Strikes from the darkness with deadly precision.',
                'cost' => 3,
                'attack' => 4,
                'defense' => 2,
                'rarity' => 'RARE',
            ],
            // Cost 4 creatures
            [
                'name' => 'Fire Drake',
                'slug' => 'fire-drake',
                'description' => 'A young dragon with a fiery temper.',
                'cost' => 4,
                'attack' => 4,
                'defense' => 4,
                'rarity' => 'RARE',
            ],
            [
                'name' => 'Ancient Treant',
                'slug' => 'ancient-treant',
                'description' => 'A living tree that has witnessed centuries pass.',
                'cost' => 4,
                'attack' => 3,
                'defense' => 6,
                'rarity' => 'RARE',
            ],
            // Cost 5 creatures
            [
                'name' => 'Dragon Lord',
                'slug' => 'dragon-lord',
                'description' => 'The mightiest of all dragons, ruler of the skies.',
                'cost' => 5,
                'attack' => 6,
                'defense' => 5,
                'rarity' => 'LEGENDARY',
            ],
        ];

        foreach ($creatures as $creature) {
            Card::create(array_merge($creature, [
                'card_type' => 'CREATURE',
            ]));
        }
    }

    /**
     * Create Instant spell cards.
     */
    protected function createInstants(): void
    {
        $instants = [
            [
                'name' => 'Lightning Bolt',
                'slug' => 'lightning-bolt',
                'description' => 'Deal 3 damage to target player.',
                'cost' => 1,
                'rarity' => 'COMMON',
                'metadata' => [
                    'effect' => [
                        'type' => 'DAMAGE_PLAYER',
                        'amount' => 3,
                    ],
                ],
            ],
            [
                'name' => 'Healing Touch',
                'slug' => 'healing-touch',
                'description' => 'Restore 4 life to yourself.',
                'cost' => 2,
                'rarity' => 'COMMON',
                'metadata' => [
                    'effect' => [
                        'type' => 'HEAL_PLAYER',
                        'amount' => 4,
                    ],
                ],
            ],
            [
                'name' => 'Arcane Insight',
                'slug' => 'arcane-insight',
                'description' => 'Draw 2 cards.',
                'cost' => 2,
                'rarity' => 'UNCOMMON',
                'metadata' => [
                    'effect' => [
                        'type' => 'DRAW_CARDS',
                        'amount' => 2,
                    ],
                ],
            ],
            [
                'name' => 'Fireball',
                'slug' => 'fireball',
                'description' => 'Deal 5 damage to target player.',
                'cost' => 3,
                'rarity' => 'RARE',
                'metadata' => [
                    'effect' => [
                        'type' => 'DAMAGE_PLAYER',
                        'amount' => 5,
                    ],
                ],
            ],
        ];

        foreach ($instants as $instant) {
            Card::create(array_merge($instant, [
                'card_type' => 'INSTANT',
            ]));
        }
    }

    /**
     * Create Enchantment cards.
     */
    protected function createEnchantments(): void
    {
        $enchantments = [
            [
                'name' => 'Shield of Faith',
                'slug' => 'shield-of-faith',
                'description' => 'Your creatures gain +0/+1 defense.',
                'cost' => 2,
                'rarity' => 'UNCOMMON',
                'metadata' => [
                    'effect' => [
                        'type' => 'BUFF_DEFENSE',
                        'amount' => 1,
                        'target' => 'ALL_FRIENDLY_CREATURES',
                    ],
                ],
            ],
            [
                'name' => 'War Banner',
                'slug' => 'war-banner',
                'description' => 'Your creatures gain +1/+0 attack.',
                'cost' => 3,
                'rarity' => 'RARE',
                'metadata' => [
                    'effect' => [
                        'type' => 'BUFF_ATTACK',
                        'amount' => 1,
                        'target' => 'ALL_FRIENDLY_CREATURES',
                    ],
                ],
            ],
        ];

        foreach ($enchantments as $enchantment) {
            Card::create(array_merge($enchantment, [
                'card_type' => 'ENCHANTMENT',
            ]));
        }
    }

    /**
     * Create Artifact cards.
     */
    protected function createArtifacts(): void
    {
        $artifacts = [
            [
                'name' => 'Crystal Orb',
                'slug' => 'crystal-orb',
                'description' => 'At the start of your turn, look at the top card of your deck.',
                'cost' => 1,
                'rarity' => 'UNCOMMON',
                'metadata' => [
                    'effect' => [
                        'type' => 'SCRY',
                        'amount' => 1,
                        'trigger' => 'START_OF_TURN',
                    ],
                ],
            ],
            [
                'name' => 'Mana Crystal',
                'slug' => 'mana-crystal',
                'description' => 'Counts as an additional Gold resource.',
                'cost' => 2,
                'rarity' => 'RARE',
                'metadata' => [
                    'effect' => [
                        'type' => 'EXTRA_GOLD',
                        'amount' => 1,
                    ],
                ],
            ],
        ];

        foreach ($artifacts as $artifact) {
            Card::create(array_merge($artifact, [
                'card_type' => 'ARTIFACT',
            ]));
        }
    }
}

