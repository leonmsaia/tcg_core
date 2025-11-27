<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deck;
use App\Models\Card;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API controller for managing player decks.
 */
class DeckController extends Controller
{
    /**
     * List all decks for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $decks = $request->user()
            ->decks()
            ->with('cards')
            ->get();

        return response()->json([
            'decks' => $decks,
        ]);
    }

    /**
     * Create a new deck for the authenticated user.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'cards' => 'sometimes|array',
            'cards.*.card_id' => 'required_with:cards|exists:cards,id',
            'cards.*.quantity' => 'required_with:cards|integer|min:1|max:4',
        ]);

        $deck = $request->user()->decks()->create([
            'name' => $validated['name'],
            'is_active' => false,
        ]);

        // Add cards if provided
        if (!empty($validated['cards'])) {
            foreach ($validated['cards'] as $cardData) {
                $deck->addCard(
                    Card::find($cardData['card_id']),
                    $cardData['quantity']
                );
            }
        }

        $deck->load('cards');

        return response()->json([
            'deck' => $deck,
            'message' => 'Deck created successfully',
        ], 201);
    }

    /**
     * Get a specific deck.
     */
    public function show(Request $request, Deck $deck): JsonResponse
    {
        // Ensure user owns this deck
        if ($deck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $deck->load('cards');

        return response()->json([
            'deck' => $deck,
        ]);
    }

    /**
     * Update a deck.
     */
    public function update(Request $request, Deck $deck): JsonResponse
    {
        // Ensure user owns this deck
        if ($deck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'is_active' => 'sometimes|boolean',
            'cards' => 'sometimes|array',
            'cards.*.card_id' => 'required_with:cards|exists:cards,id',
            'cards.*.quantity' => 'required_with:cards|integer|min:1|max:4',
        ]);

        if (isset($validated['name'])) {
            $deck->name = $validated['name'];
        }

        // If setting this deck as active, deactivate others
        if (isset($validated['is_active']) && $validated['is_active']) {
            $request->user()->decks()->update(['is_active' => false]);
            $deck->is_active = true;
        } elseif (isset($validated['is_active'])) {
            $deck->is_active = $validated['is_active'];
        }

        $deck->save();

        // Update cards if provided
        if (isset($validated['cards'])) {
            $deck->deckCards()->delete();
            foreach ($validated['cards'] as $cardData) {
                $deck->addCard(
                    Card::find($cardData['card_id']),
                    $cardData['quantity']
                );
            }
        }

        $deck->load('cards');

        return response()->json([
            'deck' => $deck,
            'message' => 'Deck updated successfully',
        ]);
    }

    /**
     * Delete a deck.
     */
    public function destroy(Request $request, Deck $deck): JsonResponse
    {
        // Ensure user owns this deck
        if ($deck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $deck->delete();

        return response()->json([
            'message' => 'Deck deleted successfully',
        ]);
    }

    /**
     * Set a deck as active.
     */
    public function setActive(Request $request, Deck $deck): JsonResponse
    {
        // Ensure user owns this deck
        if ($deck->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Deactivate all other decks
        $request->user()->decks()->update(['is_active' => false]);
        
        // Activate this deck
        $deck->is_active = true;
        $deck->save();

        return response()->json([
            'deck' => $deck,
            'message' => 'Deck set as active',
        ]);
    }
}

