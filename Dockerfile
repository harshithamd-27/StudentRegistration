FROM php:8.3-apache
WORKDIR /var/www/html
COPY index.html styles.css script.js submit.php /var/www/html/
EXPOSE 80
CMD ["sh", "-c", "sed -i \"s/80/${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
