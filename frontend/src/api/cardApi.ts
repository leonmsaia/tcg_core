/**
 * Card API functions
 */
import { get } from './httpClient';
import type { CardDto, CardType, Rarity } from '../types';

interface CardListResponse {
  cards: CardDto[];
}

interface CardResponse {
  card: CardDto;
}

interface CardFilters {
  card_type?: CardType;
  max_cost?: number;
  rarity?: Rarity;
}

/**
 * Get all available cards
 */
export async function getCards(filters?: CardFilters): Promise<CardDto[]> {
  let endpoint = '/cards';
  
  if (filters) {
    const params = new URLSearchParams();
    if (filters.card_type) params.append('card_type', filters.card_type);
    if (filters.max_cost !== undefined) params.append('max_cost', String(filters.max_cost));
    if (filters.rarity) params.append('rarity', filters.rarity);
    
    const queryString = params.toString();
    if (queryString) {
      endpoint += `?${queryString}`;
    }
  }
  
  const response = await get<CardListResponse>(endpoint, false);
  return response.cards;
}

/**
 * Get a specific card
 */
export async function getCard(cardId: number): Promise<CardDto> {
  const response = await get<CardResponse>(`/cards/${cardId}`, false);
  return response.card;
}

