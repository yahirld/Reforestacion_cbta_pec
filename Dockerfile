# Imagen base oficial de PHP 8.3 FPM en Alpine Linux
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

# 2. Instalar Composer desde su imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 3. Establecer directorio de trabajo y copiar los archivos del proyecto
WORKDIR /var/www/html
COPY . .

# 4. Instalar dependencias de PHP optimizadas para producción
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 5. Asignar permisos necesarios a las carpetas de almacenamiento y caché de Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# 6. Configurar Nginx completo en /etc/nginx/nginx.conf escuchando en 0.0.0.0:8080
RUN mkdir -p /run/nginx /var/log/nginx && \
    printf "user www-data;\n\
worker_processes auto;\n\
pid /run/nginx/nginx.pid;\n\
error_log /dev/stderr warn;\n\
\n\
events {\n\
    worker_connections 1024;\n\
}\n\
\n\
http {\n\
    include /etc/nginx/mime.types;\n\
    default_type application/octet-stream;\n\
    access_log /dev/stdout;\n\
    sendfile on;\n\
    keepalive_timeout 65;\n\
\n\
    server {\n\
        listen 0.0.0.0:8080;\n\
        server_name _;\n\
        root /var/www/html/public;\n\
        index index.php index.html;\n\
\n\
        location / {\n\
            try_files \$uri \$uri/ /index.php?\$query_string;\n\
        }\n\
\n\
        location ~ \.php\$ {\n\
            fastcgi_pass 127.0.0.1:9000;\n\
            fastcgi_index index.php;\n\
            fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_filename;\n\
            include fastcgi_params;\n\
        }\n\
\n\
        location ~ /\.(?!well-known).* {\n\
            deny all;\n\
        }\n\
    }\n\
}\n" > /etc/nginx/nginx.conf

# 7. Configurar Supervisor para ejecutar PHP-FPM y Nginx simultáneamente
RUN printf "[supervisord]\n\
nodaemon=true\n\
user=root\n\
\n\
[program:php-fpm]\n\
command=/usr/local/sbin/php-fpm -F\n\
autostart=true\n\
autorestart=true\n\
\n\
[program:nginx]\n\
command=/usr/sbin/nginx -g \"daemon off;\"\n\
autostart=true\n\
autorestart=true\n" > /etc/supervisord.conf

# 8. Exponer el puerto configurado
EXPOSE 8080

# 9. Cachear configuración de Laravel al arrancar e iniciar Supervisor
CMD sh -c "php artisan config:cache && php artisan route:cache && php artisan view:cache && /usr/bin/supervisord -c /etc/supervisord.conf"
