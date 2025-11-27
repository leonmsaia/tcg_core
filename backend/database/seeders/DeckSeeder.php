<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Card;
use App\Models\Deck;

/**
 * Seeder for demo decks.
 */
class DeckSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            $this->createStarterDeck($user);
        }
    }

    /**
     * Create a balanced starter deck for a user.
     */
    protected function createStarterDeck(User $user): void
    {
        $deck = Deck::create([
            'user_id' => $user->id,
            'name' => 'Starter Deck',
            'is_active' => true,
        ]);

        // Add Gold cards (10 total)
        $goldCards = Card::where('card_type', 'GOLD')->get();
        foreach ($goldCards as $goldCard) {
            $deck->addCard($goldCard, 3); // 3 of each gold type = 9 gold
        }
        // Add one more gold
        if ($goldCards->first()) {
            $deck->addCard($goldCards->first(), 1);
        }

        // Add creatures (15 total, mix of costs)
        $creatures = Card::where('card_type', 'CREATURE')
            ->orderBy('cost')
            ->get();

        // Low cost creatures (cost 1-2): 6 cards
        $lowCostCreatures = $creatures->where('cost', '<=', 2);
        foreach ($lowCostCreatures as $creature) {
            $deck->addCard($creature, 2);
        }

        // Mid cost creatures (cost 3): 4 cards
        $midCostCreatures = $creatures->where('cost', 3);
        foreach ($midCostCreatures as $creature) {
            $deck->addCard($creature, 2);
        }

        // High cost creatures (cost 4-5): 3 cards
        $highCostCreatures = $creatures->where('cost', '>=', 4)->take(3);
        foreach ($highCostCreatures as $creature) {
            $deck->addCard($creature, 1);
        }

        // Add instants (5 total)
        $instants = Card::where('card_type', 'INSTANT')->get();
        foreach ($instants->take(3) as $instant) {
            $deck->addCard($instant, 2);
        }

        // Add enchantments (2 total)
        $enchantments = Card::where('card_type', 'ENCHANTMENT')->get();
        foreach ($enchantments->take(2) as $enchantment) {
            $deck->addCard($enchantment, 1);
        }

        // Add artifacts (2 total)
        $artifacts = Card::where('card_type', 'ARTIFACT')->get();
        foreach ($artifacts->take(2) as $artifact) {
            $deck->addCard($artifact, 1);
        }
    }
}

