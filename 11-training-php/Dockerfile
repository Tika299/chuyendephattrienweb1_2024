FROM php:8.1-apache

# Cài đặt các gói phụ thuộc cần thiết
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libcurl4-openssl-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libzip-dev \
    libssl-dev \
    default-mysql-client \
    git \
    && rm -rf /var/lib/apt/lists/*

# Cấu hình extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg

# Cài đặt extensions
RUN docker-php-ext-install -j$(nproc) \
    mysqli \
    pdo_mysql \
    curl \
    gd \
    mbstring \
    zip \
    opcache \
    fileinfo

# Cài đặt Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Cấu hình Apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf
RUN sed -i 's|DirectoryIndex.*|DirectoryIndex login.php index.php index.html|' /etc/apache2/mods-enabled/dir.conf

# Kích hoạt mod rewrite
RUN a2enmod rewrite

# Tạo thư mục session
RUN mkdir -p /tmp && chmod 777 /tmp

# Sao chép php.ini
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

# Kiểm tra extensions sau khi cài đặt
RUN php -m && echo "Extensions installed successfully"