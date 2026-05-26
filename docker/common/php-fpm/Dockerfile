FROM php:8.4-fpm AS builder

RUN apt-get update && apt-get install -y --no-install-recommends \
    curl unzip libonig-dev libssl-dev libxml2-dev libcurl4-openssl-dev libicu-dev libzip-dev libpq-dev \
    && docker-php-ext-install -j$(nproc) pdo_pgsql opcache intl zip bcmath \
    && apt-get autoremove -y && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . /var/www

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress --prefer-dist

FROM php:8.4-fpm AS production

# libfcgi-bin e procps são necessários para php-fpm healthcheck
RUN apt-get update && apt-get install -y --no-install-recommends \
    libicu-dev libzip-dev libpq5 libfcgi-bin procps gosu \
    && apt-get autoremove -y && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

COPY ./docker/production/php-fpm/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

COPY ./storage /var/www/storage-init

COPY --from=builder /usr/local/lib/php/extensions/ /usr/local/lib/php/extensions/
COPY --from=builder /usr/local/etc/php/conf.d/ /usr/local/etc/php/conf.d/
COPY --from=builder /usr/local/bin/docker-php-ext-* /usr/local/bin/

RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY ./docker/production/php-fpm/conf.d/php.ini $PHP_INI_DIR/conf.d/99-app.ini
COPY ./docker/production/php-fpm/conf.d/opcache.ini $PHP_INI_DIR/conf.d/98-opcache.ini

# Habilita a status page do php-fpm
RUN echo '[www]' > /usr/local/etc/php-fpm.d/status.conf && \
    echo 'pm.status_path = /status' >> /usr/local/etc/php-fpm.d/status.conf

COPY --from=builder /var/www /var/www

WORKDIR /var/www

RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
    && find /var/www/storage /var/www/bootstrap/cache -type d -exec chmod 775 {} \; \
    && find /var/www/storage /var/www/bootstrap/cache -type f -exec chmod 664 {} \;

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

EXPOSE 9000
CMD ["php-fpm"]

FROM production AS development

USER root

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ARG UID=1000
ARG GID=1000

# =============================================================================
# Sincronização de usuário/grupo com o host
#
# Em desenvolvimento com bind mount, arquivos criados dentro do container
# precisam ter o mesmo UID/GID do usuário do host para evitar conflitos
# de permissão. Este bloco garante isso de forma idempotente.
#
# Fluxo:
#   1. Se o UID já existe na imagem base (ex: www-data com UID 1000):
#      - Reusa o usuário existente, ajustando seu UID/GID para o do host
#   2. Se o UID não existe:
#      - Cria o grupo www com o GID do host (ignora se GID já existir)
#      - Cria o usuário www com o UID/GID do host
#   3. Atualiza o pool do PHP-FPM (www.conf) para rodar com o novo usuário
#
# Argumentos esperados (via --build-arg ou compose build.args):
#   UID: ID do usuário no host (padrão: 1000)
#   GID: ID do grupo no host  (padrão: 1000)
# =============================================================================
RUN if getent passwd ${UID} > /dev/null 2>&1; then \
      usermod -u ${UID} www-data && \
      groupmod -g ${GID} www-data; \
    else \
      groupadd -g ${GID} www 2>/dev/null || true && \
      useradd -m -u ${UID} -g ${GID} -s /bin/bash www; \
    fi && \
    sed -i "s/user = www-data/user = www/g" /usr/local/etc/php-fpm.d/www.conf && \
    sed -i "s/group = www-data/group = www/g" /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www

COPY ./docker/development/php-fpm/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

COPY ./docker/development/php-fpm/conf.d/php.ini $PHP_INI_DIR/conf.d/99-app.ini
COPY ./docker/development/php-fpm/conf.d/opcache.ini $PHP_INI_DIR/conf.d/98-opcache.ini

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

EXPOSE 9000
CMD ["php-fpm"]
