FROM php:8.3-fpm

# Pacotes do sistema que as extensões do PHP precisam
RUN apt-get update && apt-get install -y \
        git unzip libzip-dev libicu-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && rm -rf /var/lib/apt/lists/*

# Extensões do PHP usadas pelo Laravel e pela loja
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql bcmath intl zip gd opcache pcntl

# Extensão do Redis
RUN pecl install redis && docker-php-ext-enable redis

# Composer (gerenciador de pacotes do PHP)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# O usuário do container ganha o mesmo id do seu usuário no Linux,
# assim os arquivos criados pelo container continuam editáveis no PhpStorm
ARG UID=1000
ARG GID=1000
RUN groupmod -o -g ${GID} www-data && usermod -o -u ${UID} -g ${GID} www-data

ENV COMPOSER_HOME=/tmp/composer
WORKDIR /var/www
USER www-data