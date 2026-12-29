# 1. Imagen base: PHP con la versión que usas localmente (Laravel necesita 8.2 o más)
FROM php:8.2-cli

# 2. Instala herramientas del sistema y el driver para PostgreSQL
RUN apt-get update && apt-get install -y libpq-dev unzip git \
    && docker-php-ext-install pdo_pgsql

# 3. Copia Composer desde su imagen oficial
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 4. Carpeta de trabajo dentro del contenedor
WORKDIR /app

# 5. Copia tu proyecto y instala las dependencias de producción
COPY . .
RUN composer install --no-dev --optimize-autoloader

# 6. Comando que se ejecuta al iniciar: migra y arranca el servidor
# Render asigna el puerto en la variable PORT
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-10000}