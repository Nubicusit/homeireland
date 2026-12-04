#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ] && [ -n "${RENDER_APP_SECRET:-}" ]; then
    APP_KEY=$(php -r 'echo "base64:", base64_encode(hash("sha256", getenv("RENDER_APP_SECRET"), true));')
    export APP_KEY
fi
: "${APP_KEY:?Set APP_KEY or configure the generated RENDER_APP_SECRET}"

if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
mkdir -p bootstrap/cache storage/app storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
for directory in ads Agent automobiles banner PDF properties slots videos; do
    mkdir -p "public/uploads/$directory"
done
if [ ! -f public/uploads/Agent/demo.png ]; then
    cp public/website/images/no-image.jpg public/uploads/Agent/demo.png
fi
chown -R www-data:www-data bootstrap/cache storage public/uploads

if [ "$DB_CONNECTION" = sqlite ]; then
    export DB_DATABASE="${DB_DATABASE:-$PWD/storage/app/render.sqlite}"
    mkdir -p "$(dirname "$DB_DATABASE")"
    if [ ! -e "$DB_DATABASE" ]; then
        runuser -u www-data -- touch "$DB_DATABASE"
    fi
fi

runuser -u www-data -- php artisan migrate --force --no-interaction
runuser -u www-data -- php artisan db:seed --class=AdminSeeder --force --no-interaction

if [ "${RENDER_DEMO_DATA:-false}" = true ]; then
    if [ "$DB_CONNECTION" != sqlite ]; then
        echo 'Demo data requires an isolated SQLite database.' >&2
        exit 1
    fi
    runuser -u www-data -- php artisan db:seed --class=RenderDemoSeeder --force --no-interaction
fi

exec apache2-foreground
