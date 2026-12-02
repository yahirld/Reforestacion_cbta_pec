FROM dunglas/frankenphp:1-php8.3-alpine

# 1. Instalar extensiones de PHP para Laravel
RUN install-php-extensions pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd zip intl opcache

# 2. Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Copiar proyecto e instalar dependencias
WORKDIR /app
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

# 4. Indicar a FrankenPHP que sirva la carpeta public en el puerto 8080
ENV SERVER_NAME=:8080
ENV FRANKENPHP_CONFIG="worker ./public/index.php"

EXPOSE 8080

# 5. Cachear rutas/config y arrancar el servidor
CMD sh -c "php artisan config:cache && php artisan route:cache && php artisan view:cache && frankenphp php-server --root /app/public --listen :8080"
