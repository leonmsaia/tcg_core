# 📜 TCG Game Rules

Complete rulebook for the TCG Game.

---

## Table of Contents

1. [Overview](#overview)
2. [Setup](#setup)
3. [Card Types](#card-types)
4. [Resource System](#resource-system)
5. [Turn Structure](#turn-structure)
6. [Playing Cards](#playing-cards)
7. [Combat](#combat)
8. [Win Conditions](#win-conditions)
9. [Card Rarities](#card-rarities)
10. [Glossary](#glossary)

---

## Overview

TCG Game is a 2-player trading card game where players battle using decks of cards. The goal is to reduce your opponent's life points to zero.

### Key Concepts

- **2 Players** per match
- **20 Life Points** starting total
- **Gold** as the resource system
- **5 Card Types**: Creature, Instant, Enchantment, Artifact, Gold
- **Sequential Turns**: Players take turns one at a time

---

## Setup

### Starting a Match

1. Each player begins with **20 life points**
2. Each player shuffles their deck
3. Each player draws **5 cards** as their starting hand
4. A random player is chosen to go first
5. The first player **does not draw** on their first turn

### Deck Requirements

| Requirement | Value |
|-------------|-------|
| Minimum deck size | 30 cards |
| Maximum deck size | 60 cards |
| Max copies per card (Common/Uncommon) | 4 |
| Max copies per card (Rare) | 3 |
| Max copies per card (Legendary) | 1 |

---

## Card Types

### 💰 Gold

**Resource cards that provide Gold to play other cards.**

- Cost: 0 (free to play)
- Limit: **1 Gold card per turn**
- When played, stays on the battlefield permanently
- Each Gold on the battlefield = 1 available Gold resource

### ⚔️ Creature

**Cards with Attack and Defense that can fight.**

- Has a Gold cost to play
- Has Attack (⚔️) and Defense (🛡️) stats
- Can attack the opponent once per turn
- Stays on the battlefield until destroyed
- Example: `Goblin Scout 1/1 (Cost: 1 Gold)`

### ⚡ Instant

**One-shot spells with immediate effects.**

- Has a Gold cost
- Effect resolves immediately when played
- Goes to graveyard after resolving
- Cannot stay on the battlefield

### ✨ Enchantment

**Permanent cards with ongoing effects.**

- Has a Gold cost
- Stays on the battlefield
- Effect is active while on the battlefield
- Example: "Your creatures gain +1/+0"

### 🔮 Artifact

**Permanent cards with static or activated abilities.**

- Has a Gold cost
- Stays on the battlefield
- May have passive effects or abilities you can activate
- Example: "Counts as an additional Gold resource"

---

## Resource System

### How Gold Works

1. **Gold cards** are the primary resource
2. Each Gold card on your battlefield = **1 Gold available**
3. To play a card, you need Gold equal to its **cost**
4. Gold is **not consumed** when playing cards
5. You can only play **1 Gold card per turn**

### Example

```
Battlefield: 3 Gold cards
Available Gold: 3

You can play:
- A creature with cost 3 ✓
- A creature with cost 2 ✓
- Multiple cards totaling up to 3 Gold ✓
- A creature with cost 4 ✗ (not enough Gold)
```

### Artifacts as Gold

Some artifacts like "Mana Crystal" count as additional Gold:

```
Battlefield: 2 Gold cards + 1 Mana Crystal
Available Gold: 3
```

---

## Turn Structure

Each turn follows this sequence:

### 1. 📥 Start of Turn

- Any "start of turn" effects trigger
- Reset flags from previous turn

### 2. 🎴 Draw Phase

- Draw **1 card** from your deck
- *Exception: First player skips drawing on turn 1*

### 3. 💰 Main Phase

You may perform these actions in any order:

- **Play Gold**: Place 1 Gold card from hand (max 1 per turn)
- **Play Cards**: Play creatures, enchantments, artifacts (pay Gold cost)
- **Cast Instants**: Play instant spells (pay Gold cost)

### 4. ⚔️ Combat Phase

- Declare which creatures will attack
- Attacking creatures deal damage equal to their Attack
- Damage goes directly to the opponent's life total
- *Blocking is not implemented in this version*

### 5. 🔚 End Phase

- End of turn effects trigger
- Turn passes to the opponent

---

## Playing Cards

### From Hand to Battlefield

1. Choose a card in your hand
2. Check if you have enough Gold (count Gold on battlefield)
3. Pay the cost (Gold is checked, not consumed)
4. Card enters the battlefield (or resolves if Instant)

### Card Zones

| Zone | Description |
|------|-------------|
| **Library (Deck)** | Face-down pile of cards you draw from |
| **Hand** | Cards you can see and play |
| **Battlefield** | Cards in play (Gold, Creatures, etc.) |
| **Graveyard** | Discarded/destroyed cards |

### Timing

In this simplified version:
- All cards are played during **your Main Phase**
- Instants resolve immediately (no stack)
- Combat damage is dealt all at once

---

## Combat

### Attacking

1. During Combat Phase, declare attackers
2. Tap/select creatures to attack
3. Each attacking creature deals damage = its **Attack**
4. Damage goes to **opponent's life total**

### Combat Example

```
Your creatures:
- Goblin Scout (1/1)
- Elven Archer (2/2)
- Knight (3/3)

You attack with all three.
Total damage = 1 + 2 + 3 = 6 damage

Opponent's life: 20 → 14
```

### Simplified Rules

- No blocking in this version
- No combat damage to creatures (creatures don't fight each other)
- Creatures can attack the turn they enter (no summoning sickness)

---

## Win Conditions

### Victory

You win if:

1. **Opponent's life reaches 0** - Any damage that reduces life to 0 or below wins
2. **Opponent surrenders** - They click the surrender button

### Defeat

You lose if:

1. Your life reaches 0
2. You surrender

### Draw

Currently not implemented. Games always result in a winner.

---

## Card Rarities

| Rarity | Color | Max Copies | Drop Rate |
|--------|-------|------------|-----------|
| **Common** | ⚪ Gray | 4 | Most frequent |
| **Uncommon** | 🔵 Blue | 4 | Less common |
| **Rare** | 🟣 Purple | 3 | Rare |
| **Legendary** | 🟡 Gold | 1 | Very rare |

### Visual Indicators

- **Common**: Simple border
- **Uncommon**: Slight glow effect
- **Rare**: Prominent glow
- **Legendary**: Animated golden glow

---

## Glossary

| Term | Definition |
|------|------------|
| **Attack** | Stat determining damage dealt by creatures |
| **Battlefield** | Zone where permanents exist during the game |
| **Cost** | Amount of Gold required to play a card |
| **Defense** | Stat determining a creature's toughness |
| **Gold** | Resource used to pay for cards |
| **Graveyard** | Zone for destroyed/used cards |
| **Hand** | Cards held by a player |
| **Library** | A player's deck of undrawn cards |
| **Life Total** | Points a player has; reaches 0 = lose |
| **Permanent** | Card that stays on the battlefield |
| **Turn** | One player's complete sequence of phases |

---

## Quick Reference Card

```
┌─────────────────────────────────────┐
│         TCG GAME QUICK REF          │
├─────────────────────────────────────┤
│ Starting Life: 20                   │
│ Starting Hand: 5 cards              │
│ Gold per Turn: 1 max                │
│ Draw per Turn: 1 card               │
├─────────────────────────────────────┤
│ TURN ORDER:                         │
│ 1. Draw (skip T1 for first player)  │
│ 2. Main (play cards)                │
│ 3. Combat (attack)                  │
│ 4. End (pass turn)                  │
├─────────────────────────────────────┤
│ WIN: Opponent life = 0              │
│      or Opponent surrenders         │
└─────────────────────────────────────┘
```

---

*Last updated: 2024*

