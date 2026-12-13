#!/usr/bin/env bash
# =============================================================================
# UniGuide — one-time setup on an Oracle Cloud Ubuntu 24.04 (Arm) server.
#
# Usage (on the server):
#   bash setup.sh https://github.com/<you>/UniGuide.git <branch>
#
# Installs: Nginx, PHP 8.3, Composer, Node 22, Python + the AI service, Ollama,
# then installs UniGuide in /var/www/uniguide and starts everything.
# Safe to run again: it skips what is already done.
# =============================================================================
set -euo pipefail

REPO_URL="${1:?Give the GitHub URL of your repo, e.g. https://github.com/you/UniGuide.git}"
BRANCH="${2:-main}"
APP_DIR=/var/www/uniguide
PHP_VER=8.3

step() { echo; echo "=== $* ==="; }

step "1/9 System packages"
sudo apt-get update -y
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y \
  nginx git unzip curl sqlite3 python3-venv python3-pip netfilter-persistent \
  php${PHP_VER}-fpm php${PHP_VER}-cli php${PHP_VER}-sqlite3 php${PHP_VER}-mbstring php${PHP_VER}-xml \
  php${PHP_VER}-curl php${PHP_VER}-zip php${PHP_VER}-intl php${PHP_VER}-bcmath php${PHP_VER}-gd composer

if ! command -v node >/dev/null || [ "$(node -v | cut -d. -f1 | tr -d v)" -lt 22 ]; then
  step "Installing Node 22 (needed to build the CSS/JS)"
  curl -fsSL https://deb.nodesource.com/setup_22.x | sudo -E bash -
  sudo apt-get install -y nodejs
fi

step "2/9 Getting the code"
if [ -d "$APP_DIR/.git" ]; then
  git -C "$APP_DIR" fetch origin && git -C "$APP_DIR" checkout "$BRANCH" && git -C "$APP_DIR" pull origin "$BRANCH"
else
  sudo git clone --branch "$BRANCH" "$REPO_URL" "$APP_DIR"
fi
sudo chown -R "$USER":www-data "$APP_DIR"
cd "$APP_DIR"

step "3/9 PHP and JS dependencies"
composer install --no-dev --optimize-autoloader --no-interaction
npm ci --no-audit --no-fund
npm run build

step "4/9 Environment file (.env)"
PUBLIC_IP=$(curl -s https://ifconfig.me || echo "localhost")
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi
set_env() { # set_env KEY VALUE  (adds the line if missing)
  if grep -q "^$1=" .env; then sed -i "s|^$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi
}
set_env APP_ENV production
set_env APP_DEBUG false
set_env APP_URL "http://$PUBLIC_IP"
set_env LOG_LEVEL warning
set_env DB_CONNECTION sqlite
set_env DB_DATABASE "$APP_DIR/database/database.sqlite"
set_env AI_PREDICT_URL http://127.0.0.1:8002/predict
set_env AI_CHATBOT_URL http://127.0.0.1:8002/chatbot
set_env AI_TIMEOUT 60

step "5/9 Database"
FIRST_RUN=0
[ -f database/database.sqlite ] || { touch database/database.sqlite; FIRST_RUN=1; }
php artisan migrate --force
if [ "$FIRST_RUN" = 1 ]; then
  php artisan db:seed --force   # universities, colleges, majors, scholarships
fi
php artisan config:cache && php artisan route:cache && php artisan view:cache

step "6/9 File permissions"
mkdir -p public/Videos/uploads public/images/uploads
sudo chown -R "$USER":www-data storage bootstrap/cache database public/Videos/uploads public/images/uploads
sudo chmod -R ug+rwX storage bootstrap/cache database public/Videos/uploads public/images/uploads
# New files keep the www-data group, so the website can always write logs/cache/uploads.
sudo find storage bootstrap/cache database public/Videos/uploads public/images/uploads -type d -exec chmod g+s {} +

step "7/9 Nginx + PHP (100 MB uploads for videos)"
sudo tee /etc/php/${PHP_VER}/fpm/conf.d/99-uniguide.ini >/dev/null <<INI
upload_max_filesize = 100M
post_max_size = 110M
memory_limit = 256M
INI
sudo cp deploy/oracle/nginx-uniguide.conf /etc/nginx/sites-available/uniguide
sudo ln -sf /etc/nginx/sites-available/uniguide /etc/nginx/sites-enabled/uniguide
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl restart php${PHP_VER}-fpm nginx

step "8/9 AI service (quiz + chatbot) and Ollama"
python3 -m venv AI-Services/.venv
AI-Services/.venv/bin/pip install --upgrade pip
AI-Services/.venv/bin/pip install -r AI-Services/requirements.txt
sudo cp deploy/oracle/uniguide-ai.service /etc/systemd/system/uniguide-ai.service
sudo sed -i "s|__USER__|$USER|" /etc/systemd/system/uniguide-ai.service
sudo systemctl daemon-reload
sudo systemctl enable --now uniguide-ai
sudo systemctl restart uniguide-ai

if ! command -v ollama >/dev/null; then
  curl -fsSL https://ollama.com/install.sh | sh
fi
sudo systemctl enable --now ollama
ollama pull llama3.2

step "9/9 Opening ports 80/443 in the server firewall"
# Oracle's Ubuntu images block everything except SSH in iptables by default.
for PORT in 80 443; do
  sudo iptables -C INPUT -p tcp --dport $PORT -m state --state NEW -j ACCEPT 2>/dev/null \
    || sudo iptables -I INPUT 6 -p tcp --dport $PORT -m state --state NEW -j ACCEPT
done
sudo netfilter-persistent save

echo
echo "============================================================"
echo " UniGuide is running at:  http://$PUBLIC_IP"
echo
echo " Next: create your admin account:"
echo "   cd $APP_DIR && php artisan uniguide:make-admin you@example.com"
echo "============================================================"
