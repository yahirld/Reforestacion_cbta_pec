# Usamos PHP 8.3 con FPM sobre Alpine para mantener la imagen ligera
FROM php:8.3-fpm-alpine

# 1. Instalar dependencias del sistema, Nginx, Supervisor y extensiones de PHP para Laravel
RUN apk add --no-cache \
    nginx \
    supervisor \
    git \
    curl \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    oniguruma-dev \
    icu-dev \
    postgresql-dev \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd zip intl opcache

# 2. Instalar Composer directamente desde la imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Establecer el directorio de trabajo y copiar el proyecto
WORKDIR /var/www/html
COPY . .

# 4. Instalar dependencias de Laravel (optimizado para producción)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 5. Asignar permisos correctos para el servidor web
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 6. Configurar Nginx directamente en el Dockerfile (Render usa el puerto 8080 por defecto)
RUN mkdir -p /run/nginx && \
    echo 'server { \
        listen 8080; \
        server_name _; \
        root /var/www/html/public; \
        index index.php index.html; \
        location / { \
            try_files $uri $uri/ /index.php?$query_string; \
        } \
        location ~ \.php$ { \
            fastcgi_pass 127.0.0.1:9000; \
            fastcgi_index index.php; \
            fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_filename; \
            include fastcgi_params; \
        } \
        location ~ /\.(?!well-known).* { \
            deny all; \
        } \
    }' > /etc/nginx/http.d/default.conf

# 7. Configurar Supervisor para ejecutar Nginx y PHP-FPM al mismo tiempo
RUN echo '[supervisord] \
nodaemon=true \
user=root \
[program:php-fpm] \
command=/usr/local/sbin/php-fpm -F \
autostart=true \
autorestart=true \
[program:nginx] \
command=/usr/sbin/nginx -g "daemon off;" \
autostart=true \
autorestart=true' > /etc/supervisord.conf

# Exponer el puerto de Nginx
EXPOSE 8080

# 8. Comando de inicio: optimiza Laravel en tiempo de ejecución y arranca los servicios
CMD sh -c "php artisan config:cache && php artisan route:cache && php artisan view:cache && /usr/bin/supervisord -c /etc/supervisord.conf"
