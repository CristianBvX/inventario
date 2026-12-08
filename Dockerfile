FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mysqli intl zip gd mbstring bcmath opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

COPY docker/railway/uploads.ini /usr/local/etc/php/conf.d/uploads.ini
COPY docker/railway/000-default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html/app

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist

COPY . .

RUN find common/config backend/config frontend/config console/config -name '*-local.php' -delete 2>/dev/null || true \
    && php init --env=Production --overwrite=All --delete=All \
    && rm -rf environments/dev \
    && mkdir -p /var/www/html/htdocs/admin /var/www/html/htdocs/assets /var/www/html/htdocs/admin/assets /var/www/html/htdocs/uploads/equipos \
    && cp -a frontend/web/. /var/www/html/htdocs/ \
    && rm -f /var/www/html/htdocs/index.php /var/www/html/htdocs/index-test.php \
    && rm -rf /var/www/html/htdocs/assets/* \
    && cp -a backend/web/. /var/www/html/htdocs/admin/ \
    && rm -f /var/www/html/htdocs/admin/index.php /var/www/html/htdocs/admin/index-test.php \
    && rm -rf /var/www/html/htdocs/admin/assets/* \
    && printf "<?php\nrequire __DIR__ . '/../app/frontend/web/index.php';\n" > /var/www/html/htdocs/index.php \
    && printf "<?php\nrequire __DIR__ . '/../../app/backend/web/index.php';\n" > /var/www/html/htdocs/admin/index.php \
    && printf "DirectoryIndex index.php index.html\nRewriteEngine On\nRewriteRule ^admin(/|$) - [L]\nRewriteCond %%{REQUEST_FILENAME} !-f\nRewriteCond %%{REQUEST_FILENAME} !-d\nRewriteRule ^ index.php [L]\n" > /var/www/html/htdocs/.htaccess \
    && printf "DirectoryIndex index.php\nRewriteEngine On\nRewriteBase /admin/\nRewriteCond %%{REQUEST_FILENAME} !-f\nRewriteCond %%{REQUEST_FILENAME} !-d\nRewriteRule ^ index.php [L]\n" > /var/www/html/htdocs/admin/.htaccess

COPY docker/railway/start.sh /usr/local/bin/railway-start.sh
RUN sed -i 's/\r$//' /usr/local/bin/railway-start.sh && chmod +x /usr/local/bin/railway-start.sh

EXPOSE 80

CMD ["/usr/local/bin/railway-start.sh"]
