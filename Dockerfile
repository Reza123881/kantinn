# Gunakan image resmi PHP dengan Apache
FROM php:8.2-apache

# Salin semua file project ke folder web Apache
COPY . /var/www/html/

# Aktifkan ekstensi PHP umum (misalnya mysqli untuk koneksi MySQL)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# (Opsional) Set folder kerja
WORKDIR /var/www/html/

# Expose port 80 untuk akses lewat browser
EXPOSE 80
