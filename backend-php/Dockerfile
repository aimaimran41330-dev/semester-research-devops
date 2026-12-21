FROM php:8.3-cli-alpine

RUN apk add --no-cache curl-dev && docker-php-ext-install curl

WORKDIR /var/www/html
COPY composer.json ./
COPY public ./public
COPY tests ./tests

EXPOSE 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]
