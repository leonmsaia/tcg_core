import { useNavigate } from 'react-router-dom';
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getDecks, setActiveDeck } from '../api/deckApi';
import type { DeckDto } from '../types';
import './DeckList.css';

/**
 * Deck list and management page
 */
function DeckList() {
  const navigate = useNavigate();
  const queryClient = useQueryClient();

  const { data: decks, isLoading } = useQuery({
    queryKey: ['decks'],
    queryFn: getDecks,
  });

  const activateMutation = useMutation({
    mutationFn: (deckId: number) => setActiveDeck(deckId),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['decks'] });
    },
  });

  const getCardTypeCount = (deck: DeckDto, type: string) => {
    return deck.cards?.filter(c => c.card_type === type).length || 0;
  };

  return (
    <div className="deck-page page">
      <header className="page-header">
        <h1 className="page-title">My Decks</h1>
        <button className="btn" onClick={() => navigate('/')}>
          ← Back to Menu
        </button>
      </header>

      <main className="deck-content">
        {isLoading ? (
          <div className="deck-loading">Loading decks...</div>
        ) : decks && decks.length > 0 ? (
          <div className="deck-grid">
            {decks.map((deck: DeckDto) => (
              <div key={deck.id} className={`deck-card ${deck.is_active ? 'deck-active' : ''}`}>
                <div className="deck-header">
                  <h3 className="deck-name">{deck.name}</h3>
                  {deck.is_active && <span className="deck-badge">Active</span>}
                </div>
                
                <div className="deck-stats">
                  <div className="stat-row">
                    <span className="stat-label">Total Cards:</span>
                    <span className="stat-value">{deck.cards?.length || 0}</span>
                  </div>
                  <div className="stat-row">
                    <span className="stat-label stat-gold">Gold:</span>
                    <span className="stat-value">{getCardTypeCount(deck, 'GOLD')}</span>
                  </div>
                  <div className="stat-row">
                    <span className="stat-label stat-creature">Creatures:</span>
                    <span className="stat-value">{getCardTypeCount(deck, 'CREATURE')}</span>
                  </div>
                  <div className="stat-row">
                    <span className="stat-label stat-instant">Instants:</span>
                    <span className="stat-value">{getCardTypeCount(deck, 'INSTANT')}</span>
                  </div>
                </div>

                <div className="deck-actions">
                  {!deck.is_active && (
                    <button
                      className="btn btn-primary btn-small"
                      onClick={() => activateMutation.mutate(deck.id)}
                      disabled={activateMutation.isPending}
                    >
                      Set Active
                    </button>
                  )}
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="deck-empty">
            <p>No decks found. A starter deck should be created automatically.</p>
          </div>
        )}
      </main>
    </div>
  );
}

export default DeckList;

