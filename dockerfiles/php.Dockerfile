FROM php:8.3-fpm

WORKDIR /var/www/yandex_parser

RUN apt-get update && apt-get install -y \
    curl \
    wget \
    gnupg \
    unzip \
    git

RUN docker-php-ext-install mysqli pdo pdo_mysql pcntl
RUN docker-php-ext-enable mysqli

RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

RUN wget -q -O - https://dl.google.com/linux/linux_signing_key.pub \
    | gpg --dearmor -o /usr/share/keyrings/google.gpg

RUN echo "deb [arch=amd64 signed-by=/usr/share/keyrings/google.gpg] http://dl.google.com/linux/chrome/deb/ stable main" \
    > /etc/apt/sources.list.d/google.list

RUN apt-get update && apt-get install -y google-chrome-stable