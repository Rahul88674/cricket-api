FROM php:8.2-cli

# Install system dependencies (ADD libpq-dev)
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    curl \
    libpq-dev

# Install PostgreSQL extensions (VERY IMPORTANT)
RUN docker-php-ext-install pdo pdo_pgsql pgsql

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /app

# Copy project files
COPY . .

# Install PHP dependencies
RUN composer install

# Expose port
EXPOSE 10000

# Start server (your version is fine)
CMD php -S 0.0.0.0:10000 -t public public/index.php

# ENV
ENV APP_NAME=CricketLiveScore
ENV APP_ENV=production
ENV APP_KEY=base64:HZyOs+5a4Gs09XbbvyKeM1o3ZgJaz+Qn4tk5oX8+B14=
ENV APP_DEBUG=true

ENV DB_CONNECTION=pgsql
ENV DB_HOST=dpg-d75pli75r7bs738nkqcg-a.oregon-postgres.render.com
ENV DB_PORT=5432
ENV DB_DATABASE=cricket_db_xjpe
ENV DB_USERNAME=cricket_user
ENV DB_PASSWORD=bFQ9Val4AU1ELaMuAgxL0n171QCliowt

ENV JWT_SECRET=base64:nanolWJXJVbDjBjMyqSsjMlK1a8wjSCJ+3mpx1C9uJ0=
ENV JWT_TTL=1440