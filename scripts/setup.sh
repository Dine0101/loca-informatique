#!/usr/bin/env bash
# Usage : ./scripts/setup.sh   (depuis la racine de ce dossier ; requiert PHP>=8.2, Composer, Node>=20, MySQL)
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
APP="$ROOT/app"

composer create-project laravel/laravel "$APP"
cp -R "$ROOT/overlay/." "$APP/"
cd "$APP"

# Sanctum + routes API (écrase ensuite routes/api.php par la nôtre)
php artisan install:api --no-interaction
cp "$ROOT/overlay/routes/api.php" routes/api.php

sed -i 's/^DB_CONNECTION=.*/DB_CONNECTION=mysql/; s/^# *DB_HOST=.*/DB_HOST=127.0.0.1/; s/^# *DB_PORT=.*/DB_PORT=3306/; s/^# *DB_DATABASE=.*/DB_DATABASE=loc_informatique/; s/^# *DB_USERNAME=.*/DB_USERNAME=root/; s/^# *DB_PASSWORD=.*/DB_PASSWORD=/' .env
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS loc_informatique CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# L'utilisateur doit pouvoir recevoir role/phone et des jetons API
grep -q "HasApiTokens" app/Models/User.php || echo "⚠ Ajoutez 'use Laravel\\Sanctum\\HasApiTokens;' + 'HasApiTokens' dans app/Models/User.php"
sed -i "s/protected \$fillable = \[/protected \$fillable = [\n        'role', 'phone',/" app/Models/User.php || true

rm -f tests/Feature/ExampleTest.php
npm install
php artisan storage:link
php artisan migrate --seed
php artisan test
echo "OK → terminal 1 : php artisan serve | terminal 2 : npm run dev | http://127.0.0.1:8000"
