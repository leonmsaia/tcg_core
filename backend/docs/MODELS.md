# Backend Models Documentation

Detailed documentation for all Eloquent models.

---

## User

**Table:** `users`

**Purpose:** Player accounts with authentication.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | Display name |
| email | string | Unique email |
| password | string | Hashed password |
| remember_token | string | Session token |
| created_at | timestamp | Creation date |
| updated_at | timestamp | Last update |

### Relationships

```php
// User has many decks
$user->decks

// User has many match participations
$user->matchPlayers

// Get active deck
$user->activeDeck()
```

### Example

```php
$user = User::create([
    'name' => 'Player Name',
    'email' => 'player@example.com',
    'password' => Hash::make('password'),
]);

$user->createToken('api-token')->plainTextToken;
```

---

## Card

**Table:** `cards`

**Purpose:** Card templates/definitions.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| name | string | Card name |
| slug | string | URL-safe identifier |
| description | text | Card description |
| card_type | enum | CREATURE, INSTANT, ENCHANTMENT, ARTIFACT, GOLD |
| cost | tinyint | Gold cost (0 for Gold cards) |
| attack | tinyint | Attack stat (creatures only) |
| defense | tinyint | Defense stat (creatures only) |
| rarity | string | COMMON, UNCOMMON, RARE, LEGENDARY |
| metadata | json | Effect definitions |

### Methods

```php
$card->isCreature()  // bool
$card->isGold()      // bool
$card->isInstant()   // bool
$card->getCostDisplayAttribute()  // "3 Gold"
$card->getStatsDisplayAttribute() // "2/3"
```

### Example

```php
Card::create([
    'name' => 'Goblin Scout',
    'slug' => 'goblin-scout',
    'card_type' => CardType::CREATURE,
    'cost' => 1,
    'attack' => 1,
    'defense' => 1,
    'rarity' => 'COMMON',
]);
```

---

## Deck

**Table:** `decks`

**Purpose:** Player deck configurations.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| user_id | bigint | Owner (foreign key) |
| name | string | Deck name |
| is_active | boolean | Active for matchmaking |

### Relationships

```php
$deck->user        // User owner
$deck->cards       // Cards with pivot
$deck->deckCards   // DeckCard pivot records
```

### Methods

```php
$deck->getTotalCardsAttribute()  // int
$deck->getCardIdsArray()         // int[]
$deck->addCard($card, $qty)      // void
$deck->removeCard($card, $qty)   // void
```

### Example

```php
$deck = $user->decks()->create([
    'name' => 'Starter Deck',
    'is_active' => true,
]);

$deck->addCard(Card::find(1), 4);
```

---

## DeckCard

**Table:** `deck_cards`

**Purpose:** Pivot table for deck-card relationship.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| deck_id | bigint | Deck (foreign key) |
| card_id | bigint | Card (foreign key) |
| quantity | tinyint | Number of copies |

### Relationships

```php
$deckCard->deck  // Deck
$deckCard->card  // Card
```

---

## GameMatch

**Table:** `matches`

**Purpose:** Match instance and state.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| status | enum | PENDING, ONGOING, FINISHED |
| current_player_id | bigint | User whose turn it is |
| winner_player_id | bigint | Winner (if finished) |
| turn_number | int | Current turn |
| configuration | json | Rules config |

### Relationships

```php
$match->currentPlayer  // User
$match->winner         // User
$match->players        // MatchPlayer[]
$match->actions        // MatchAction[]
```

### Methods

```php
$match->isOngoing()                 // bool
$match->isFinished()                // bool
$match->getOpponent($user)          // MatchPlayer
$match->getPlayerState($user)       // MatchPlayer
$match->getConfig('starting_life')  // mixed

GameMatch::defaultConfiguration()   // array
```

### Configuration

```json
{
  "starting_life": 20,
  "starting_hand_size": 5,
  "max_hand_size": 7,
  "first_player_draws": false
}
```

---

## MatchPlayer

**Table:** `match_players`

**Purpose:** Player state within a match.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| match_id | bigint | Match (foreign key) |
| user_id | bigint | User (foreign key) |
| life_total | int | Current life (default 20) |
| deck_state | json | Cards in library |
| hand_state | json | Cards in hand |
| battlefield_state | json | Cards in play |
| graveyard_state | json | Destroyed/used cards |
| gold_played_this_turn | bool | Gold limit flag |

### Relationships

```php
$player->match  // GameMatch
$player->user   // User
```

### Methods

```php
$player->isAlive()           // bool
$player->getAvailableGold()  // int
$player->getCreatures()      // array
$player->getHandSize()       // int
$player->getDeckSize()       // int
$player->drawCard()          // array|null
$player->removeFromHand($i)  // array|null
$player->addToBattlefield($card)  // void
$player->addToGraveyard($card)    // void
$player->takeDamage($amount)      // void
$player->resetTurnFlags()         // void
```

### State Format

**deck_state / hand_state:**
```json
[
  {
    "id": 1,
    "name": "Gold Coin",
    "card_type": "GOLD",
    "cost": 0,
    ...
  }
]
```

**battlefield_state:**
```json
[
  {
    "id": 4,
    "name": "Goblin Scout",
    "card_type": "CREATURE",
    "instance_id": "card_abc123",
    "attack": 1,
    "defense": 1,
    ...
  }
]
```

---

## MatchAction

**Table:** `match_actions`

**Purpose:** Action log for history/replay.

### Fields

| Field | Type | Description |
|-------|------|-------------|
| id | bigint | Primary key |
| match_id | bigint | Match (foreign key) |
| player_id | bigint | Acting user (nullable) |
| action_type | string | PLAY_CARD, ATTACK, etc. |
| payload | json | Action details |
| turn_number | int | Turn when action occurred |
| created_at | timestamp | When action was performed |

### Relationships

```php
$action->match   // GameMatch
$action->player  // User
```

### Methods

```php
$action->isPlayCard()      // bool
$action->isAttack()        // bool
$action->isEndTurn()       // bool
$action->getDescription()  // string
```

### Action Types

| Type | Description | Payload |
|------|-------------|---------|
| PLAY_CARD | Play card from hand | `{card, cost, is_gold}` |
| ATTACK | Attack with creatures | `{attackers, total_damage}` |
| END_TURN | End turn | `{}` |
| SURRENDER | Forfeit match | `{}` |
| DRAW_CARD | Draw card | `{cards_drawn}` |
| GAME_START | Match started | `{first_player_id}` |
| GAME_END | Match ended | `{winner_id, reason}` |

---

## Relationships Diagram

```
User
 ├── hasMany → Deck
 │              └── belongsToMany → Card (via DeckCard)
 │
 └── hasMany → MatchPlayer
                └── belongsTo → GameMatch
                                 ├── hasMany → MatchPlayer
                                 └── hasMany → MatchAction
```

---

*Last updated: 2024*

