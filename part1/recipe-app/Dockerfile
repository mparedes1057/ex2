from node:20-alpine as frontend-builder

WORKDIR /app

COPY ./code/package.json .
run npm install

run npm run build

from php:8.2-apache
workdir /var/www/html
copy ./code ./
run mkdir -p uploads && chown -R www-data:www-data uploads && chmod -R 755 uploads

copy --from=frontend-builder /app/node_modules /var/www/html/node_modules/
copy --from=frontend-builder /app/public /var/www/html/public