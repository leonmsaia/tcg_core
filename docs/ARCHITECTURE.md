# 🏗️ Architecture Documentation

Technical architecture overview of TCG Game.

---

## Table of Contents

1. [System Overview](#system-overview)
2. [Backend Architecture](#backend-architecture)
3. [Frontend Architecture](#frontend-architecture)
4. [Database Design](#database-design)
5. [Game Engine](#game-engine)
6. [API Design](#api-design)
7. [Security](#security)
8. [Deployment](#deployment)

---

## System Overview

### High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        BROWSER                               │
│  ┌───────────────────────────────────────────────────────┐  │
│  │                 React Frontend                         │  │
│  │  - React 18 + TypeScript                              │  │
│  │  - React Query (Server State)                         │  │
│  │  - React Router (Navigation)                          │  │
│  └────────────────────────┬──────────────────────────────┘  │
└───────────────────────────┼─────────────────────────────────┘
                            │ HTTP/JSON
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                      DOCKER HOST                             │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────────────┐  │
│  │   Nginx     │──│  PHP-FPM    │──│      MySQL 8        │  │
│  │   :8080     │  │  Laravel    │  │      :3306          │  │
│  │             │  │             │  │                     │  │
│  │  - Proxy    │  │  - API      │  │  - Users            │  │
│  │  - Static   │  │  - Auth     │  │  - Cards            │  │
│  │             │  │  - Engine   │  │  - Matches          │  │
│  └─────────────┘  └─────────────┘  └─────────────────────┘  │
│         │                                                    │
│         │         ┌─────────────┐                           │
│         └─────────│   Node.js   │ (Dev only)                │
│                   │   Vite      │                           │
│                   │   :5173     │                           │
│                   └─────────────┘                           │
└─────────────────────────────────────────────────────────────┘
```

### Container Network

```
Network: tcg-net (bridge)

┌──────────┐     ┌──────────┐     ┌──────────┐
│  nginx   │────▶│ backend  │────▶│    db    │
│  :80     │     │  :9000   │     │  :3306   │
└──────────┘     └──────────┘     └──────────┘
     │
     │           ┌──────────┐
     └──────────▶│ frontend │ (dev server)
                 │  :5173   │
                 └──────────┘
```

---

## Backend Architecture

### Directory Structure

```
backend/
├── app/
│   ├── DTOs/               # Data Transfer Objects
│   │   └── GameActionDTO.php
│   ├── Enums/              # Type Enumerations
│   │   ├── CardType.php
│   │   └── MatchStatus.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/        # API Controllers
│   │   │       ├── AuthController.php
│   │   │       ├── CardController.php
│   │   │       ├── DeckController.php
│   │   │       └── MatchController.php
│   │   └── Middleware/
│   ├── Models/             # Eloquent Models
│   │   ├── User.php
│   │   ├── Card.php
│   │   ├── Deck.php
│   │   ├── DeckCard.php
│   │   ├── GameMatch.php
│   │   ├── MatchPlayer.php
│   │   └── MatchAction.php
│   ├── Providers/
│   └── Services/           # Business Logic
│       └── GameEngine.php
├── config/                 # Configuration
├── database/
│   ├── factories/          # Test Factories
│   ├── migrations/         # Schema Migrations
│   └── seeders/            # Data Seeders
├── routes/
│   └── api.php            # API Routes
└── tests/                  # Test Suite
```

### Layer Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    HTTP Layer                            │
│  Routes → Middleware → Controllers                       │
└─────────────────────────┬───────────────────────────────┘
                          ▼
┌─────────────────────────────────────────────────────────┐
│                  Application Layer                       │
│  Services (GameEngine) → DTOs                           │
└─────────────────────────┬───────────────────────────────┘
                          ▼
┌─────────────────────────────────────────────────────────┐
│                    Domain Layer                          │
│  Models → Enums → Business Rules                        │
└─────────────────────────┬───────────────────────────────┘
                          ▼
┌─────────────────────────────────────────────────────────┐
│                 Infrastructure Layer                     │
│  Eloquent ORM → MySQL Database                          │
└─────────────────────────────────────────────────────────┘
```

### Key Components

#### Models

| Model | Purpose |
|-------|---------|
| `User` | Player accounts with authentication |
| `Card` | Card templates (name, type, stats) |
| `Deck` | Player's deck configurations |
| `DeckCard` | Pivot for deck-card relationships |
| `GameMatch` | Match instance and state |
| `MatchPlayer` | Player state within a match |
| `MatchAction` | Action log for replay/history |

#### Services

**GameEngine** - Core game logic:
- `startMatch()` - Initialize match state
- `applyAction()` - Process player actions
- `endTurn()` - Handle turn transitions
- `checkWinConditions()` - Determine game end

---

## Frontend Architecture

### Directory Structure

```
frontend/
├── src/
│   ├── api/                # API Client Layer
│   │   ├── httpClient.ts   # Base HTTP client
│   │   ├── authApi.ts      # Auth endpoints
│   │   ├── cardApi.ts      # Card endpoints
│   │   ├── deckApi.ts      # Deck endpoints
│   │   └── matchApi.ts     # Match endpoints
│   ├── components/         # Reusable Components
│   │   ├── GameCard.tsx
│   │   └── GameCard.css
│   ├── config/             # Configuration
│   │   └── game.json
│   ├── pages/              # Page Components
│   │   ├── Login.tsx
│   │   ├── MainMenu.tsx
│   │   ├── DeckList.tsx
│   │   └── MatchBoard.tsx
│   ├── types/              # TypeScript Types
│   │   └── index.ts
│   ├── App.tsx             # Root Component
│   ├── main.tsx            # Entry Point
│   └── index.css           # Global Styles
├── public/                 # Static Assets
├── index.html              # HTML Template
└── vite.config.ts          # Vite Configuration
```

### Component Hierarchy

```
App
├── Login
├── MainMenu
│   └── MatchList
├── DeckList
│   └── DeckCard
└── MatchBoard
    ├── PlayerInfo (×2)
    ├── Battlefield (×2)
    │   └── GameCard (×n)
    ├── Hand
    │   └── GameCard (×n)
    └── ActionBar
```

### State Management

```
┌─────────────────────────────────────────────────────────┐
│                   React Query                            │
│  - Server state (matches, decks, cards)                 │
│  - Automatic caching and refetching                     │
│  - Polling for match updates                            │
└─────────────────────────────────────────────────────────┘
                          │
┌─────────────────────────┴───────────────────────────────┐
│                   Local State                            │
│  - UI state (selected cards, modals)                    │
│  - Form state (login, deck editor)                      │
│  - Auth token (localStorage)                            │
└─────────────────────────────────────────────────────────┘
```

---

## Database Design

### Entity Relationship Diagram

```
┌──────────────┐       ┌──────────────┐       ┌──────────────┐
│    users     │       │    decks     │       │    cards     │
├──────────────┤       ├──────────────┤       ├──────────────┤
│ id           │──┐    │ id           │       │ id           │
│ name         │  │    │ user_id      │◄──────│ name         │
│ email        │  │    │ name         │       │ slug         │
│ password     │  │    │ is_active    │       │ card_type    │
└──────────────┘  │    └──────────────┘       │ cost         │
                  │           │               │ attack       │
                  │           ▼               │ defense      │
                  │    ┌──────────────┐       │ rarity       │
                  │    │  deck_cards  │       │ metadata     │
                  │    ├──────────────┤       └──────────────┘
                  │    │ deck_id      │◄──────────────┘
                  │    │ card_id      │
                  │    │ quantity     │
                  │    └──────────────┘
                  │
                  │    ┌──────────────┐       ┌──────────────┐
                  │    │   matches    │       │match_players │
                  │    ├──────────────┤       ├──────────────┤
                  └───▶│ id           │◄─────▶│ id           │
                       │ status       │       │ match_id     │
                       │ current_     │       │ user_id      │
                       │  player_id   │       │ life_total   │
                       │ winner_      │       │ deck_state   │
                       │  player_id   │       │ hand_state   │
                       │ turn_number  │       │ battlefield_ │
                       │ config       │       │  state       │
                       └──────────────┘       │ graveyard_   │
                              │               │  state       │
                              │               │ gold_played_ │
                              │               │  this_turn   │
                              ▼               └──────────────┘
                       ┌──────────────┐
                       │match_actions │
                       ├──────────────┤
                       │ id           │
                       │ match_id     │
                       │ player_id    │
                       │ action_type  │
                       │ payload      │
                       │ turn_number  │
                       └──────────────┘
```

### JSON State Fields

**deck_state** (MatchPlayer):
```json
[
  {"id": 1, "name": "Gold Coin", "card_type": "GOLD", ...},
  {"id": 4, "name": "Goblin", "card_type": "CREATURE", ...}
]
```

**hand_state** (MatchPlayer):
```json
[
  {"id": 1, "name": "Gold Coin", "card_type": "GOLD", ...}
]
```

**battlefield_state** (MatchPlayer):
```json
[
  {
    "id": 4,
    "name": "Goblin Scout",
    "card_type": "CREATURE",
    "instance_id": "card_abc123",
    "attack": 1,
    "defense": 1
  }
]
```

---

## Game Engine

### Action Flow

```
┌──────────────────────────────────────────────────────────┐
│                     Client Request                        │
│  POST /api/matches/{id}/actions                          │
│  { action_type: "PLAY_CARD", payload: { hand_index: 0 }} │
└────────────────────────────┬─────────────────────────────┘
                             ▼
┌──────────────────────────────────────────────────────────┐
│                   MatchController                         │
│  1. Validate user is player in match                     │
│  2. Get MatchPlayer state                                │
│  3. Create GameActionDTO                                 │
│  4. Call GameEngine::applyAction()                       │
└────────────────────────────┬─────────────────────────────┘
                             ▼
┌──────────────────────────────────────────────────────────┐
│                     GameEngine                            │
│  1. Validate it's player's turn                          │
│  2. Validate match is ONGOING                            │
│  3. Route to action handler                              │
│     - handlePlayCard()                                   │
│     - handleAttack()                                     │
│     - handleEndTurn()                                    │
│     - handleSurrender()                                  │
└────────────────────────────┬─────────────────────────────┘
                             ▼
┌──────────────────────────────────────────────────────────┐
│                   Action Handler                          │
│  Example: handlePlayCard()                               │
│  1. Get card from hand                                   │
│  2. Check Gold cost vs available Gold                    │
│  3. If Gold card: check gold_played_this_turn            │
│  4. Remove from hand                                     │
│  5. Add to battlefield (or resolve if Instant)           │
│  6. Update player state                                  │
│  7. Log action to MatchAction                            │
│  8. Check win conditions                                 │
└────────────────────────────┬─────────────────────────────┘
                             ▼
┌──────────────────────────────────────────────────────────┐
│                     Response                              │
│  { result: {...}, match: {...} }                         │
└──────────────────────────────────────────────────────────┘
```

### State Transitions

```
Match Status:
  PENDING ──▶ ONGOING ──▶ FINISHED
     │           │            ▲
     │           │            │
     └───────────┴────────────┘
           (on error/cancel)

Player Turn:
  Player 1 ◀──────▶ Player 2
      │                 │
      └─── END_TURN ────┘
```

---

## API Design

### RESTful Conventions

| Resource | Endpoints |
|----------|-----------|
| Cards | `GET /cards`, `GET /cards/{id}` |
| Decks | `GET`, `POST /decks`, `GET`, `PUT`, `DELETE /decks/{id}` |
| Matches | `GET`, `POST /matches`, `GET /matches/{id}` |
| Actions | `POST /matches/{id}/actions` |

### Authentication Flow

```
┌─────────┐                         ┌─────────┐
│ Client  │                         │ Server  │
└────┬────┘                         └────┬────┘
     │                                   │
     │ POST /api/login                   │
     │ {email, password}                 │
     │──────────────────────────────────▶│
     │                                   │
     │   {user, token}                   │
     │◀──────────────────────────────────│
     │                                   │
     │ Store token in localStorage       │
     │                                   │
     │ GET /api/matches                  │
     │ Authorization: Bearer {token}     │
     │──────────────────────────────────▶│
     │                                   │
     │   {matches: [...]}                │
     │◀──────────────────────────────────│
```

---

## Security

### Authentication

- **Laravel Sanctum** for API token authentication
- Tokens stored in `personal_access_tokens` table
- Client stores token in localStorage

### Authorization

- Users can only access their own:
  - Decks (user_id check)
  - Matches (must be a player)
  - Player state (opponent hand/deck hidden)

### Input Validation

- Laravel Form Requests validate input
- Type casting via Eloquent
- Enum validation for card_type, action_type

### CORS

- Configured in `config/cors.php`
- Allows frontend origin (localhost:5173)
- Credentials supported for Sanctum

---

## Deployment

### Production Considerations

1. **Environment Variables**
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Generate secure `APP_KEY`

2. **Database**
   - Use managed MySQL service
   - Enable SSL connections
   - Regular backups

3. **Assets**
   - Build frontend: `npm run build`
   - Serve from Nginx

4. **Scaling**
   - Horizontal: Multiple PHP-FPM containers
   - Vertical: Increase container resources
   - Consider Redis for session/cache

### Docker Production

```yaml
# docker-compose.prod.yml additions
services:
  backend:
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
    deploy:
      replicas: 2
      
  nginx:
    volumes:
      - ./frontend/dist:/var/www/html/public/app
```

---

*Last updated: 2024*

