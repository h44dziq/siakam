#!/bin/sh

set -eu

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY belum diisi. Jalankan 'php artisan key:generate --show' lalu simpan hasilnya sebagai variabel APP_KEY." >&2
    exit 1
fi

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache /var/lib/nginx

php artisan storage:link --force >/dev/null 2>&1 || true

# Database bisa telat siap beberapa detik setelah container MySQL menyala.
attempt=1
max_attempts=15
until php artisan migrate --force; do
    if [ "$attempt" -ge "$max_attempts" ]; then
        echo "Database tidak dapat dihubungi setelah ${max_attempts} percobaan." >&2
        exit 1
    fi

    echo "Menunggu database (${attempt}/${max_attempts})..."
    attempt=$((attempt + 1))
    sleep 3
done

# Isi data demo sekali saja: set SEED_DEMO_DATA=true pada deploy pertama,
# lalu ubah kembali menjadi false (atau hapus variabelnya).
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    php artisan db:seed --force
fi

php artisan config:cache
php artisan view:cache

sed "s/__PORT__/${PORT:-8080}/g" \
    /etc/nginx/nginx.conf.template > /etc/nginx/nginx.conf

php-fpm -D
exec nginx -g 'daemon off;'
