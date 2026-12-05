FROM php:8.2-apache

# libpq-dev es la librería de cliente de PostgreSQL que necesita la extensión pdo_pgsql
# para compilarse; sin ella, "docker-php-ext-install pdo_pgsql" fallaría.
RUN apt-get update && apt-get install -y libpq-dev && rm -rf /var/lib/apt/lists/*

# pdo_mysql/mysqli: hablar con MySQL (parte A, en local).
# pdo_pgsql: hablar con PostgreSQL (parte B, con la base de datos de Render en la nube).
RUN docker-php-ext-install pdo pdo_mysql mysqli pdo_pgsql
RUN a2enmod rewrite
RUN echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf && a2enconf servername
COPY . /var/www/html/
EXPOSE 80
