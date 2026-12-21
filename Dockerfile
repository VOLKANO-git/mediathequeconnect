FROM php:8.2-apache

# lets PHP talk to MySQL through PDO
RUN docker-php-ext-install pdo_mysql

# the website starts in the public/ folder
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# hide errors from users, write them to the logs
RUN printf "display_errors=Off\nlog_errors=On\n" > /usr/local/etc/php/conf.d/errors.ini