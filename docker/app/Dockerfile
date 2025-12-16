FROM debian:bullseye

## Build arguments
ARG BUILD_ARCH

## Environment settings
ENV DEBIAN_FRONTEND=noninteractive
ENV TERM=xterm-256color
ENV PHP_FPM_CONF_DIR="/etc/php/8.2"
ENV PHP_FPM_RUN_DIR="/run/php"

## Install base packages
RUN apt-get update && \
    apt-get upgrade -y && \
    apt-get install -y --no-install-recommends \
        git \
        vim \
        curl \
        less \
        htop \
        lsof \
        unzip \
        net-tools \
        iputils-ping \
        ca-certificates \
        apt-transport-https \
        lsb-release \
        ghostscript \
        zip \
        cron \
        nano


RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && \
    apt-get install -y nodejs && \
    npm install -g yarn \

## Add Sury repository
RUN curl -L -o /etc/apt/trusted.gpg.d/php.gpg https://packages.sury.org/php/apt.gpg
RUN echo "deb https://packages.sury.org/php/ $(lsb_release -sc) main" > /etc/apt/sources.list.d/php.list

## Install PHP 8.2
RUN apt-get update && \
    apt-get upgrade -y && \
    apt-get install -y --no-install-recommends \
        php8.2-common \
        php8.2-fpm \
        php8.2-cli \
        php8.2-soap \
        php8.2-cli \
        php8.2-zip \
        php8.2-curl \
        php8.2-bcmath \
        php8.2-gd \
        php8.2-gmp \
        php8.2-intl \
        php8.2-mbstring \
        php8.2-opcache \
        php8.2-mysql \
        php8.2-imagick \
        php8.2-xml \
        php8.2-xdebug \
        composer

# ImageMagick-6 policy issue
# https://stackoverflow.com/questions/52998331/imagemagick-security-policy-pdf-blocking-conversion
RUN sed -i 's#<policy domain="coder" rights="none" pattern="PDF" />#<policy domain="coder" rights="read" pattern="PDF" />#' /etc/ImageMagick-6/policy.xml

## Clean up
RUN apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /tmp/opt-pkgs

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

## Copy development configuration files
COPY ./etc/php/php.ini ${PHP_FPM_CONF_DIR}/fpm/php.ini
COPY ./etc/php/php.ini ${PHP_FPM_CONF_DIR}/cli/php.ini
COPY ./etc/php/php-fpm.conf ${PHP_FPM_CONF_DIR}/fpm/php-fpm.conf
COPY ./etc/php/pool.d/www.conf ${PHP_FPM_CONF_DIR}/fpm/pool.d/www.conf
COPY ./etc/php/conf.d/xdebug.ini ${PHP_FPM_CONF_DIR}/fpm/conf.d/xdebug.ini
COPY ./etc/php/conf.d/xdebug.ini ${PHP_FPM_CONF_DIR}/cli/conf.d/xdebug.ini

## Create php runtime directory
RUN mkdir -p ${PHP_FPM_RUN_DIR} && chown www-data:www-data ${PHP_FPM_RUN_DIR}

# Set working directory
WORKDIR /var/www

COPY . /var/www

# Override stop signal to stop process gracefully
# https://github.com/php/php-src/blob/17baa87faddc2550def3ae7314236826bc1b1398/sapi/fpm/php-fpm.8.in#L163
STOPSIGNAL SIGQUIT

ENTRYPOINT ["php-fpm8.2"]