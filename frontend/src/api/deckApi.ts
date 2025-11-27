/**
 * Deck API functions
 */
import { get, post, put, del } from './httpClient';
import type { DeckDto, DeckCardEntry } from '../types';

interface DeckListResponse {
  decks: DeckDto[];
}

interface DeckResponse {
  deck: DeckDto;
  message?: string;
}

/**
 * Get all decks for current user
 */
export async function getDecks(): Promise<DeckDto[]> {
  const response = await get<DeckListResponse>('/decks');
  return response.decks;
}

/**
 * Get a specific deck
 */
export async function getDeck(deckId: number): Promise<DeckDto> {
  const response = await get<DeckResponse>(`/decks/${deckId}`);
  return response.deck;
}

/**
 * Create a new deck
 */
export async function createDeck(
  name: string,
  cards?: DeckCardEntry[]
): Promise<DeckDto> {
  const response = await post<DeckResponse>('/decks', { name, cards });
  return response.deck;
}

/**
 * Update a deck
 */
export async function updateDeck(
  deckId: number,
  data: {
    name?: string;
    is_active?: boolean;
    cards?: DeckCardEntry[];
  }
): Promise<DeckDto> {
  const response = await put<DeckResponse>(`/decks/${deckId}`, data);
  return response.deck;
}

/**
 * Delete a deck
 */
export async function deleteDeck(deckId: number): Promise<void> {
  await del(`/decks/${deckId}`);
}

/**
 * Set a deck as active
 */
export async function setActiveDeck(deckId: number): Promise<DeckDto> {
  const response = await post<DeckResponse>(`/decks/${deckId}/activate`);
  return response.deck;
}

