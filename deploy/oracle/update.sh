#!/usr/bin/env bash
# Publish new changes after you push to GitHub:  bash deploy/oracle/update.sh
set -euo pipefail
cd /var/www/uniguide
BRANCH=$(git rev-parse --abbrev-ref HEAD)
git pull origin "$BRANCH"
composer install --no-dev --optimize-autoloader --no-interaction
npm ci --no-audit --no-fund && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
AI-Services/.venv/bin/pip install -r AI-Services/requirements.txt
sudo chmod -R ug+rwX storage bootstrap/cache database
sudo systemctl restart php8.3-fpm uniguide-ai
echo "Updated."
