# 🔧 Development Guide

Guide for developers working on TCG Game.

---

## Table of Contents

1. [Development Setup](#development-setup)
2. [Code Structure](#code-structure)
3. [Backend Development](#backend-development)
4. [Frontend Development](#frontend-development)
5. [Testing](#testing)
6. [Code Style](#code-style)
7. [Adding Features](#adding-features)
8. [Debugging](#debugging)

---

## Development Setup

### Prerequisites

- Docker & Docker Compose
- Code editor (VS Code recommended)
- Git

### Recommended VS Code Extensions

```json
{
  "recommendations": [
    "bmewburn.vscode-intelephense-client",
    "dbaeumer.vscode-eslint",
    "esbenp.prettier-vscode",
    "bradlc.vscode-tailwindcss",
    "ms-azuretools.vscode-docker",
    "humao.rest-client"
  ]
}
```

### Start Development Environment

```bash
# Start all services
make up

# Or with logs
docker-compose up

# Backend shell (for artisan commands)
make backend-shell

# Frontend shell (for npm commands)
make frontend-shell
```

### Hot Reload

- **Frontend**: Vite provides instant HMR
- **Backend**: PHP changes are immediate (no build step)

---

## Code Structure

### Backend (Laravel)

```
backend/app/
├── DTOs/               # Data Transfer Objects
├── Enums/              # Enumerations
├── Http/
│   ├── Controllers/    # HTTP Controllers
│   └── Middleware/     # HTTP Middleware
├── Models/             # Eloquent Models
├── Providers/          # Service Providers
└── Services/           # Business Logic
```

### Frontend (React)

```
frontend/src/
├── api/               # API client functions
├── components/        # Reusable components
├── config/            # Configuration files
├── pages/             # Page components
└── types/             # TypeScript definitions
```

---

## Backend Development

### Creating a New Model

```bash
# Generate model with migration and factory
docker-compose exec backend php artisan make:model ModelName -mf

# Generate model with all options
docker-compose exec backend php artisan make:model ModelName -a
```

### Creating a Controller

```bash
docker-compose exec backend php artisan make:controller Api/NewController
```

### Adding a Migration

```bash
docker-compose exec backend php artisan make:migration create_table_name
```

### Running Migrations

```bash
# Run pending migrations
docker-compose exec backend php artisan migrate

# Rollback last migration
docker-compose exec backend php artisan migrate:rollback

# Fresh migration with seeds
docker-compose exec backend php artisan migrate:fresh --seed
```

### Adding a New Card Type

1. Update `app/Enums/CardType.php`:

```php
enum CardType: string
{
    // ... existing types
    case NEW_TYPE = 'NEW_TYPE';
    
    public function isPermanent(): bool
    {
        return match($this) {
            // Add to appropriate group
        };
    }
}
```

2. Update GameEngine if needed
3. Add cards via seeder or migration

### Adding a New Action Type

1. Update `app/DTOs/GameActionDTO.php`:

```php
public function isValid(): bool
{
    return in_array($this->actionType, [
        // ... existing
        'NEW_ACTION',
    ]);
}
```

2. Add handler in `app/Services/GameEngine.php`:

```php
public function applyAction(...): array
{
    return match($action->actionType) {
        // ... existing
        'NEW_ACTION' => $this->handleNewAction($match, $player, $action),
    };
}

protected function handleNewAction(...): array
{
    // Implementation
}
```

---

## Frontend Development

### Creating a New Component

```tsx
// src/components/NewComponent.tsx
import './NewComponent.css';

interface NewComponentProps {
  prop1: string;
  prop2?: number;
}

function NewComponent({ prop1, prop2 = 0 }: NewComponentProps) {
  return (
    <div className="new-component">
      {/* Content */}
    </div>
  );
}

export default NewComponent;
```

### Adding a New Page

1. Create page component:

```tsx
// src/pages/NewPage.tsx
function NewPage() {
  return (
    <div className="new-page page">
      <h1>New Page</h1>
    </div>
  );
}

export default NewPage;
```

2. Add route in `App.tsx`:

```tsx
<Route
  path="/new-page"
  element={
    <ProtectedRoute>
      <NewPage />
    </ProtectedRoute>
  }
/>
```

### Adding API Functions

```typescript
// src/api/newApi.ts
import { get, post } from './httpClient';

export async function getNewResource(): Promise<NewType[]> {
  const response = await get<{ items: NewType[] }>('/new-endpoint');
  return response.items;
}

export async function createNewResource(data: CreateData): Promise<NewType> {
  const response = await post<{ item: NewType }>('/new-endpoint', data);
  return response.item;
}
```

### Using React Query

```tsx
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query';
import { getNewResource, createNewResource } from '../api/newApi';

function MyComponent() {
  const queryClient = useQueryClient();
  
  // Query
  const { data, isLoading, error } = useQuery({
    queryKey: ['new-resource'],
    queryFn: getNewResource,
  });
  
  // Mutation
  const mutation = useMutation({
    mutationFn: createNewResource,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['new-resource'] });
    },
  });
  
  // Use in component...
}
```

### Adding TypeScript Types

```typescript
// src/types/index.ts

export interface NewType {
  id: number;
  name: string;
  // ...
}

export interface CreateNewData {
  name: string;
  // ...
}
```

---

## Testing

### Backend Tests

```bash
# Run all tests
docker-compose exec backend php artisan test

# Run specific test file
docker-compose exec backend php artisan test tests/Feature/MatchTest.php

# Run with coverage
docker-compose exec backend php artisan test --coverage
```

### Creating a Test

```bash
docker-compose exec backend php artisan make:test FeatureNameTest
```

```php
// tests/Feature/MatchTest.php
namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_match(): void
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)
            ->postJson('/api/matches', []);
        
        $response->assertStatus(201);
    }
}
```

### Frontend Tests

```bash
# Run tests (if configured)
docker-compose exec frontend npm test
```

---

## Code Style

### PHP (Backend)

Follow PSR-12 standard. Use Laravel Pint:

```bash
docker-compose exec backend ./vendor/bin/pint
```

### TypeScript (Frontend)

Use Prettier and ESLint:

```bash
docker-compose exec frontend npm run lint
```

### Naming Conventions

| Type | Convention | Example |
|------|------------|---------|
| PHP Class | PascalCase | `GameEngine` |
| PHP Method | camelCase | `applyAction()` |
| PHP Variable | camelCase | `$matchState` |
| TS Component | PascalCase | `GameCard` |
| TS Function | camelCase | `getMatch()` |
| TS Type | PascalCase | `MatchDto` |
| CSS Class | kebab-case | `game-card` |
| Database Table | snake_case | `match_players` |
| Database Column | snake_case | `card_type` |

---

## Adding Features

### Example: Add Card Effects

1. **Define effect types** in `data/game-config.json`:

```json
{
  "effect_types": [
    "DAMAGE_PLAYER",
    "HEAL_PLAYER",
    "NEW_EFFECT"
  ]
}
```

2. **Update Card metadata** in seeder:

```php
Card::create([
    'name' => 'New Card',
    'metadata' => [
        'effect' => [
            'type' => 'NEW_EFFECT',
            'amount' => 5,
        ],
    ],
]);
```

3. **Handle effect** in GameEngine:

```php
protected function resolveInstantEffect(...): void
{
    switch ($effect['type'] ?? '') {
        case 'NEW_EFFECT':
            // Implementation
            break;
    }
}
```

4. **Update frontend types**:

```typescript
export interface CardMetadata {
  effect?: {
    type: string;
    amount?: number;
    // Add new fields
  };
}
```

5. **Display in UI** (GameCard component)

---

## Debugging

### Backend Debugging

**Laravel Logs:**
```bash
docker-compose exec backend tail -f storage/logs/laravel.log
```

**Tinker REPL:**
```bash
docker-compose exec backend php artisan tinker

>>> $match = App\Models\GameMatch::first();
>>> $match->players->pluck('life_total');
```

**Query Logging:**
```php
// In AppServiceProvider::boot()
\DB::listen(function ($query) {
    logger($query->sql, $query->bindings);
});
```

### Frontend Debugging

**React DevTools**: Install browser extension

**Console Logging:**
```typescript
console.log('Match state:', matchState);
console.table(matchState.player.hand_state);
```

**Network Tab**: Check API requests/responses

### Docker Debugging

```bash
# Container logs
docker-compose logs -f backend
docker-compose logs -f frontend

# Shell access
docker-compose exec backend bash
docker-compose exec frontend sh

# Restart single service
docker-compose restart backend
```

---

## Common Tasks

### Reset Everything

```bash
# Full reset
docker-compose down -v
docker-compose up -d
make setup
```

### Update Dependencies

```bash
# Backend
docker-compose exec backend composer update

# Frontend
docker-compose exec frontend npm update
```

### Database Operations

```bash
# Backup
docker-compose exec db mysqldump -u tcg_user -ptcg_password tcg > backup.sql

# Restore
docker-compose exec -T db mysql -u tcg_user -ptcg_password tcg < backup.sql
```

---

*Last updated: 2024*

