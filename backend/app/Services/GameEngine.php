<?php

namespace App\Services;

use App\Models\GameMatch;
use App\Models\MatchPlayer;
use App\Models\MatchAction;
use App\Models\Card;
use App\Models\Deck;
use App\Models\User;
use App\DTOs\GameActionDTO;
use App\Enums\CardType;
use App\Enums\MatchStatus;
use Exception;

/**
 * GameEngine service handling all game logic for the TCG.
 * 
 * Responsibilities:
 * - Initialize matches with deck shuffling and starting hands
 * - Apply game actions (play cards, attack, end turn)
 * - Enforce game rules (gold cost, one gold per turn, etc.)
 * - Determine win/lose conditions
 */
class GameEngine
{
    /**
     * Start a match: initialize decks, hands, and life totals.
     *
     * @param GameMatch $match The match to start
     * @throws Exception If match cannot be started
     */
    public function startMatch(GameMatch $match): void
    {
        if ($match->players->count() !== 2) {
            throw new Exception('Match requires exactly 2 players');
        }

        $match->status = MatchStatus::ONGOING;
        $match->turn_number = 1;
        
        // Randomly select first player
        $players = $match->players->shuffle();
        $match->current_player_id = $players->first()->user_id;
        $match->save();

        $isFirstPlayer = true;
        foreach ($players as $matchPlayer) {
            $this->initializePlayerState($match, $matchPlayer, $isFirstPlayer);
            $isFirstPlayer = false;
        }

        // Log game start action
        $this->logAction($match, null, 'GAME_START', [
            'first_player_id' => $match->current_player_id,
        ]);
    }

    /**
     * Initialize a player's state for the match.
     */
    protected function initializePlayerState(GameMatch $match, MatchPlayer $player, bool $isFirstPlayer): void
    {
        $user = $player->user;
        $deck = $user->activeDeck();

        if (!$deck) {
            throw new Exception("Player {$user->name} has no active deck");
        }

        // Build deck state: get all card IDs and shuffle
        $cardIds = $deck->getCardIdsArray();
        shuffle($cardIds);

        // Convert card IDs to card data for the deck
        $deckState = [];
        foreach ($cardIds as $cardId) {
            $card = Card::find($cardId);
            if ($card) {
                $deckState[] = $this->cardToArray($card);
            }
        }

        $player->life_total = $match->getConfig('starting_life', 20);
        $player->deck_state = $deckState;
        $player->hand_state = [];
        $player->battlefield_state = [];
        $player->graveyard_state = [];
        $player->gold_played_this_turn = false;

        // Draw starting hand
        $startingHandSize = $match->getConfig('starting_hand_size', 5);
        for ($i = 0; $i < $startingHandSize; $i++) {
            $player->drawCard();
        }

        // First player may or may not draw on turn 1
        // If this is the first player and config says no draw, we're done
        // Otherwise, if second player, they haven't drawn yet (will draw on their turn)

        $player->save();
    }

    /**
     * Apply an action to the match.
     *
     * @param GameMatch $match The match
     * @param MatchPlayer $player The player performing the action
     * @param GameActionDTO $action The action to apply
     * @return array Result of the action
     * @throws Exception If action is invalid
     */
    public function applyAction(GameMatch $match, MatchPlayer $player, GameActionDTO $action): array
    {
        // Validate it's the player's turn
        if ($match->current_player_id !== $player->user_id) {
            throw new Exception('It is not your turn');
        }

        // Validate match is ongoing
        if (!$match->isOngoing()) {
            throw new Exception('Match is not ongoing');
        }

        return match($action->actionType) {
            'PLAY_CARD' => $this->handlePlayCard($match, $player, $action),
            'ATTACK' => $this->handleAttack($match, $player, $action),
            'END_TURN' => $this->handleEndTurn($match, $player),
            'SURRENDER' => $this->handleSurrender($match, $player),
            default => throw new Exception("Unknown action type: {$action->actionType}"),
        };
    }

