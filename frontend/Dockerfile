FROM nginx:1.28-alpine
COPY frontend/nginx.conf /etc/nginx/conf.d/default.conf
COPY public/images /usr/share/nginx/html/images
COPY storage/app/public /usr/share/nginx/html/storage
# This Blade view contains plain HTML/JS and needs no server-side template values.
COPY resources/views/microservices.blade.php /usr/share/nginx/html/index.html
