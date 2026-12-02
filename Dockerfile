FROM dunglas/frankenphp:1-php8.3-alpine

# 1. Eliminar restricción setcap que bloquea Render e instalar extensiones
RUN apk add --no-cache libcap \
    && setcap -r /usr/local/bin/frankenphp \
    && install-php-extensions pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd zip intl opcache

# 2. Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Copiar proyecto e instalar dependencias
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

# 4. Configurar puerto 8080 para Render
ENV SERVER_NAME=:8080
EXPOSE 8080

# 5. Cachear configuración y arrancar FrankenPHP
CMD sh -c "php artisan config:cache && php artisan route:cache && frankenphp php-server --root /app/public --listen :8080"
