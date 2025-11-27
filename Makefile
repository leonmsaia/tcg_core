# TCG Game Makefile
# Usage: make <command>

.PHONY: help up down restart logs setup reset migrate seed test backend-shell frontend-shell db-shell

# Default target
help:
	@echo "TCG Game - Available Commands:"
	@echo ""
	@echo "  make up          - Start all containers"
	@echo "  make down        - Stop all containers"
	@echo "  make restart     - Restart all containers"
	@echo "  make logs        - View container logs"
	@echo "  make setup       - Initial project setup"
	@echo "  make reset       - Reset database and reseed"
	@echo "  make migrate     - Run database migrations"
	@echo "  make seed        - Seed the database"
	@echo "  make test        - Run backend tests"
	@echo "  make backend-shell  - Open shell in backend container"
	@echo "  make frontend-shell - Open shell in frontend container"
	@echo "  make db-shell    - Open MySQL shell"

# Docker commands
up:
	docker-compose up -d

down:
	docker-compose down

restart:
	docker-compose restart

logs:
	docker-compose logs -f

# Setup commands
setup:
	docker-compose up -d
	sleep 10
	docker-compose exec backend composer install
	docker-compose exec backend cp -n .env.example .env || true
	docker-compose exec backend php artisan key:generate
	docker-compose exec backend php artisan migrate
	docker-compose exec backend php artisan db:seed
	@echo "Setup complete! Frontend: http://localhost:5173 | API: http://localhost:8080"

reset:
	docker-compose exec backend php artisan migrate:fresh --seed

# Database commands
migrate:
	docker-compose exec backend php artisan migrate

seed:
	docker-compose exec backend php artisan db:seed

# Testing
test:
	docker-compose exec backend php artisan test

# Shell access
backend-shell:
	docker-compose exec backend bash

frontend-shell:
	docker-compose exec frontend sh

db-shell:
	docker-compose exec db mysql -u tcg_user -ptcg_password tcg

