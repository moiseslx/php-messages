FROM php:8.0-apache

WORKDIR /var/www/html/

COPY . .

EXPOSE 80

# Permissões para o usuário www-data com o comando chown
RUN chown -R www-data:www-data /var/www