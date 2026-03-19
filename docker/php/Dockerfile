# 1. Forzamos el uso de la versión estable 'bookworm'
FROM php:8.2-fpm-bookworm

# Actualizar e instalar las dependencias necesarias
RUN apt-get update && apt-get install -y \
    gnupg \
    curl \
    wget \
    ca-certificates \
    unzip \
    lsb-release \
    && mkdir -p /etc/apt/keyrings \
    # Configuración limpia de la llave de PostgreSQL
    && wget --quiet -O - https://www.postgresql.org/media/keys/ACCC4CF8.asc | gpg --dearmor -o /etc/apt/keyrings/postgresql.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/postgresql.gpg] http://apt.postgresql.org/pub/repos/apt/ bookworm-pgdg main" > /etc/apt/sources.list.d/pgdg.list \
    # Configuración limpia de Node.js 18
    && curl -fsSL https://deb.nodesource.com/gpgkey/nodesource-repo.gpg.key | gpg --dearmor -o /etc/apt/keyrings/nodesource.gpg \
    && echo "deb [signed-by=/etc/apt/keyrings/nodesource.gpg] https://deb.nodesource.com/node_18.x nodistro main" > /etc/apt/sources.list.d/nodesource.list \
    # Instalación de paquetes (ahora todos serán compatibles entre sí)
    && apt-get update && apt-get install -y \
        libicu-dev \
        libpq-dev \
        libzip-dev \
        libfreetype6-dev \
        libjpeg62-turbo-dev \
        libpng-dev \
        libwebp-dev \
        libxpm-dev \
        nodejs \
        postgresql-client-14 \
    # Instalación de extensiones PHP
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-configure pgsql --with-pgsql=/usr/local/pgsql \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-xpm \
    && docker-php-ext-install intl pdo pdo_pgsql pgsql zip bcmath pcntl exif gd \
    # Instalación de Composer
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin/ --filename=composer \
    && npm install -g npm \
    # Limpieza final para reducir el tamaño de la imagen
    && apt-get -y autoremove \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* \
    && chown -R www-data:www-data /var/www

# Set memory_limit
RUN echo "php_admin_value[memory_limit] = 6G" >> /usr/local/etc/php-fpm.d/www.conf \
    && echo "php_admin_value[max_execution_time] = 120" >> /usr/local/etc/php-fpm.d/www.conf


# Definir el directorio de trabajo
WORKDIR /var/www/app

# Cambiar el usuario a www-data
USER www-data