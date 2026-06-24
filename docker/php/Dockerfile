FROM php:8.4-fpm

RUN apt-get update && \
  apt-get install -y \
  curl \
  git \
  gnupg \
  unzip

RUN apt-get update && apt-get install -y \
        libzip-dev \
        libfreetype6-dev \
        libpq-dev \
        g++ \
        libicu-dev \
        libxml2-dev \
        libssl-dev \
        libcurl4-openssl-dev \
        libonig-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install intl \
    && docker-php-ext-install zip \
    && docker-php-ext-install pdo_mysql \
    && docker-php-ext-install pdo_pgsql \
    && docker-php-ext-install soap \
    && apt-get purge --auto-remove -y g++ \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install opcache \
    && docker-php-ext-install bcmath

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN mkdir -p /var/www/.composer/cache \
 && chown -R 1000:1000 /var/www/.composer

WORKDIR /var/www
