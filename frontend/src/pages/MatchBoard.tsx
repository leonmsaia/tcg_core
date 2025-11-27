import { useState, useEffect } from 'react';
import { useParams, useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getMatch, playCard, attack, endTurn, surrender } from '../api/matchApi';
import type { UserDto, CardDto, CardInstance, MatchStateDto } from '../types';
import GameCard from '../components/GameCard';
import './MatchBoard.css';

interface MatchBoardProps {
  user: UserDto | null;
}

/**
 * Main match board component displaying the game state
 */
function MatchBoard({ user }: MatchBoardProps) {
  const { matchId } = useParams<{ matchId: string }>();
  const navigate = useNavigate();
  const queryClient = useQueryClient();
  const [selectedAttackers, setSelectedAttackers] = useState<string[]>([]);
  const [actionMessage, setActionMessage] = useState<string | null>(null);

  // Fetch match state
  const { data: matchState, isLoading, error } = useQuery({
    queryKey: ['match', matchId],
    queryFn: () => getMatch(Number(matchId)),
    refetchInterval: 3000, // Poll every 3 seconds
  });

  // Clear action message after delay
  useEffect(() => {
    if (actionMessage) {
      const timer = setTimeout(() => setActionMessage(null), 3000);
      return () => clearTimeout(timer);
    }
  }, [actionMessage]);

  // Play card mutation
  const playCardMutation = useMutation({
    mutationFn: (handIndex: number) => playCard(Number(matchId), handIndex),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['match', matchId] });
      setActionMessage(data.result.message);
    },
    onError: (err: Error) => {
      setActionMessage(`Error: ${err.message}`);
    },
  });

  // Attack mutation
  const attackMutation = useMutation({
    mutationFn: (attackerIds: string[]) => attack(Number(matchId), attackerIds),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['match', matchId] });
      setActionMessage(data.result.message);
      setSelectedAttackers([]);
    },
    onError: (err: Error) => {
      setActionMessage(`Error: ${err.message}`);
    },
  });

  // End turn mutation
  const endTurnMutation = useMutation({
    mutationFn: () => endTurn(Number(matchId)),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['match', matchId] });
      setActionMessage(data.result.message);
      setSelectedAttackers([]);
    },
    onError: (err: Error) => {
      setActionMessage(`Error: ${err.message}`);
    },
  });

  // Surrender mutation
  const surrenderMutation = useMutation({
    mutationFn: () => surrender(Number(matchId)),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['match', matchId] });
      setActionMessage('You surrendered');
    },
  });

  const handleCardClick = (index: number) => {
    if (!matchState?.is_my_turn) return;
    playCardMutation.mutate(index);
  };

  const handleCreatureClick = (instanceId: string) => {
    if (!matchState?.is_my_turn) return;
    
    setSelectedAttackers(prev => 
      prev.includes(instanceId)
        ? prev.filter(id => id !== instanceId)
        : [...prev, instanceId]
    );
  };

  const handleAttack = () => {
    if (selectedAttackers.length > 0) {
      attackMutation.mutate(selectedAttackers);
    }
  };

  const handleEndTurn = () => {
    endTurnMutation.mutate();
  };

  const handleSurrender = () => {
    if (confirm('Are you sure you want to surrender?')) {
      surrenderMutation.mutate();
    }
  };

  if (isLoading) {
    return (
      <div className="match-loading">
        <div className="loading-spinner"></div>
        <p>Loading match...</p>
      </div>
    );
  }

  if (error || !matchState) {
    return (
      <div className="match-error">
        <h2>Error loading match</h2>
        <p>{error?.message || 'Match not found'}</p>
        <button className="btn" onClick={() => navigate('/')}>
          Back to Menu
        </button>
      </div>
    );
  }

  const { match, player, opponent, is_my_turn } = matchState;
  const isFinished = match.status === 'FINISHED';
  const isWinner = match.winner_player_id === user?.id;

  // Separate battlefield cards by type
  const playerGold = player.battlefield_state?.filter(c => c.card_type === 'GOLD') || [];
  const playerCreatures = player.battlefield_state?.filter(c => c.card_type === 'CREATURE') || [];
  const playerOther = player.battlefield_state?.filter(c => 
    c.card_type !== 'GOLD' && c.card_type !== 'CREATURE'
  ) || [];

  const opponentGold = opponent?.battlefield_state?.filter(c => c.card_type === 'GOLD') || [];
  const opponentCreatures = opponent?.battlefield_state?.filter(c => c.card_type === 'CREATURE') || [];
  const opponentOther = opponent?.battlefield_state?.filter(c => 
    c.card_type !== 'GOLD' && c.card_type !== 'CREATURE'
  ) || [];

  return (
    <div className="match-board">
      {/* Game Over Overlay */}
      {isFinished && (
        <div className="game-over-overlay">
          <div className="game-over-content">
            <h1 className={isWinner ? 'victory' : 'defeat'}>
              {isWinner ? '🏆 Victory!' : '💀 Defeat'}
            </h1>
            <p>{isWinner ? 'Congratulations, champion!' : 'Better luck next time!'}</p>
            <button className="btn btn-primary" onClick={() => navigate('/')}>
              Return to Menu
            </button>
          </div>
        </div>
      )}

      {/* Top Bar */}
      <header className="match-header">
        <button className="btn btn-small" onClick={() => navigate('/')}>
          ← Menu
        </button>
        <div className="match-info">
          <span className="turn-indicator">Turn {match.turn_number}</span>
          <span className={`turn-status ${is_my_turn ? 'your-turn' : 'opponent-turn'}`}>
            {is_my_turn ? "Your Turn" : "Opponent's Turn"}
          </span>
        </div>
        <button 
          className="btn btn-danger btn-small" 
          onClick={handleSurrender}
          disabled={isFinished}
        >
          Surrender
        </button>
      </header>

      {/* Action Message */}
      {actionMessage && (
        <div className="action-message">
          {actionMessage}
        </div>
      )}

      {/* Opponent Area */}
      <section className="opponent-area">
        <div className="player-info opponent">
          <div className="player-avatar">👤</div>
          <div className="player-details">
            <span className="player-name">{opponent?.user?.name || 'Opponent'}</span>
            <div className="player-stats">
              <span className="life-total">❤️ {opponent?.life_total}</span>
              <span className="card-count">🎴 {opponent?.hand_count}</span>
              <span className="deck-count">📚 {opponent?.deck_count}</span>
            </div>
          </div>
        </div>

        <div className="battlefield opponent-battlefield">
          {/* Opponent Gold */}
          <div className="card-row gold-row">
            <span className="row-label">Gold</span>
            <div className="cards">
              {opponentGold.map((card: CardInstance) => (
                <GameCard key={card.instance_id} card={card} size="small" />
              ))}
            </div>
          </div>

          {/* Opponent Creatures */}
          <div className="card-row creature-row">
            <span className="row-label">Creatures</span>
            <div className="cards">
              {opponentCreatures.map((card: CardInstance) => (
                <GameCard key={card.instance_id} card={card} size="medium" />
              ))}
            </div>
          </div>

          {/* Opponent Other */}
          {opponentOther.length > 0 && (
            <div className="card-row other-row">
              <span className="row-label">Permanents</span>
              <div className="cards">
                {opponentOther.map((card: CardInstance) => (
                  <GameCard key={card.instance_id} card={card} size="small" />
                ))}
              </div>
            </div>
          )}
        </div>
      </section>

      {/* Center Divider */}
      <div className="board-divider">
        <div className="divider-line"></div>
      </div>

      {/* Player Area */}
      <section className="player-area">
        <div className="battlefield player-battlefield">
          {/* Player Other */}
          {playerOther.length > 0 && (
            <div className="card-row other-row">
              <span className="row-label">Permanents</span>
              <div className="cards">
                {playerOther.map((card: CardInstance) => (
                  <GameCard key={card.instance_id} card={card} size="small" />
                ))}
              </div>
            </div>
          )}

          {/* Player Creatures */}
          <div className="card-row creature-row">
            <span className="row-label">Creatures</span>
            <div className="cards">
              {playerCreatures.map((card: CardInstance) => (
                <GameCard
                  key={card.instance_id}
                  card={card}
                  size="medium"
                  selectable={is_my_turn && !isFinished}
                  selected={selectedAttackers.includes(card.instance_id)}
                  onClick={() => handleCreatureClick(card.instance_id)}
                />
              ))}
            </div>
          </div>

          {/* Player Gold */}
          <div className="card-row gold-row">
            <span className="row-label">Gold ({playerGold.length})</span>
            <div className="cards">
              {playerGold.map((card: CardInstance) => (
                <GameCard key={card.instance_id} card={card} size="small" />
              ))}
            </div>
          </div>
        </div>

        <div className="player-info self">
          <div className="player-avatar">👤</div>
          <div className="player-details">
            <span className="player-name">{user?.name || 'You'}</span>
            <div className="player-stats">
              <span className="life-total">❤️ {player.life_total}</span>
              <span className="deck-count">📚 {player.deck_state?.length || 0}</span>
              {player.gold_played_this_turn && (
                <span className="gold-played">💰 Used</span>
              )}
            </div>
          </div>
        </div>
      </section>

      {/* Hand */}
      <section className="hand-area">
        <div className="hand-label">Your Hand ({player.hand_state?.length || 0})</div>
        <div className="hand">
          {player.hand_state?.map((card: CardDto, index: number) => (
            <GameCard
              key={`hand-${index}`}
              card={card}
              size="large"
              playable={is_my_turn && !isFinished}
              onClick={() => handleCardClick(index)}
            />
          ))}
        </div>
      </section>

      {/* Action Bar */}
      <footer className="action-bar">
        <div className="action-buttons">
          <button
            className="btn btn-primary"
            onClick={handleAttack}
            disabled={!is_my_turn || selectedAttackers.length === 0 || isFinished}
          >
            ⚔️ Attack ({selectedAttackers.length})
          </button>
          <button
            className="btn"
            onClick={handleEndTurn}
            disabled={!is_my_turn || isFinished}
          >
            End Turn →
          </button>
        </div>
      </footer>
    </div>
  );
}

export default MatchBoard;

