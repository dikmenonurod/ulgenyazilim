# Ülgen Yazılım — statik tanıtım sitesi (nginx)
# Port: PORT ortam değişkeni (varsayılan 80). Platform farklı bir port verirse otomatik kullanılır.
FROM nginx:1.27-alpine

ENV PORT=80
COPY deploy/default.conf.template /etc/nginx/templates/default.conf.template

# Yalnızca sitenin dosyaları (WordPress ve belgeler imaja girmez)
COPY index.html /usr/share/nginx/html/index.html
COPY assets/ /usr/share/nginx/html/assets/
COPY logos/ /usr/share/nginx/html/logos/

EXPOSE 80
HEALTHCHECK --interval=30s --timeout=3s --retries=3 CMD wget -qO- "http://127.0.0.1:${PORT}/healthz" || exit 1
