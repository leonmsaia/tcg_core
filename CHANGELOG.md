# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - 2024-01-01

### Added

#### Backend
- Laravel 11 API with PHP 8.3
- Laravel Sanctum authentication
- Eloquent models: User, Card, Deck, DeckCard, GameMatch, MatchPlayer, MatchAction
- GameEngine service with game logic
- Card types: CREATURE, INSTANT, ENCHANTMENT, ARTIFACT, GOLD
- Match statuses: PENDING, ONGOING, FINISHED
- RESTful API endpoints for cards, decks, matches
- Game actions: PLAY_CARD, ATTACK, END_TURN, SURRENDER
- Database seeders with demo cards and users
- JSON state storage for match player data

#### Frontend
- React 18 with TypeScript
- Vite build system
- React Query for server state
- React Router for navigation
- Pages: Login, MainMenu, DeckList, MatchBoard
- GameCard component with type-based styling
- Responsive design with dark theme
- Real-time match state polling

#### Infrastructure
- Docker Compose setup
- PHP-FPM container with extensions
- Nginx reverse proxy
- MySQL 8 database
- Node.js frontend development server
- Makefile for common commands

#### Documentation
- README with quick start guide
- Game Rules documentation
- API documentation
- Architecture documentation
- Installation guide
- Development guide
- Contributing guidelines

#### Data
- 20 base set cards
- Starter deck configuration
- Demo users (demo@tcg.game)
- Game configuration JSON

### Game Features
- 2-player matches
- 20 starting life
- Gold resource system
- 1 Gold card per turn limit
- Combat with direct player damage
- Turn-based gameplay
- Win conditions: life depletion, surrender

---

## [Unreleased]

### Planned
- Creature blocking in combat
- More card effects
- Deck builder UI
- Match history/replay
- Player profiles
- Card collection system
- AI opponent improvements
- Real-time WebSocket updates
- Mobile optimization

---

## Version History

| Version | Date | Description |
|---------|------|-------------|
| 1.0.0 | 2024-01-01 | Initial release |

---

[1.0.0]: https://github.com/OWNER/tcg-game/releases/tag/v1.0.0
[Unreleased]: https://github.com/OWNER/tcg-game/compare/v1.0.0...HEAD

