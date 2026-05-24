# Eclinic SaaS Starter

Base monolítica com Laravel 13 + Vue 3 (Inertia) + Vuetify, pronta para SaaS com Docker.

## Stack incluída

- Laravel 13
- Vue 3 + Inertia + Vuetify (template de componentes)
- MongoDB
- Redis
- Horizon
- Telescope
- Mailhog
- Nginx + PHP-FPM + Node

## Subindo o projeto

```bash
cp .env.example .env
docker compose up -d --build
```

## Instalação inicial

```bash
docker compose run --rm app composer install
docker compose run --rm node npm install
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
```

## Desenvolvimento

```bash
# API + frontend + filas + serviços
docker compose up -d

# logs
docker compose logs -f app web node worker mongodb redis mailhog
```

## URLs úteis

- App: http://localhost:8080
- Vite: http://localhost:5173
- Mailhog: http://localhost:8025
- Horizon: http://localhost:8080/horizon
- Telescope: http://localhost:8080/telescope

## Observações para SaaS

- `QUEUE_CONNECTION=redis` já está pronto para jobs assíncronos.
- `SESSION_DRIVER=redis` e `CACHE_STORE=redis` configurados.
- Banco principal configurado como `mongodb`.
- Worker com `supervisord` já sobe `horizon` e `queue:work`.

## Próximos passos recomendados

- Implementar autenticação (Laravel Breeze/Jetstream + Inertia).
- Estruturar multi-tenant (por `tenant_id`, subdomínio ou DB por tenant).
- Criar módulos base: Billing, Users, Teams, Roles/Permissions, Audit log.
