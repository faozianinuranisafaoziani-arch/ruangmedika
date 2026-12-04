FROM php:8.2-apache

# Install ekstensi PostgreSQL dan dependensinya
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql

# Aktifkan mod_rewrite Apache
RUN a2enmod rewrite

# Berikan izin akses penuh ke direktori web root Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Konfigurasi Apache agar mendengarkan port 8080 untuk Railway
RUN sed -i 's/80/8080/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf
EXPOSE 8080