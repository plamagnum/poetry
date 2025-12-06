FROM php:8.2-fpm

# Встановлення розширень PHP
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Встановлення додаткових утиліт
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Налаштування робочої директорії
WORKDIR /var/www/html

# Налаштування прав доступу
RUN chown -R www-data:www-data /var/www/html

EXPOSE 9000

CMD ["php-fpm"]