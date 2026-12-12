FROM php:8.2-cli
WORKDIR /app
COPY . .

# 🔧 Augmente les limites PHP (APK jusqu'à 128 Mo)
COPY custom-php.ini /usr/local/etc/php/conf.d/custom-php.ini

# 🔧 Crée le dossier APK avec les bonnes permissions
RUN mkdir -p /app/api/apk-secure_security_hard_hard_hard-black_mamba-panel && \
    chmod 777 /app/api/apk-secure_security_hard_hard_hard-black_mamba-panel

EXPOSE 10000
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t /app"]