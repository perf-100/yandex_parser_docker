FROM composer:latest

WORKDIR /var/www/yandex_parser

ENTRYPOINT ["composer", "--ignore-platform-reqs"]