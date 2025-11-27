import type { CardDto, CardInstance } from '../types';
import './GameCard.css';

interface GameCardProps {
  card: CardDto | CardInstance;
  size?: 'small' | 'medium' | 'large';
  playable?: boolean;
  selectable?: boolean;
  selected?: boolean;
  onClick?: () => void;
}

/**
 * Game card component for displaying cards on the board and in hand
 */
function GameCard({
  card,
  size = 'medium',
  playable = false,
  selectable = false,
  selected = false,
  onClick,
}: GameCardProps) {
  const cardTypeClass = card.card_type.toLowerCase();
  const isInteractive = playable || selectable;

  const getCardTypeIcon = () => {
    switch (card.card_type) {
      case 'CREATURE': return '⚔️';
      case 'INSTANT': return '⚡';
      case 'ENCHANTMENT': return '✨';
      case 'ARTIFACT': return '🔮';
      case 'GOLD': return '💰';
      default: return '🎴';
    }
  };

  const getRarityClass = () => {
    switch (card.rarity) {
      case 'LEGENDARY': return 'rarity-legendary';
      case 'RARE': return 'rarity-rare';
      case 'UNCOMMON': return 'rarity-uncommon';
      default: return 'rarity-common';
    }
  };

  return (
    <div
      className={`
        game-card 
        card-${size} 
        card-${cardTypeClass}
        ${getRarityClass()}
        ${isInteractive ? 'card-interactive' : ''}
        ${playable ? 'card-playable' : ''}
        ${selected ? 'card-selected' : ''}
      `}
      onClick={isInteractive ? onClick : undefined}
      title={`${card.name}${card.description ? `: ${card.description}` : ''}`}
    >
      {/* Card Frame */}
      <div className="card-frame">
        {/* Card Header */}
        <div className="card-header">
          <span className="card-name">{card.name}</span>
          {card.cost > 0 && (
            <span className="card-cost">{card.cost}</span>
          )}
        </div>

        {/* Card Type Icon */}
        <div className="card-type-icon">
          {getCardTypeIcon()}
        </div>

        {/* Card Body - Only show for larger sizes */}
        {size !== 'small' && card.description && (
          <div className="card-body">
            <p className="card-description">{card.description}</p>
          </div>
        )}

        {/* Card Footer - Stats for creatures */}
        {card.card_type === 'CREATURE' && (
          <div className="card-footer">
            <span className="card-stats">
              <span className="attack">{card.attack}</span>
              <span className="separator">/</span>
              <span className="defense">{card.defense}</span>
            </span>
          </div>
        )}

        {/* Card Type Label */}
        <div className="card-type-label">
          {card.card_type}
        </div>
      </div>

      {/* Selection Indicator */}
      {selected && (
        <div className="selection-indicator">✓</div>
      )}
    </div>
  );
}

export default GameCard;

