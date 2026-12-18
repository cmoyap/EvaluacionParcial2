FROM php:8.4-apache

# Extensión de PostgreSQL para PDO
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# El código del proyecto se monta en /var/www/html desde docker-compose.yml
