FROM php:8

COPY composer.json /var/www/
COPY Handler.php /var/www/

# Set working directory
WORKDIR /var/www

# Install dependencies
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    locales \
    zip \
    jpegoptim optipng pngquant gifsicle \
    vim \
    unzip \
    git \
    curl

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer --version=2.4.0

# Add user for laravel application
RUN groupadd -g 1000 www
RUN useradd -u 1000 -ms /bin/bash -g www www

# Copy existing application directory contents
COPY . /var/www
COPY ./Handler.php /var/www/vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php

# Copy existing application directory permissions
COPY --chown=www:www . /var/www

# Instalacion de laravel, dependencia de decidir y final setup
RUN mkdir /var/www/vendor/decidir2
RUN composer global require laravel/installer
RUN composer install
RUN composer lnx-final-setup

# Expose port 9002 and start php-fpm server
RUN export SERVER_PORT=9002
EXPOSE 9002
CMD ["php", "artisan", "serve", "--host", "0.0.0.0", "--port", "9002"]
