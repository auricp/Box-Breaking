FROM php:apache

RUN docker-php-ext-install pdo pdo_mysql
RUN docker-php-ext-install mysqli

RUN apt-get update; 
# apt-get upgrade;

COPY apache.conf /usr/local/apache2/conf/demo.apache.conf

RUN echo "Include /usr/local/apache2/conf/demo.apache.conf" \
    >> /usr/local/apache2/conf/httpd.conf

COPY app/ /var/www/html/

