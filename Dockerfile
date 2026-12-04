FROM php:8.2-apache
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql
RUN a2enmod rewrite

# Ubah DocumentRoot Apache ke direktori utama proyek (jika file index.php ada di root folder)
RUN sed -i 's|/var/www/html|/var/www/html|g' /etc/apache2/sites-available/000-default.conf

# Ubah port default Apache ke 8080 untuk Railway
RUN sed -i 's/80/8080/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf
EXPOSE 8080