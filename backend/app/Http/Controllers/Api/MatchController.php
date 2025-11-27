<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameMatch;
use App\Models\MatchPlayer;
use App\Models\User;
use App\DTOs\GameActionDTO;
use App\Services\GameEngine;
use App\Enums\MatchStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

/**
 * API controller for managing matches.
 */
class MatchController extends Controller
{
    public function __construct(
        protected GameEngine $gameEngine
    ) {}

    /**
     * List matches for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $matches = GameMatch::whereHas('players', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['players.user', 'currentPlayer', 'winner'])
        ->orderByDesc('updated_at')
        ->get();

        return response()->json([
            'matches' => $matches,
        ]);
    }

    /**
     * Create a new match.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'opponent_id' => 'sometimes|exists:users,id',
            'configuration' => 'sometimes|array',
        ]);

        $user = $request->user();
        $opponentId = $validated['opponent_id'] ?? null;

        // If no opponent specified, create an AI placeholder match
        // For now, we'll require an opponent or use a demo user
        if (!$opponentId) {
            // Try to find a demo/AI user
            $opponent = User::where('email', 'demo@tcg.game')->first();
            if (!$opponent) {
                return response()->json([
                    'message' => 'No opponent specified and no AI player available',
                ], 400);
            }
            $opponentId = $opponent->id;
        }

        // Validate both players have active decks
        $opponent = User::find($opponentId);
        
        if (!$user->activeDeck()) {
            return response()->json([
                'message' => 'You need an active deck to start a match',
            ], 400);
        }

        if (!$opponent->activeDeck()) {
            return response()->json([
                'message' => 'Opponent needs an active deck to start a match',
            ], 400);
        }

        // Create match
        $match = GameMatch::create([
            'status' => MatchStatus::PENDING,
            'configuration' => array_merge(
                GameMatch::defaultConfiguration(),
                $validated['configuration'] ?? []
            ),
        ]);

        // Create player states
        MatchPlayer::create([
            'match_id' => $match->id,
            'user_id' => $user->id,
        ]);

        MatchPlayer::create([
            'match_id' => $match->id,
            'user_id' => $opponentId,
        ]);

        // Start the match
        try {
            $match->load('players');
            $this->gameEngine->startMatch($match);
        } catch (Exception $e) {
            $match->delete();
            return response()->json([
                'message' => 'Failed to start match: ' . $e->getMessage(),
            ], 400);
        }

        $match->load(['players.user', 'currentPlayer', 'actions']);

        return response()->json([
            'match' => $match,
            'message' => 'Match created and started',
        ], 201);
    }

    /**
     * Get match state.
     */
    public function show(Request $request, GameMatch $match): JsonResponse
    {
        $user = $request->user();

        // Verify user is a player in this match
        $isPlayer = $match->players()->where('user_id', $user->id)->exists();
        
        if (!$isPlayer) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $match->load(['players.user', 'currentPlayer', 'winner']);

        // Get player states, hiding opponent's hand
        $playerState = $match->getPlayerState($user);
        $opponentState = $match->getOpponent($user);

        // Sanitize opponent state (hide their hand and deck)
        $opponentData = null;
        if ($opponentState) {
            $opponentData = [
                'id' => $opponentState->id,
                'user_id' => $opponentState->user_id,
                'user' => $opponentState->user,
                'life_total' => $opponentState->life_total,
                'hand_count' => count($opponentState->hand_state ?? []),
                'deck_count' => count($opponentState->deck_state ?? []),
                'battlefield_state' => $opponentState->battlefield_state,
                'graveyard_state' => $opponentState->graveyard_state,
            ];
        }

        // Get recent actions
        $actions = $match->actions()
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return response()->json([
            'match' => [
                'id' => $match->id,
                'status' => $match->status,
                'current_player_id' => $match->current_player_id,
                'winner_player_id' => $match->winner_player_id,
                'turn_number' => $match->turn_number,
                'configuration' => $match->configuration,
            ],
            'player' => $playerState,
            'opponent' => $opponentData,
            'actions' => $actions,
            'is_my_turn' => $match->current_player_id === $user->id,
        ]);
    }

    /**
     * Apply an action to the match.
     */
    public function action(Request $request, GameMatch $match): JsonResponse
    {
        $user = $request->user();

        // Get player state
        $playerState = $match->getPlayerState($user);
        
        if (!$playerState) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'action_type' => 'required|string|in:PLAY_CARD,ATTACK,END_TURN,SURRENDER',
            'payload' => 'sometimes|array',
        ]);

        $action = GameActionDTO::fromArray($validated);

        try {
            $result = $this->gameEngine->applyAction($match, $playerState, $action);
            
            // Refresh match state
            $match->refresh();
            $playerState->refresh();

            return response()->json([
                'result' => $result,
                'match' => $this->getMatchResponse($match, $user),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Build match response for a user.
     */
    protected function getMatchResponse(GameMatch $match, User $user): array
    {
        $playerState = $match->getPlayerState($user);
        $opponentState = $match->getOpponent($user);

        $opponentData = null;
        if ($opponentState) {
            $opponentData = [
                'id' => $opponentState->id,
                'user_id' => $opponentState->user_id,
                'life_total' => $opponentState->life_total,
                'hand_count' => count($opponentState->hand_state ?? []),
                'deck_count' => count($opponentState->deck_state ?? []),
                'battlefield_state' => $opponentState->battlefield_state,
                'graveyard_state' => $opponentState->graveyard_state,
            ];
        }

        return [
            'id' => $match->id,
            'status' => $match->status,
            'current_player_id' => $match->current_player_id,
            'winner_player_id' => $match->winner_player_id,
            'turn_number' => $match->turn_number,
            'player' => $playerState,
            'opponent' => $opponentData,
            'is_my_turn' => $match->current_player_id === $user->id,
        ];
    }
}

