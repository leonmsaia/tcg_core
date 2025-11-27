# 📡 API Documentation

Complete REST API reference for TCG Game.

---

## Table of Contents

1. [Overview](#overview)
2. [Authentication](#authentication)
3. [Cards Endpoints](#cards-endpoints)
4. [Decks Endpoints](#decks-endpoints)
5. [Matches Endpoints](#matches-endpoints)
6. [Game Actions](#game-actions)
7. [Error Handling](#error-handling)
8. [Data Types](#data-types)

---

## Overview

### Base URL

```
http://localhost:8080/api
```

### Headers

All requests should include:

```http
Accept: application/json
Content-Type: application/json
```

Authenticated requests require:

```http
Authorization: Bearer {token}
```

### Response Format

All responses follow this structure:

```json
{
  "data": { ... },
  "message": "Optional message"
}
```

---

## Authentication

### Register

Create a new user account.

```http
POST /api/register
```

**Request Body:**

```json
{
  "name": "Player Name",
  "email": "player@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response (201):**

```json
{
  "user": {
    "id": 1,
    "name": "Player Name",
    "email": "player@example.com"
  },
  "token": "1|abc123..."
}
```

---

### Login

Authenticate and receive an API token.

```http
POST /api/login
```

**Request Body:**

```json
{
  "email": "player@example.com",
  "password": "password123"
}
```

**Response (200):**

```json
{
  "user": {
    "id": 1,
    "name": "Player Name",
    "email": "player@example.com"
  },
  "token": "2|xyz789..."
}
```

---

### Logout

Revoke the current authentication token.

```http
POST /api/logout
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "message": "Logged out successfully"
}
```

---

### Get Current User

Retrieve the authenticated user's information.

```http
GET /api/me
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "user": {
    "id": 1,
    "name": "Player Name",
    "email": "player@example.com"
  }
}
```

---

## Cards Endpoints

### List All Cards

Get all available cards in the game.

```http
GET /api/cards
```

**Query Parameters:**

| Parameter | Type | Description |
|-----------|------|-------------|
| `card_type` | string | Filter by type (CREATURE, INSTANT, etc.) |
| `max_cost` | integer | Filter cards with cost ≤ value |
| `rarity` | string | Filter by rarity (COMMON, RARE, etc.) |

**Example:**

```http
GET /api/cards?card_type=CREATURE&max_cost=3
```

**Response (200):**

```json
{
  "cards": [
    {
      "id": 1,
      "name": "Goblin Scout",
      "slug": "goblin-scout",
      "description": "A sneaky goblin.",
      "card_type": "CREATURE",
      "cost": 1,
      "attack": 1,
      "defense": 1,
      "rarity": "COMMON",
      "metadata": null
    }
  ]
}
```

---

### Get Single Card

Get details of a specific card.

```http
GET /api/cards/{id}
```

**Response (200):**

```json
{
  "card": {
    "id": 1,
    "name": "Goblin Scout",
    "slug": "goblin-scout",
    "description": "A sneaky goblin that lurks in the shadows.",
    "card_type": "CREATURE",
    "cost": 1,
    "attack": 1,
    "defense": 1,
    "rarity": "COMMON",
    "metadata": null
  }
}
```

---

## Decks Endpoints

### List User's Decks

Get all decks for the authenticated user.

```http
GET /api/decks
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "decks": [
    {
      "id": 1,
      "user_id": 1,
      "name": "Starter Deck",
      "is_active": true,
      "cards": [
        {
          "id": 1,
          "name": "Gold Coin",
          "pivot": {
            "quantity": 4
          }
        }
      ]
    }
  ]
}
```

---

### Create Deck

Create a new deck.

```http
POST /api/decks
Authorization: Bearer {token}
```

**Request Body:**

```json
{
  "name": "My Aggro Deck",
  "cards": [
    { "card_id": 1, "quantity": 4 },
    { "card_id": 4, "quantity": 3 },
    { "card_id": 5, "quantity": 2 }
  ]
}
```

**Response (201):**

```json
{
  "deck": {
    "id": 2,
    "name": "My Aggro Deck",
    "is_active": false,
    "cards": [ ... ]
  },
  "message": "Deck created successfully"
}
```

---

### Get Single Deck

Get details of a specific deck.

```http
GET /api/decks/{id}
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "deck": {
    "id": 1,
    "user_id": 1,
    "name": "Starter Deck",
    "is_active": true,
    "cards": [ ... ]
  }
}
```

---

### Update Deck

Update an existing deck.

```http
PUT /api/decks/{id}
Authorization: Bearer {token}
```

**Request Body:**

```json
{
  "name": "Updated Deck Name",
  "cards": [
    { "card_id": 1, "quantity": 4 },
    { "card_id": 2, "quantity": 4 }
  ]
}
```

**Response (200):**

```json
{
  "deck": { ... },
  "message": "Deck updated successfully"
}
```

---

### Delete Deck

Delete a deck.

```http
DELETE /api/decks/{id}
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "message": "Deck deleted successfully"
}
```

---

### Set Active Deck

Set a deck as the active deck for matches.

```http
POST /api/decks/{id}/activate
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "deck": {
    "id": 1,
    "is_active": true,
    ...
  },
  "message": "Deck set as active"
}
```

---

## Matches Endpoints

### List User's Matches

Get all matches for the authenticated user.

```http
GET /api/matches
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "matches": [
    {
      "id": 1,
      "status": "ONGOING",
      "current_player_id": 1,
      "winner_player_id": null,
      "turn_number": 5,
      "players": [
        {
          "id": 1,
          "user_id": 1,
          "life_total": 18,
          "user": { "name": "Player 1" }
        },
        {
          "id": 2,
          "user_id": 2,
          "life_total": 15,
          "user": { "name": "Player 2" }
        }
      ]
    }
  ]
}
```

---

### Create Match

Create a new match.

```http
POST /api/matches
Authorization: Bearer {token}
```

**Request Body:**

```json
{
  "opponent_id": 2,
  "configuration": {
    "starting_life": 20,
    "starting_hand_size": 5
  }
}
```

*Note: If `opponent_id` is omitted, matches against AI/demo user.*

**Response (201):**

```json
{
  "match": {
    "id": 1,
    "status": "ONGOING",
    "current_player_id": 1,
    "turn_number": 1,
    ...
  },
  "message": "Match created and started"
}
```

---

### Get Match State

Get the complete state of a match.

```http
GET /api/matches/{id}
Authorization: Bearer {token}
```

**Response (200):**

```json
{
  "match": {
    "id": 1,
    "status": "ONGOING",
    "current_player_id": 1,
    "winner_player_id": null,
    "turn_number": 3,
    "configuration": {
      "starting_life": 20,
      "starting_hand_size": 5
    }
  },
  "player": {
    "id": 1,
    "user_id": 1,
    "life_total": 20,
    "deck_state": [ ... ],
    "hand_state": [
      {
        "id": 1,
        "name": "Gold Coin",
        "card_type": "GOLD",
        ...
      }
    ],
    "battlefield_state": [
      {
        "id": 4,
        "name": "Goblin Scout",
        "card_type": "CREATURE",
        "instance_id": "card_abc123",
        ...
      }
    ],
    "graveyard_state": [],
    "gold_played_this_turn": false
  },
  "opponent": {
    "id": 2,
    "user_id": 2,
    "life_total": 17,
    "hand_count": 4,
    "deck_count": 20,
    "battlefield_state": [ ... ],
    "graveyard_state": []
  },
  "actions": [
    {
      "id": 5,
      "action_type": "PLAY_CARD",
      "player_id": 1,
      "turn_number": 3,
      "payload": { "card": { "name": "Gold Coin" } }
    }
  ],
  "is_my_turn": true
}
```

---

## Game Actions

### Perform Action

Execute a game action on a match.

```http
POST /api/matches/{id}/actions
Authorization: Bearer {token}
```

### Action Types

#### PLAY_CARD

Play a card from your hand.

```json
{
  "action_type": "PLAY_CARD",
  "payload": {
    "hand_index": 0
  }
}
```

**Response:**

```json
{
  "result": {
    "success": true,
    "message": "Played Gold Coin",
    "card": { ... }
  },
  "match": { ... }
}
```

---

#### ATTACK

Attack with creatures.

```json
{
  "action_type": "ATTACK",
  "payload": {
    "attacker_ids": ["card_abc123", "card_def456"]
  }
}
```

**Response:**

```json
{
  "result": {
    "success": true,
    "message": "Dealt 5 damage to opponent",
    "damage": 5,
    "attackers": [ ... ]
  },
  "match": { ... }
}
```

---

#### END_TURN

End your turn and pass to the opponent.

```json
{
  "action_type": "END_TURN"
}
```

**Response:**

```json
{
  "result": {
    "success": true,
    "message": "Turn ended",
    "next_player_id": 2,
    "turn_number": 4
  },
  "match": { ... }
}
```

---

#### SURRENDER

Forfeit the match.

```json
{
  "action_type": "SURRENDER"
}
```

**Response:**

```json
{
  "result": {
    "success": true,
    "message": "You surrendered",
    "winner_id": 2
  },
  "match": { ... }
}
```

---

## Error Handling

### Error Response Format

```json
{
  "message": "Error description",
  "errors": {
    "field": ["Validation error"]
  }
}
```

### HTTP Status Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

### Common Errors

**Not Your Turn (400):**
```json
{
  "message": "It is not your turn"
}
```

**Insufficient Gold (400):**
```json
{
  "message": "Not enough Gold. Need 3, have 2"
}
```

**Gold Already Played (400):**
```json
{
  "message": "You can only play one Gold card per turn"
}
```

---

## Data Types

### CardType Enum

```typescript
type CardType = 'CREATURE' | 'INSTANT' | 'ENCHANTMENT' | 'ARTIFACT' | 'GOLD';
```

### MatchStatus Enum

```typescript
type MatchStatus = 'PENDING' | 'ONGOING' | 'FINISHED';
```

### Rarity Enum

```typescript
type Rarity = 'COMMON' | 'UNCOMMON' | 'RARE' | 'LEGENDARY';
```

### ActionType Enum

```typescript
type ActionType = 'PLAY_CARD' | 'ATTACK' | 'END_TURN' | 'SURRENDER';
```

---

## Rate Limiting

Currently no rate limiting is implemented. For production:

- Consider adding Laravel's throttle middleware
- Recommended limits: 60 requests/minute for authenticated users

---

*Last updated: 2024*

