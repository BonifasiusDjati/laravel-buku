#!/bin/sh
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

grep -vE '^#? *DB_(CONNECTION|HOST|PORT|DATABASE|USERNAME|PASSWORD)=' .env > .env.tmp && mv .env.tmp .env
cat <<EOF >> .env

DB_CONNECTION=${DB_CONNECTION:-pgsql}
DB_HOST=${DB_HOST:-db-postgres}
DB_PORT=${DB_PORT:-5432}
DB_DATABASE=${DB_DATABASE:-belajar}
DB_USERNAME=${DB_USERNAME:-postgres}
DB_PASSWORD=${DB_PASSWORD:-belajar}
EOF

if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

echo "Menunggu PostgreSQL siap..."
until php -r "new PDO('pgsql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" 2>/dev/null; do
    sleep 2
done

php artisan config:clear
php artisan migrate --force
exec php artisan serve --host=0.0.0.0 --port=8000