# Imagen base oficial con Apache y PHP 8.2
FROM php:8.2-apache

# Directorio de trabajo dentro del contenedor
WORKDIR /var/www/html

# Instalación de dependencias del sistema necesarias para PHP
# - libzip-dev: soporte para zip
# - unzip/zip: manejo de archivos comprimidos
# - pdo_mysql: conexión a MariaDB/MySQL
RUN apt-get update && apt-get install -y \
    libzip-dev \
    unzip \
    zip \
    && docker-php-ext-install pdo pdo_mysql zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Configuración de Apache (VirtualHost)
COPY docker/apache/vhost.conf /etc/apache2/sites-available/000-default.conf

# Configuración personalizada de PHP
COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

# Copia completa del proyecto al contenedor
# SOLO para producción (imagen cerrada)
COPY . /var/www/html

# Asignación de permisos correctos para Apache
RUN chown -R www-data:www-data /var/www/html

# Puerto expuesto por Apache
EXPOSE 80

# Comando de arranque del contenedor
CMD ["apache2-foreground"]