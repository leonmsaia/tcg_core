#!/bin/bash
# TCG Game Setup Script

set -e

echo "🎮 TCG Game Setup Script"
echo "========================"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo -e "${RED}Error: Docker is not running. Please start Docker first.${NC}"
    exit 1
fi

echo -e "${YELLOW}Starting Docker containers...${NC}"
docker-compose up -d

echo -e "${YELLOW}Waiting for MySQL to be ready...${NC}"
sleep 10

echo -e "${YELLOW}Installing Composer dependencies...${NC}"
docker-compose exec -T backend composer install --no-interaction

echo -e "${YELLOW}Copying environment file...${NC}"
docker-compose exec -T backend cp -n .env.example .env 2>/dev/null || true

echo -e "${YELLOW}Generating application key...${NC}"
docker-compose exec -T backend php artisan key:generate --force

echo -e "${YELLOW}Running database migrations...${NC}"
docker-compose exec -T backend php artisan migrate --force

echo -e "${YELLOW}Seeding database...${NC}"
docker-compose exec -T backend php artisan db:seed --force

echo -e "${GREEN}✅ Setup complete!${NC}"
echo ""
echo "Access the application:"
echo "  - Frontend: http://localhost:5173"
echo "  - Backend API: http://localhost:8080/api"
echo ""
echo "Demo credentials:"
echo "  - Email: demo@tcg.game"
echo "  - Password: password"

