FROM php:8.2-apache

# Instalar librerías del sistema necesarias para PostgreSQL, OpenSSL y cURL
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    libssl-dev \
    libcurl4-openssl-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql curl fileinfo \
    && rm -rf /var/lib/apt/lists/*

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Copiar todo el proyecto al directorio raíz de Apache
COPY . /var/www/html/

# Ajustar permisos de lectura para Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80