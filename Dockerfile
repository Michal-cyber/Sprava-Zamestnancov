FROM php:8.2-apache

# Povoľ mod_rewrite
RUN a2enmod rewrite headers

# Nastav working directory
WORKDIR /var/www/html

# Skopíruj projekt
COPY . .

# Oprávnenia pre XML súbor (musí byť zapisovateľný)
RUN chmod 666 _inc/employees.xml
RUN chmod -R 755 _inc/
RUN chmod 666 _inc/employees.xml
RUN chmod 666 /var/www/html/_inc/employees.xml

# Expose port
EXPOSE 80
