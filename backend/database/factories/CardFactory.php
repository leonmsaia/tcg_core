<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Enums\CardType;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Card>
 */
class CardFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);
        $cardType = fake()->randomElement(CardType::cases());

        return [
            'name' => ucwords($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'card_type' => $cardType->value,
            'cost' => $cardType === CardType::GOLD ? 0 : fake()->numberBetween(1, 5),
            'attack' => $cardType === CardType::CREATURE ? fake()->numberBetween(1, 6) : null,
            'defense' => $cardType === CardType::CREATURE ? fake()->numberBetween(1, 6) : null,
            'rarity' => fake()->randomElement(['COMMON', 'UNCOMMON', 'RARE', 'LEGENDARY']),
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the card is a creature.
     */
    public function creature(): static
    {
        return $this->state(fn (array $attributes) => [
            'card_type' => CardType::CREATURE->value,
            'attack' => fake()->numberBetween(1, 6),
            'defense' => fake()->numberBetween(1, 6),
        ]);
    }

    /**
     * Indicate that the card is gold.
     */
    public function gold(): static
    {
        return $this->state(fn (array $attributes) => [
            'card_type' => CardType::GOLD->value,
            'cost' => 0,
            'attack' => null,
            'defense' => null,
        ]);
    }
}