    /**
     * Handle playing a card from hand.
     */
    protected function handlePlayCard(GameMatch $match, MatchPlayer $player, GameActionDTO $action): array
    {
        $handIndex = $action->getHandIndex();
        
        if ($handIndex === null) {
            throw new Exception('Hand index is required');
        }

        $hand = $player->hand_state ?? [];
        
        if (!isset($hand[$handIndex])) {
            throw new Exception('Invalid hand index');
        }

        $card = $hand[$handIndex];
        $cardType = CardType::tryFrom($card['card_type'] ?? '');

        // Handle Gold cards
        if ($cardType === CardType::GOLD) {
            return $this->playGoldCard($match, $player, $handIndex, $card);
        }

        // Check Gold cost for non-Gold cards
        $cost = $card['cost'] ?? 0;
        $availableGold = $player->getAvailableGold();

        if ($cost > $availableGold) {
            throw new Exception("Not enough Gold. Need {$cost}, have {$availableGold}");
        }

        // Remove card from hand
        $player->removeFromHand($handIndex);

        // Handle based on card type
        if ($cardType?->isPermanent()) {
            // Add to battlefield (creatures, enchantments, artifacts)
            $player->addToBattlefield($card);
        } else {
            // Instant: resolve effect and go to graveyard
            $this->resolveInstantEffect($match, $player, $card);
            $player->addToGraveyard($card);
        }

        $player->save();

        // Log the action
        $this->logAction($match, $player->user_id, 'PLAY_CARD', [
            'card' => $card,
            'cost' => $cost,
        ]);

        // Check win conditions
        $this->checkWinConditions($match);

        return [
            'success' => true,
            'message' => "Played {$card['name']}",
            'card' => $card,
        ];
    }

    /**
     * Play a Gold card (resource).
     */
    protected function playGoldCard(GameMatch $match, MatchPlayer $player, int $handIndex, array $card): array
    {
        // Check if already played Gold this turn
        if ($player->gold_played_this_turn) {
            throw new Exception('You can only play one Gold card per turn');
        }

        // Remove from hand
        $player->removeFromHand($handIndex);

        // Add to battlefield
        $player->addToBattlefield($card);

        // Mark Gold as played this turn
        $player->gold_played_this_turn = true;
        $player->save();

        // Log the action
        $this->logAction($match, $player->user_id, 'PLAY_CARD', [
            'card' => $card,
            'is_gold' => true,
        ]);

        return [
            'success' => true,
            'message' => 'Played Gold card',
            'card' => $card,
        ];
    }

    /**
     * Resolve an instant spell effect.
     */
    protected function resolveInstantEffect(GameMatch $match, MatchPlayer $player, array $card): void
    {
        $effect = $card['metadata']['effect'] ?? null;
        
        if (!$effect) {
            return; // No effect defined
        }

        $opponent = $match->getOpponent($player->user);

        // Simple effect handling
        switch ($effect['type'] ?? '') {
            case 'DAMAGE_PLAYER':
                $damage = $effect['amount'] ?? 0;
                $opponent?->takeDamage($damage);
                $opponent?->save();
                break;
            
            case 'HEAL_PLAYER':
                $heal = $effect['amount'] ?? 0;
                $player->life_total = min(20, $player->life_total + $heal);
                break;
            
            case 'DRAW_CARDS':
                $count = $effect['amount'] ?? 1;
                for ($i = 0; $i < $count; $i++) {
                    $player->drawCard();
                }
                break;
        }
    }

