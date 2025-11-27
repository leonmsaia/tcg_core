# 📦 Installation Guide

Step-by-step installation instructions for TCG Game.

---

## Table of Contents

1. [Requirements](#requirements)
2. [Quick Install](#quick-install)
3. [Manual Installation](#manual-installation)
4. [Configuration](#configuration)
5. [Verification](#verification)
6. [Troubleshooting](#troubleshooting)

---

## Requirements

### System Requirements

| Component | Minimum | Recommended |
|-----------|---------|-------------|
| CPU | 2 cores | 4 cores |
| RAM | 4 GB | 8 GB |
| Disk | 5 GB | 10 GB |

### Software Requirements

| Software | Version | Required |
|----------|---------|----------|
| Docker | 20.x+ | ✅ Yes |
| Docker Compose | 2.x+ | ✅ Yes |
| Git | 2.x+ | ✅ Yes |
| Make | any | ❌ Optional |

### Port Requirements

Ensure these ports are available:

| Port | Service |
|------|---------|
| 5173 | Frontend (Vite) |
| 8080 | Backend (Nginx) |
| 3306 | MySQL |

---

## Quick Install

The fastest way to get started:

```bash
# Clone repository
git clone <repository-url>
cd tcg-game

# Run setup script (Linux/Mac)
chmod +x scripts/setup.sh
./scripts/setup.sh

# OR use Make
make setup
```

The setup script will:
1. Start Docker containers
2. Install PHP dependencies
3. Generate application key
4. Run database migrations
5. Seed demo data

---

## Manual Installation

### Step 1: Clone Repository

```bash
git clone <repository-url>
cd tcg-game
```

### Step 2: Start Docker Containers

```bash
docker-compose up -d
```

Wait for containers to be healthy:

```bash
docker-compose ps
```

Expected output:
```
NAME          STATUS
tcg_backend   Up
tcg_nginx     Up
tcg_frontend  Up
tcg_db        Up
```

### Step 3: Install PHP Dependencies

```bash
docker-compose exec backend composer install
```

### Step 4: Configure Environment

```bash
# Copy environment file
docker-compose exec backend cp .env.example .env

# Generate application key
docker-compose exec backend php artisan key:generate
```

### Step 5: Initialize Database

Wait for MySQL to be ready (about 30 seconds), then:

```bash
# Run migrations
docker-compose exec backend php artisan migrate

# Seed demo data
docker-compose exec backend php artisan db:seed
```

### Step 6: Verify Installation

Open in browser:
- Frontend: http://localhost:5173
- API: http://localhost:8080/api

---

## Configuration

### Backend Environment

Edit `backend/.env`:

```env
# Application
APP_NAME="TCG Game"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080

# Database
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=tcg
DB_USERNAME=tcg_user
DB_PASSWORD=tcg_password

# Sanctum
SANCTUM_STATEFUL_DOMAINS=localhost:5173
```

### Frontend Environment

Create `frontend/.env.local`:

```env
VITE_API_BASE_URL=http://localhost:8080/api
```

### Docker Configuration

Edit `docker-compose.yml` for custom ports:

```yaml
services:
  nginx:
    ports:
      - "8080:80"  # Change 8080 to desired port
      
  frontend:
    ports:
      - "5173:5173"  # Change 5173 to desired port
      
  db:
    ports:
      - "3306:3306"  # Change first 3306 to desired port
```

---

## Verification

### Check Services

```bash
# All containers running?
docker-compose ps

# Check logs
docker-compose logs backend
docker-compose logs frontend
```

### Test API

```bash
# Health check
curl http://localhost:8080/api

# Expected response:
# {"name":"TCG Game API","version":"1.0.0","status":"running"}
```

### Test Database

```bash
docker-compose exec backend php artisan tinker

# In tinker:
>>> App\Models\User::count()
# Should return: 3

>>> App\Models\Card::count()
# Should return: 20
```

### Test Login

```bash
curl -X POST http://localhost:8080/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"demo@tcg.game","password":"password"}'
```

---

## Troubleshooting

### Container Issues

**Containers won't start:**
```bash
# Check for port conflicts
netstat -tulpn | grep -E '(5173|8080|3306)'

# Restart with fresh state
docker-compose down -v
docker-compose up -d
```

**Backend errors:**
```bash
# Clear Laravel cache
docker-compose exec backend php artisan cache:clear
docker-compose exec backend php artisan config:clear
```

### Database Issues

**Connection refused:**
```bash
# Wait for MySQL to initialize (30-60 seconds)
docker-compose logs db

# Check MySQL is accepting connections
docker-compose exec db mysql -u tcg_user -ptcg_password -e "SELECT 1"
```

**Migration errors:**
```bash
# Reset database
docker-compose exec backend php artisan migrate:fresh --seed
```

### Permission Issues

**Storage permission denied:**
```bash
docker-compose exec backend chmod -R 777 storage bootstrap/cache
```

### Frontend Issues

**npm install fails:**
```bash
# Remove node_modules volume
docker-compose down
docker volume rm tcg-game_frontend_node_modules
docker-compose up -d
```

**Can't connect to API:**
- Check CORS settings in `backend/config/cors.php`
- Verify `VITE_API_BASE_URL` is correct
- Check browser console for errors

### Common Error Messages

| Error | Solution |
|-------|----------|
| "No application encryption key" | Run `php artisan key:generate` |
| "SQLSTATE[HY000] [2002]" | Wait for MySQL, check DB_HOST |
| "Class not found" | Run `composer install` |
| "CORS error" | Check cors.php allowed_origins |

---

## Uninstallation

To completely remove the installation:

```bash
# Stop and remove containers
docker-compose down

# Remove volumes (deletes database!)
docker-compose down -v

# Remove images
docker rmi tcg_backend tcg_nginx

# Remove project folder
cd ..
rm -rf tcg-game
```

---

## Next Steps

After installation:

1. **Login** at http://localhost:5173 with demo credentials
2. **Explore** the Main Menu
3. **Start a match** against the AI
4. **Read** the [Game Rules](GAME_RULES.md)
5. **Check** the [API Documentation](API.md)

---

*Last updated: 2024*

