<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Card;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API controller for browsing cards.
 */
class CardController extends Controller
{
    /**
     * List all available cards.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Card::query();

        // Filter by card type
        if ($request->has('card_type')) {
            $query->where('card_type', $request->input('card_type'));
        }

        // Filter by cost
        if ($request->has('max_cost')) {
            $query->where('cost', '<=', $request->input('max_cost'));
        }

        // Filter by rarity
        if ($request->has('rarity')) {
            $query->where('rarity', $request->input('rarity'));
        }

        $cards = $query->orderBy('card_type')->orderBy('cost')->get();

        return response()->json([
            'cards' => $cards,
        ]);
    }

    /**
     * Get a specific card.
     */
    public function show(Card $card): JsonResponse
    {
        return response()->json([
            'card' => $card,
        ]);
    }
}

