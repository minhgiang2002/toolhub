FROM php:8.2-fpm

RUN apt-get update && apt-get install -y zip unzip git curl libzip-dev libpng-dev \
    && docker-php-ext-install pdo_mysql zip

WORKDIR /var/www/html

COPY . .

CMD ["php-fpm"]
