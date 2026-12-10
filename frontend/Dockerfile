# Página de DonaVida para el hosting (Railway).
# 1) Node construye la app con Vite  2) Caddy sirve la carpeta dist.

FROM node:22-alpine AS construccion
WORKDIR /app
# Dirección de la API; Railway la pasa desde las variables del servicio
ARG VITE_API_URL
ENV VITE_API_URL=$VITE_API_URL
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM caddy:2-alpine
WORKDIR /app
COPY Caddyfile ./
COPY --from=construccion /app/dist ./dist
CMD ["caddy", "run", "--config", "Caddyfile", "--adapter", "caddyfile"]
