FROM php:8.5-apache

# Dépendances système
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libssl-dev \
    && docker-php-ext-install -j$(nproc) \
        intl \
        pdo_mysql \
        zip \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Configuration Apache : dossier public de Symfony
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!<Directory /var/www/>!<Directory /var/www/html/public>!' /etc/apache2/apache2.conf \
    && sed -ri '/<Directory \/var\/www\/html\/public>/a\    FallbackResource /index.php' /etc/apache2/apache2.conf



# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

EXPOSE 80

