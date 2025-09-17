# === Base image
FROM debian:bookworm AS base
RUN apt-get update && apt-get install -y \
    php8.2 \
    $(apt-cache search php8.2- \
    | awk '{print $1}' \
    | grep -vE \
    'php8.2-apcu|php8.2-yac|php8.2-gmagick|php8.2-imagick|php8.2-ds|php8.2-sass|php8.2-psr')

# === Build stage
FROM base AS build
RUN apt-get update && apt-get install -y \
    curl \
    composer
RUN curl -fsSL "https://raw.githubusercontent.com/tj/n/master/bin/n" \
    | bash -s install 22
WORKDIR /var/www/html
# COPY ./public /var/www/html/public
COPY . .
RUN composer install --no-dev --prefer-dist \
    && npm install \
    && npm run build \
    # && php artisan config:clear \
    # && php artisan cache:clear \
    && php artisan optimize:clear \
    && php artisan storage:link \
    && php artisan key:generate

# === Deploy stage
FROM base AS deploy
RUN apt-get update && apt-get install -y \
    apache2 \
    php8.2-fpm \
    libapache2-mod-fcgid \
    libapache2-mod-php8.2
RUN a2enmod rewrite proxy proxy_fcgi setenvif headers expires deflate fcgid
RUN a2enconf php8.2-fpm
RUN service php8.2-fpm start
RUN service php8.2-fpm restart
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
