FROM php:8.2-apache

# Install ekstensi PostgreSQL dan dependensinya
RUN apt-get update && apt-get install -y \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql

# Aktifkan modul mod_rewrite Apache
RUN a2enmod rewrite

# Salin seluruh isi proyek lokal ke folder web root Apache
COPY . /var/www/html/

# Konfigurasi VirtualHost dan izin akses
RUN echo '<VirtualHost *:8080>\n\
    DocumentRoot /var/www/html\n\
    DirectoryIndex login.php index.php\n\
    <Directory /var/www/html>\n\
        Options -Indexes +FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Ubah port default Apache ke 8080 untuk Railway
RUN sed -i 's/80/8080/g' /etc/apache2/ports.conf

EXPOSE 8080