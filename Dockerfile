FROM php:8.1-apache

# 1. Installer les packages système et l’extension pdo_mysql
RUN apt-get update \
  && apt-get install -y libonig-dev libzip-dev libpng-dev libzip-dev \
  && docker-php-ext-install pdo_mysql zip \
  && rm -rf /var/lib/apt/lists/*

# 2. Configurer Apache pour pointer sur le dossier public/
# Note: on applique le chemin final directement (évite les variables non interpolées dans les .conf)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri "s!DocumentRoot /var/www/html!DocumentRoot ${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/000-default.conf
RUN sed -ri "s!<Directory /var/www/>!<Directory ${APACHE_DOCUMENT_ROOT}/>!g" /etc/apache2/apache2.conf

# 3. Forcer les permissions et l'accès
RUN echo "<Directory ${APACHE_DOCUMENT_ROOT}>" >> /etc/apache2/apache2.conf \
    && echo "    Options Indexes FollowSymLinks" >> /etc/apache2/apache2.conf \
    && echo "    AllowOverride All" >> /etc/apache2/apache2.conf \
    && echo "    Require all granted" >> /etc/apache2/apache2.conf \
    && echo "</Directory>" >> /etc/apache2/apache2.conf

# 4. Activer le module rewrite d'Apache
RUN a2enmod rewrite

# 5. Répertoire de travail
WORKDIR /var/www/html
