# 🎴 TCG Game

<div align="center">

![TCG Game Logo](frontend/public/vite.svg)

**A simple web-based Trading Card Game inspired by "Mitos y Leyendas"**

[![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat-square&logo=laravel)](https://laravel.com)
[![React](https://img.shields.io/badge/React-18.x-61DAFB?style=flat-square&logo=react)](https://reactjs.org)
[![TypeScript](https://img.shields.io/badge/TypeScript-5.x-3178C6?style=flat-square&logo=typescript)](https://www.typescriptlang.org)
[![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker)](https://www.docker.com)

[Installation](#-quick-start) •
[Game Rules](docs/GAME_RULES.md) •
[API Documentation](docs/API.md) •
[Architecture](docs/ARCHITECTURE.md)

</div>

---

## 📖 Table of Contents

- [Features](#-features)
- [Quick Start](#-quick-start)
- [Project Structure](#-project-structure)
- [Game Mechanics](#-game-mechanics)
- [Tech Stack](#-tech-stack)
- [Development](#-development)
- [API Reference](#-api-reference)
- [Contributing](#-contributing)
- [License](#-license)

---

## ✨ Features

- 🎮 **2-Player Matches** - Battle against other players or AI
- 💰 **Gold Resource System** - Strategic resource management
- ⚔️ **5 Card Types** - Creatures, Instants, Enchantments, Artifacts, Gold
- 🎯 **Simple Combat** - Easy to learn, fun to play
- 🔄 **Real-time Updates** - Match state synced automatically
- 📱 **Responsive UI** - Play on desktop or mobile
- 🔐 **Secure Auth** - Laravel Sanctum authentication
- 🐳 **Dockerized** - Easy setup with Docker Compose

---

## 🚀 Quick Start

### Prerequisites

- [Docker](https://www.docker.com/get-started) & Docker Compose
- [Git](https://git-scm.com/)

### Installation

```bash
# 1. Clone the repository
git clone <repository-url>
cd tcg-game

# 2. Start with Make (recommended)
make setup

# OR manually:
docker-compose up -d
docker-compose exec backend composer install
docker-compose exec backend php artisan key:generate
docker-compose exec backend php artisan migrate --seed
```

### Access the Application

| Service | URL |
|---------|-----|
| 🎮 Frontend | http://localhost:5173 |
| 🔧 Backend API | http://localhost:8080/api |
| 🗄️ Database | localhost:3306 |

### Demo Credentials

```
Email: demo@tcg.game
Password: password
```

---

## 📁 Project Structure

```
tcg-game/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── DTOs/           # Data Transfer Objects
│   │   ├── Enums/          # CardType, MatchStatus
│   │   ├── Http/Controllers/Api/  # API Controllers
│   │   ├── Models/         # Eloquent Models
│   │   └── Services/       # GameEngine
│   ├── config/             # Laravel Configuration
│   ├── database/
│   │   ├── factories/      # Model Factories
│   │   ├── migrations/     # Database Migrations
│   │   └── seeders/        # Demo Data Seeders
│   └── routes/api.php      # API Routes
│
├── frontend/                # React SPA
│   ├── src/
│   │   ├── api/            # API Client
│   │   ├── components/     # Reusable Components
│   │   ├── config/         # Frontend Config
│   │   ├── pages/          # Page Components
│   │   └── types/          # TypeScript Types
│   └── public/             # Static Assets
│
├── docker/                  # Docker Configuration
│   ├── nginx/              # Nginx Config
│   ├── php/                # PHP-FPM Config
│   └── mysql/              # MySQL Config
│
├── data/                    # Game Data (JSON)
│   ├── cards/              # Card Definitions
│   ├── decks/              # Preset Decks
│   └── users/              # Demo Users
│
├── docs/                    # Documentation
├── scripts/                 # Utility Scripts
├── api-examples/           # API Examples
│
├── docker-compose.yml      # Docker Compose
├── Makefile               # Make Commands
└── README.md              # This File
```

---

## 🎮 Game Mechanics

### Basic Rules

| Rule | Value |
|------|-------|
| Starting Life | 20 |
| Starting Hand | 5 cards |
| Gold per Turn | 1 maximum |
| Draw per Turn | 1 card |

### Turn Structure

```
1. 📥 Draw Phase      → Draw 1 card (skip on first player's first turn)
2. 💰 Main Phase      → Play Gold (max 1), play cards, cast spells
3. ⚔️ Combat Phase    → Attack with creatures
4. 🔚 End Phase       → Pass turn to opponent
```

### Card Types

| Type | Icon | Description |
|------|------|-------------|
| **Creature** | ⚔️ | Has Attack/Defense, can attack |
| **Instant** | ⚡ | One-shot spell effect |
| **Enchantment** | ✨ | Permanent with ongoing effect |
| **Artifact** | 🔮 | Permanent with abilities |
| **Gold** | 💰 | Resource card |

### Win Conditions

- 💀 Reduce opponent's life to 0
- 🏳️ Opponent surrenders

> 📚 **Full rules:** See [docs/GAME_RULES.md](docs/GAME_RULES.md)

---

## 🛠️ Tech Stack

### Backend
- **PHP 8.3** - Programming Language
- **Laravel 11** - Web Framework
- **Laravel Sanctum** - API Authentication
- **MySQL 8** - Database
- **Eloquent ORM** - Database Abstraction

### Frontend
- **React 18** - UI Library
- **TypeScript** - Type Safety
- **Vite** - Build Tool
- **React Query** - Server State Management
- **React Router** - Client Routing

### Infrastructure
- **Docker** - Containerization
- **Docker Compose** - Orchestration
- **Nginx** - Web Server
- **PHP-FPM** - PHP Process Manager

---

## 💻 Development

### Make Commands

```bash
make help          # Show all commands
make up            # Start containers
make down          # Stop containers
make restart       # Restart containers
make logs          # View logs
make setup         # Initial setup
make reset         # Reset database
make migrate       # Run migrations
make seed          # Seed database
make test          # Run tests
make backend-shell # Backend shell
make frontend-shell # Frontend shell
make db-shell      # MySQL shell
```

### Manual Commands

```bash
# Backend
docker-compose exec backend php artisan migrate
docker-compose exec backend php artisan db:seed
docker-compose exec backend php artisan test
docker-compose exec backend composer install

# Frontend
docker-compose exec frontend npm install
docker-compose exec frontend npm run build
```

### Environment Variables

**Backend** (`backend/.env`):
```env
APP_URL=http://localhost:8080
DB_HOST=db
DB_DATABASE=tcg
DB_USERNAME=tcg_user
DB_PASSWORD=tcg_password
```

**Frontend** (environment):
```env
VITE_API_BASE_URL=http://localhost:8080/api
```

---

## 📡 API Reference

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/register` | Register user |
| POST | `/api/login` | Login |
| POST | `/api/logout` | Logout |
| GET | `/api/me` | Current user |

### Cards

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/cards` | List all cards |
| GET | `/api/cards/{id}` | Get card |

### Decks

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/decks` | List decks |
| POST | `/api/decks` | Create deck |
| GET | `/api/decks/{id}` | Get deck |
| PUT | `/api/decks/{id}` | Update deck |
| DELETE | `/api/decks/{id}` | Delete deck |
| POST | `/api/decks/{id}/activate` | Set active |

### Matches

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/matches` | List matches |
| POST | `/api/matches` | Create match |
| GET | `/api/matches/{id}` | Get state |
| POST | `/api/matches/{id}/actions` | Perform action |

> 📚 **Full API docs:** See [docs/API.md](docs/API.md)

---

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

> 📚 **Guidelines:** See [CONTRIBUTING.md](CONTRIBUTING.md)

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

<div align="center">

**Made with ❤️ for TCG fans**

[⬆ Back to Top](#-tcg-game)

</div>
