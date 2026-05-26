#!/bin/sh
set -e

USER_ID=${UID:-1000}
GROUP_ID=${GID:-1000}

if [ ! -f /var/www/.env ]; then
    echo "[entrypoint] .env não encontrado, copiando de .env.example..."
    cp /var/www/.env.example /var/www/.env
    chown ${USER_ID}:${GROUP_ID} /var/www/.env
fi

echo "[entrypoint] Corrigindo permissões em storage/ e bootstrap/cache (UID=${USER_ID} GID=${GROUP_ID})..."
chown -R ${USER_ID}:${GROUP_ID} /var/www/storage /var/www/bootstrap/cache 2>/dev/null || true
find /var/www/storage /var/www/bootstrap/cache -type d -exec chmod 775 {} \; 2>/dev/null || true
find /var/www/storage /var/www/bootstrap/cache -type f -exec chmod 664 {} \; 2>/dev/null || true

if [ ! -f /var/www/vendor/autoload.php ]; then
    echo "[entrypoint] vendor/ não encontrada, executando composer install..."
    gosu ${USER_ID}:${GROUP_ID} composer install --no-interaction --no-progress
fi

if ! grep -q "^APP_KEY=base64:" /var/www/.env; then
    echo "[entrypoint] APP_KEY não encontrada no .env, gerando a chave..."
    gosu ${USER_ID}:${GROUP_ID} php artisan key:generate --force
fi

echo "[entrypoint] Aguardando o banco de dados ficar disponível..."
DB_HOST_VALUE=$(grep -E "^DB_HOST=" /var/www/.env | cut -d'=' -f2)
DB_PORT_VALUE=$(grep -E "^DB_PORT=" /var/www/.env | cut -d'=' -f2)
DB_HOST_VALUE=${DB_HOST_VALUE:-db}
DB_PORT_VALUE=${DB_PORT_VALUE:-5432}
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

echo "[entrypoint] Limpando as configurações..."
gosu ${USER_ID}:${GROUP_ID} php artisan config:clear
gosu ${USER_ID}:${GROUP_ID} php artisan route:clear
gosu ${USER_ID}:${GROUP_ID} php artisan view:clear

echo "[entrypoint] Executando as migrações..."
gosu ${USER_ID}:${GROUP_ID} php artisan migrate --force

if [ -f /var/www/database/seeders/AdministradorSeeder.php ]; then
    echo "[entrypoint] Criando o administrador padrão..."
    gosu ${USER_ID}:${GROUP_ID} php artisan db:seed --class=AdministradorSeeder --force
else
    echo "[entrypoint] AdministradorSeeder não encontrado, pulando seed do administrador."
fi

exec "$@"
