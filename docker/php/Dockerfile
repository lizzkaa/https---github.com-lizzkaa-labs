FROM php:8.2-fpm

# Установка расширений
RUN apt-get update && \
    apt-get install -y --no-install-recommends \
        libpng-dev libjpeg-dev libfreetype-dev libzip-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql mysqli zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# 🔥 Отключаем opcache для разработки
RUN { \
        echo 'opcache.enable=0'; \
        echo 'opcache.enable_cli=0'; \
    } > /usr/local/etc/php/conf.d/docker-php-ext-opcache.ini