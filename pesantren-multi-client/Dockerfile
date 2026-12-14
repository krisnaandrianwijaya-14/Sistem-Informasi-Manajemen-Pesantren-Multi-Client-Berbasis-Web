FROM php:8.3-apache

# Install ekstensi PHP & dependensi sistem yang umum dipakai Laravel + Livewire
RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && a2enmod rewrite \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Arahkan Apache DocumentRoot ke public/ dan izinkan .htaccess
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Ambil Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Install Node.js LTS untuk build aset Vite/Tailwind
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

# Salin file dependensi dulu untuk caching layer
COPY composer.json composer.lock package*.json ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts
RUN if [ -f package-lock.json ]; then npm ci; else npm install; fi

# Salin seluruh kode aplikasi
COPY . .

# Build aset frontend & pastikan permission storage/cache aman
RUN npm run build \
    && composer dump-autoload --optimize \
    && php artisan storage:link || true \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Koyeb meneruskan trafik ke port 8080 secara default
ENV PORT=8080
RUN sed -ri -e 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf \
    && sed -ri -e 's/:80>/:${PORT}>/g' /etc/apache2/sites-available/000-default.conf

EXPOSE 8080
CMD ["apache2-foreground"]
