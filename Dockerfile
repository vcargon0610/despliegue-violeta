FROM php:8.3-apache

# Instalar extensiones de PHP para conexión a MariaDB
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copiar el código fuente con el propietario adecuado para Apache
COPY --chown=www-data:www-data ./src/ /var/www/html/

# Ajustar permisos adecuados para el servidor web
RUN chmod -R 755 /var/www/html

EXPOSE 80
