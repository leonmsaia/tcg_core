/**
 * Card types in the TCG game
 */
export type CardType = 'CREATURE' | 'INSTANT' | 'ENCHANTMENT' | 'ARTIFACT' | 'GOLD';

/**
 * Card rarity levels
 */
export type Rarity = 'COMMON' | 'UNCOMMON' | 'RARE' | 'LEGENDARY';

/**
 * Match status
 */
export type MatchStatus = 'PENDING' | 'ONGOING' | 'FINISHED';

/**
 * Game action types
 */
export type ActionType = 'PLAY_CARD' | 'ATTACK' | 'END_TURN' | 'SURRENDER';

/**
 * User data transfer object
 */
export interface UserDto {
  id: number;
  name: string;
  email: string;
}

/**
 * Card data transfer object
 */
export interface CardDto {
  id: number;
  name: string;
  slug: string;
  description: string | null;
  card_type: CardType;
  cost: number;
  attack: number | null;
  defense: number | null;
  rarity: Rarity | null;
  metadata: CardMetadata | null;
}

/**
 * Card metadata for effects
 */
export interface CardMetadata {
  effect?: {
    type: string;
    amount?: number;
    target?: string;
    trigger?: string;
  };
}

/**
 * Card instance on battlefield (includes instance_id)
 */
export interface CardInstance extends CardDto {
  instance_id: string;
}

/**
 * Deck data transfer object
 */
export interface DeckDto {
  id: number;
  user_id: number;
  name: string;
  is_active: boolean;
  cards: CardDto[];
  total_cards?: number;
}

/**
 * Deck card entry (for creating/updating decks)
 */
export interface DeckCardEntry {
  card_id: number;
  quantity: number;
}

/**
 * Match data transfer object
 */
export interface MatchDto {
  id: number;
  status: MatchStatus;
  current_player_id: number | null;
  winner_player_id: number | null;
  turn_number: number;
  configuration: MatchConfiguration;
}

/**
 * Match configuration
 */
export interface MatchConfiguration {
  starting_life: number;
  starting_hand_size: number;
  max_hand_size: number;
  first_player_draws: boolean;
}

/**
 * Match player state (full view for self)
 */
export interface MatchPlayerDto {
  id: number;
  match_id: number;
  user_id: number;
  user?: UserDto;
  life_total: number;
  deck_state: CardDto[];
  hand_state: CardDto[];
  battlefield_state: CardInstance[];
  graveyard_state: CardDto[];
  gold_played_this_turn: boolean;
}

/**
 * Opponent state (limited view, hides hand and deck)
 */
export interface OpponentDto {
  id: number;
  user_id: number;
  user?: UserDto;
  life_total: number;
  hand_count: number;
  deck_count: number;
  battlefield_state: CardInstance[];
  graveyard_state: CardDto[];
}

/**
 * Match action log entry
 */
export interface MatchActionDto {
  id: number;
  match_id: number;
  player_id: number | null;
  action_type: string;
  payload: Record<string, unknown>;
  turn_number: number;
  created_at: string;
}

/**
 * Full match state response
 */
export interface MatchStateDto {
  match: MatchDto;
  player: MatchPlayerDto;
  opponent: OpponentDto | null;
  actions: MatchActionDto[];
  is_my_turn: boolean;
}

/**
 * Game action payload
 */
export interface GameActionPayload {
  action_type: ActionType;
  payload?: {
    hand_index?: number;
    attacker_ids?: string[];
    target_id?: string;
  };
}

/**
 * API response wrapper
 */
export interface ApiResponse<T> {
  data: T;
  message?: string;
}

/**
 * Auth response
 */
export interface AuthResponse {
  user: UserDto;
  token: string;
}

/**
 * Action result from the API
 */
export interface ActionResult {
  success: boolean;
  message: string;
  card?: CardDto;
  damage?: number;
  attackers?: CardInstance[];
  next_player_id?: number;
  turn_number?: number;
  winner_id?: number;
}

/**
 * Action response from API
 */
export interface ActionResponse {
  result: ActionResult;
  match: MatchDto & {
    player: MatchPlayerDto;
    opponent: OpponentDto | null;
    is_my_turn: boolean;
  };
}