    /**
     * Handle attacking with creatures.
     */
    protected function handleAttack(GameMatch $match, MatchPlayer $player, GameActionDTO $action): array
    {
        $attackerIds = $action->getAttackerIds();
        
        if (empty($attackerIds)) {
            throw new Exception('No attackers specified');
        }

        $battlefield = $player->battlefield_state ?? [];
        $totalDamage = 0;
        $attackingCreatures = [];

        foreach ($attackerIds as $attackerId) {
            // Find the creature on battlefield
            $creature = null;
            foreach ($battlefield as $card) {
                if (($card['instance_id'] ?? '') === $attackerId) {
                    $creature = $card;
                    break;
                }
            }

            if (!$creature) {
                throw new Exception("Creature {$attackerId} not found on battlefield");
            }

            if (($creature['card_type'] ?? '') !== 'CREATURE') {
                throw new Exception('Only creatures can attack');
            }

            $totalDamage += $creature['attack'] ?? 0;
            $attackingCreatures[] = $creature;
        }

        // Deal damage to opponent
        $opponent = $match->getOpponent($player->user);
        
        if (!$opponent) {
            throw new Exception('Opponent not found');
        }

        $opponent->takeDamage($totalDamage);
        $opponent->save();

        // Log the action
        $this->logAction($match, $player->user_id, 'ATTACK', [
            'attackers' => $attackingCreatures,
            'total_damage' => $totalDamage,
            'target' => 'opponent',
        ]);

        // Check win conditions
        $this->checkWinConditions($match);

        return [
            'success' => true,
            'message' => "Dealt {$totalDamage} damage to opponent",
            'damage' => $totalDamage,
            'attackers' => $attackingCreatures,
        ];
    }

    /**
     * Handle ending the turn.
     */
    protected function handleEndTurn(GameMatch $match, MatchPlayer $player): array
    {
        // Reset per-turn flags for current player
        $player->resetTurnFlags();
        $player->save();

        // Switch to other player
        $opponent = $match->getOpponent($player->user);
        
        if (!$opponent) {
            throw new Exception('Opponent not found');
        }

        $match->current_player_id = $opponent->user_id;
        $match->turn_number++;
        $match->save();

        // Opponent draws a card at start of their turn
        $opponent->drawCard();
        $opponent->save();

        // Log the actions
        $this->logAction($match, $player->user_id, 'END_TURN', []);
        $this->logAction($match, $opponent->user_id, 'DRAW_CARD', [
            'cards_drawn' => 1,
        ]);

        return [
            'success' => true,
            'message' => 'Turn ended',
            'next_player_id' => $opponent->user_id,
            'turn_number' => $match->turn_number,
        ];
    }

    /**
     * Handle player surrender.
     */
    protected function handleSurrender(GameMatch $match, MatchPlayer $player): array
    {
        $opponent = $match->getOpponent($player->user);

        $match->status = MatchStatus::FINISHED;
        $match->winner_player_id = $opponent?->user_id;
        $match->save();

        $this->logAction($match, $player->user_id, 'SURRENDER', []);
        $this->logAction($match, null, 'GAME_END', [
            'winner_id' => $opponent?->user_id,
            'reason' => 'surrender',
        ]);

        return [
            'success' => true,
            'message' => 'You surrendered',
            'winner_id' => $opponent?->user_id,
        ];
    }

    /**
     * Check win conditions and end match if needed.
     */
    protected function checkWinConditions(GameMatch $match): void
    {
        foreach ($match->players as $player) {
            if (!$player->isAlive()) {
                $opponent = $match->getOpponent($player->user);
                
                $match->status = MatchStatus::FINISHED;
                $match->winner_player_id = $opponent?->user_id;
                $match->save();

                $this->logAction($match, null, 'GAME_END', [
                    'winner_id' => $opponent?->user_id,
                    'reason' => 'life_depleted',
                    'loser_life' => $player->life_total,
                ]);

                break;
            }
        }
    }

    /**
     * Log a game action.
     */
    protected function logAction(GameMatch $match, ?int $playerId, string $actionType, array $payload): void
    {
        MatchAction::create([
            'match_id' => $match->id,
            'player_id' => $playerId,
            'action_type' => $actionType,
            'payload' => $payload,
            'turn_number' => $match->turn_number,
        ]);
    }

    /**
     * Convert a Card model to array for storage in game state.
     */
    protected function cardToArray(Card $card): array
    {
        return [
            'id' => $card->id,
            'name' => $card->name,
            'slug' => $card->slug,
            'description' => $card->description,
            'card_type' => $card->card_type->value,
            'cost' => $card->cost,
            'attack' => $card->attack,
            'defense' => $card->defense,
            'rarity' => $card->rarity,
            'metadata' => $card->metadata,
        ];
    }
}

