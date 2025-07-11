# === Base image
FROM ubuntu:24.04 AS base
RUN apt-get update && apt-get install -y \
    php8.3 \
    $(apt-cache search php8.3- \
    | awk '{print $1}' \
    | grep -vE \
    'php8.3-apcu|php8.3-yac|php8.3-gmagick|php8.3-imagick|php8.3-ds|php8.3-sass|php8.3-psr')

# === Build stage
FROM base AS build
RUN apt-get update && apt-get install -y \
    curl \
    composer
RUN curl -fsSL "https://raw.githubusercontent.com/tj/n/master/bin/n" \
    | bash -s install 22
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --prefer-dist \
    && npm install \
    && npm run build \
    && php artisan config:clear \
    && php artisan cache:clear \
    && php artisan key:generate

# === Deploy stage
FROM base AS deploy
RUN apt-get update && apt-get install -y \
    apache2 \
    php8.3-fpm \
    libapache2-mod-fcgid \
    libapache2-mod-php8.3
RUN a2enmod rewrite proxy proxy_fcgi setenvif headers expires deflate fcgid
RUN a2enconf php8.3-fpm
RUN service php8.3-fpm start
RUN service php8.3-fpm restart
RUN service apache2 start
RUN service apache2 restart
WORKDIR /var/www/html
COPY ./deploy/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY --from=build --chown=www-data:www-data /var/www/html /var/www/html
RUN chmod -v -R 775 /var/www/html/storage
RUN chmod -v -R 775 /var/www/html/bootstrap/cache
COPY ./deploy/docker-entrypoint.sh /docker-entrypoint.sh
RUN chmod +x /docker-entrypoint.sh
EXPOSE 80
ENTRYPOINT ["/docker-entrypoint.sh"]
