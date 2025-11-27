import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getMatches, createMatch } from '../api/matchApi';
import { logout } from '../api/authApi';
import type { UserDto, MatchDto } from '../types';
import './MainMenu.css';

interface MainMenuProps {
  user: UserDto | null;
  onLogout: () => void;
}

/**
 * Main menu / landing page
 */
function MainMenu({ user, onLogout }: MainMenuProps) {
  const navigate = useNavigate();
  const queryClient = useQueryClient();
  const [creatingMatch, setCreatingMatch] = useState(false);

  // Fetch user's matches
  const { data: matches, isLoading: matchesLoading } = useQuery({
    queryKey: ['matches'],
    queryFn: getMatches,
  });

  // Create match mutation
  const createMatchMutation = useMutation({
    mutationFn: () => createMatch(),
    onSuccess: (data) => {
      queryClient.invalidateQueries({ queryKey: ['matches'] });
      navigate(`/matches/${data.match.id}`);
    },
    onSettled: () => {
      setCreatingMatch(false);
    },
  });

  const handleNewGame = () => {
    setCreatingMatch(true);
    createMatchMutation.mutate();
  };

  const handleLogout = async () => {
    try {
      await logout();
    } finally {
      onLogout();
    }
  };

  const getStatusLabel = (status: string) => {
    switch (status) {
      case 'ONGOING': return 'In Progress';
      case 'FINISHED': return 'Completed';
      case 'PENDING': return 'Waiting';
      default: return status;
    }
  };

  const getStatusClass = (status: string) => {
    switch (status) {
      case 'ONGOING': return 'status-ongoing';
      case 'FINISHED': return 'status-finished';
      case 'PENDING': return 'status-pending';
      default: return '';
    }
  };

  return (
    <div className="main-menu">
      <div className="menu-bg"></div>
      
      <header className="menu-header">
        <h1 className="menu-title">TCG Game</h1>
        <div className="menu-user">
          <span className="user-name">{user?.name}</span>
          <button className="btn btn-small" onClick={handleLogout}>
            Logout
          </button>
        </div>
      </header>

      <main className="menu-content">
        <section className="menu-actions">
          <button
            className="btn btn-primary btn-large"
            onClick={handleNewGame}
            disabled={creatingMatch}
          >
            {creatingMatch ? 'Creating...' : '⚔️ New Game'}
          </button>
          
          <button
            className="btn btn-large"
            onClick={() => navigate('/decks')}
          >
            📚 My Decks
          </button>
        </section>

        <section className="menu-matches">
          <h2 className="section-title">Recent Matches</h2>
          
          {matchesLoading ? (
            <div className="matches-loading">Loading matches...</div>
          ) : matches && matches.length > 0 ? (
            <div className="matches-list">
              {matches.slice(0, 5).map((match: MatchDto) => (
                <button
                  key={match.id}
                  className="match-item"
                  onClick={() => navigate(`/matches/${match.id}`)}
                >
                  <div className="match-info">
                    <span className="match-id">Match #{match.id}</span>
                    <span className="match-turn">Turn {match.turn_number}</span>
                  </div>
                  <span className={`match-status ${getStatusClass(match.status)}`}>
                    {getStatusLabel(match.status)}
                  </span>
                </button>
              ))}
            </div>
          ) : (
            <div className="matches-empty">
              <p>No matches yet. Start a new game!</p>
            </div>
          )}
        </section>

        {createMatchMutation.isError && (
          <div className="menu-error">
            Failed to create match. Make sure you have an active deck.
          </div>
        )}
      </main>

      <footer className="menu-footer">
        <p>Simple TCG Game • Inspired by Mitos y Leyendas</p>
      </footer>
    </div>
  );
}

export default MainMenu;

