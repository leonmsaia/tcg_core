/**
 * Match API functions
 */
import { get, post } from './httpClient';
import type {
  MatchDto,
  MatchStateDto,
  GameActionPayload,
  ActionResponse,
  MatchConfiguration,
} from '../types';

interface MatchListResponse {
  matches: MatchDto[];
}

interface MatchCreateResponse {
  match: MatchDto;
  message: string;
}

/**
 * Get list of matches for current user
 */
export async function getMatches(): Promise<MatchDto[]> {
  const response = await get<MatchListResponse>('/matches');
  return response.matches;
}

/**
 * Get match state by ID
 */
export async function getMatch(matchId: number): Promise<MatchStateDto> {
  return get<MatchStateDto>(`/matches/${matchId}`);
}

/**
 * Create a new match
 */
export async function createMatch(
  opponentId?: number,
  configuration?: Partial<MatchConfiguration>
): Promise<MatchCreateResponse> {
  return post<MatchCreateResponse>('/matches', {
    opponent_id: opponentId,
    configuration,
  });
}

/**
 * Post an action to a match
 */
export async function postAction(
  matchId: number,
  action: GameActionPayload
): Promise<ActionResponse> {
  return post<ActionResponse>(`/matches/${matchId}/actions`, action);
}

/**
 * Play a card from hand
 */
export async function playCard(matchId: number, handIndex: number): Promise<ActionResponse> {
  return postAction(matchId, {
    action_type: 'PLAY_CARD',
    payload: { hand_index: handIndex },
  });
}

/**
 * Attack with creatures
 */
export async function attack(matchId: number, attackerIds: string[]): Promise<ActionResponse> {
  return postAction(matchId, {
    action_type: 'ATTACK',
    payload: { attacker_ids: attackerIds },
  });
}

/**
 * End the current turn
 */
export async function endTurn(matchId: number): Promise<ActionResponse> {
  return postAction(matchId, {
    action_type: 'END_TURN',
  });
}

/**
 * Surrender the match
 */
export async function surrender(matchId: number): Promise<ActionResponse> {
  return postAction(matchId, {
    action_type: 'SURRENDER',
  });
}

