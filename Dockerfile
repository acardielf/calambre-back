FROM php:8.5-fpm

ARG user=laravel
ARG uid=1000

RUN apt-get update && apt-get install -y --no-install-recommends \
    libicu-dev \
    libzip-dev \
    libgd-dev \
    libonig-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    curl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd --with-external-gd \
    && docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql \
    && docker-php-ext-install \
        pdo \
        pdo_pgsql \
        bcmath \
        mbstring \
        pcntl \
        intl \
        zip \
        exif \
        gd

RUN pecl install redis xdebug \
    && docker-php-ext-enable redis xdebug

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupadd --force -g $uid $user \
    && useradd --no-log-init -G www-data -u $uid -g $uid -d /home/$user -m $user

WORKDIR /var/www/

USER $user
