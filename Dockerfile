FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

# Enable production PHP settings and required extensions
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions mbstring fileinfo opcache \
    && printf "upload_max_filesize = 6M\npost_max_size = 8M\n" > /usr/local/etc/php/conf.d/invisiline.ini

# Copy Caddy config and project files
COPY Caddyfile /etc/caddy/Caddyfile
COPY . /app

# Ensure runtime storage directories exist and are writable (ephemeral on Vercel)
RUN mkdir -p /app/storage/sessions /app/storage/leads /app/storage/uploads \
    && chmod -R 775 /app/storage

ENV PORT=80
EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
