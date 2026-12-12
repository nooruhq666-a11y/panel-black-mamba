FROM php:8.2-cli
WORKDIR /app
COPY . .

# 🔧 Augmente les limites PHP (APK jusqu'à 128 Mo)
COPY custom-php.ini /usr/local/etc/php/conf.d/custom-php.ini

EXPOSE 10000
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t /app"]