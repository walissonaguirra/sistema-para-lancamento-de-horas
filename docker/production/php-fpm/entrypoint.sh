#!/bin/sh
set -e

if [ ! "$(ls -A /var/www/storage)" ]; then
  echo "[entrypoint] Inicializando o storage..."
  cp -R /var/www/storage-init/. /var/www/storage
  chown -R www-data:www-data /var/www/storage
fi

if [ -d /var/www/storage-init ]; then
  rm -rf /var/www/storage-init
fi

echo "[entrypoint] Aguardando o banco de dados ficar disponível..."
DB_HOST_VALUE=${DB_HOST:-db}
DB_PORT_VALUE=${DB_PORT:-5432}
ATTEMPTS=0
until php -r "exit(@fsockopen('${DB_HOST_VALUE}', ${DB_PORT_VALUE}) ? 0 : 1);" 2>/dev/null; do
    ATTEMPTS=$((ATTEMPTS + 1))
    if [ ${ATTEMPTS} -ge 30 ]; then
        echo "[entrypoint] Banco indisponível em ${DB_HOST_VALUE}:${DB_PORT_VALUE} após 30 tentativas, abortando."
        exit 1
    fi
    echo "[entrypoint] Banco ainda indisponível em ${DB_HOST_VALUE}:${DB_PORT_VALUE}, tentando novamente em 2s..."
    sleep 2
done

echo "[entrypoint] Executando as migrações..."
gosu www-data php artisan migrate --force

if [ -f /var/www/database/seeders/AdministradorSeeder.php ]; then
    echo "[entrypoint] Criando o administrador padrão..."
    gosu www-data php artisan db:seed --class=AdministradorSeeder --force
else
    echo "[entrypoint] AdministradorSeeder não encontrado, pulando seed do administrador."
fi

echo "[entrypoint] Gerando cache..."
gosu www-data php artisan config:cache
gosu www-data php artisan route:cache
gosu www-data php artisan view:cache
gosu www-data php artisan event:cache

exec "$@"
