# Utiliser une image officielle PHP avec Apache
FROM php:8.2-apache

# Copier les fichiers de ton projet dans le répertoire web d'Apache
COPY . /var/www/html/

# Exposer le port 80
EXPOSE 80
