FROM serversideup/php:8.4-unit AS base

# https://docs.github.com/en/packages/working-with-a-github-packages-registry/working-with-the-container-registry#labelling-container-images
LABEL org.opencontainers.image.source=https://github.com/mauricius/htmx-records
LABEL org.opencontainers.image.description="HTMX Records"
LABEL org.opencontainers.image.licenses=MIT

# https://serversideup.net/open-source/docker-php/docs/laravel/laravel-automations
ENV AUTORUN_ENABLED=true
ENV PHP_OPCACHE_ENABLE=1
ENV SSL_MODE=off

USER www-data

FROM base AS dependencies

WORKDIR /var/www/html/

# Cache the vendor files first
COPY composer.json composer.lock /var/www/html/

RUN mkdir -p app && \
    mkdir -p database/{factories,seeders} && \
    composer install --no-interaction --prefer-dist --no-scripts

USER root

# Install JavaScript dependencies
ARG NODE_VERSION=20.18.0

ENV PATH=/usr/local/node/bin:$PATH

RUN curl -sL https://github.com/nodenv/node-build/archive/master.tar.gz | tar xz -C /tmp/ && \
    /tmp/node-build-master/bin/node-build "${NODE_VERSION}" /usr/local/node && \
    rm -rf /tmp/node-build-master

COPY ./package.json ./package-lock.json /var/www/html/
COPY ./public/ /var/www/html/public
COPY ./resources/ /var/www/html/resources

RUN npm ci && npm run build

# Generate a hash of the CSS file for cache busting
RUN CSS_HASH=$(sha1sum /var/www/html/public/assets/css/output.css | awk '{print $1}') && \
    echo "CSS_HASH=$CSS_HASH" >> /etc/environment

FROM base

COPY --chown=www-data:www-data . /var/www/html

COPY --from=dependencies --chown=www-data:www-data /var/www/html/vendor /var/www/html/vendor
COPY --from=dependencies --chown=www-data:www-data /var/www/html/public/assets/css /var/www/html/public/assets/css

# Re-run install, but now with scripts and optimizing the autoloader...
RUN composer install --no-interaction --prefer-dist --optimize-autoloader

USER www-data
