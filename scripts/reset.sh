#!/bin/bash
# TCG Game Reset Script - Resets database and reseeds

set -e

echo "🔄 TCG Game Reset Script"
echo "========================"

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo -e "${YELLOW}Refreshing database migrations...${NC}"
docker-compose exec -T backend php artisan migrate:fresh --force

echo -e "${YELLOW}Seeding database...${NC}"
docker-compose exec -T backend php artisan db:seed --force

echo -e "${GREEN}✅ Database reset complete!${NC}"

