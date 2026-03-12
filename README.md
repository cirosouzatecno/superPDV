# SuperPDV

Base Laravel para um sistema de PDV de supermercado com foco em operacao offline-first, baixa automatica de estoque e sincronizacao em tempo real entre terminais e retaguarda.

## Stack

- Laravel 12 com PHP 8.3
- MySQL 8.4
- Redis para filas e cache
- Docker Compose para ambiente local
- Vite para frontend SPA

## Arquivos de referencia do dominio

- Documento tecnico: [docs/escopo-tecnico-pdv.md](docs/escopo-tecnico-pdv.md)
- Blueprint de rotas: [routes/pdv-reference.php](routes/pdv-reference.php)
- Rotas API registradas: [routes/api.php](routes/api.php)

## Subir ambiente local

1. Copie .env.example para .env se necessario.
2. Suba os containers com docker compose up -d --build.
3. Gere a chave da aplicacao com docker compose exec app php artisan key:generate.
4. Rode as migrations com docker compose exec app php artisan migrate.

Aplicacao HTTP: http://localhost:8000

Vite dev server: http://localhost:5173

MySQL host local: 127.0.0.1 porta 3307

## Servicos Docker

- app: PHP-FPM para Laravel
- nginx: servidor HTTP
- mysql: banco transacional
- redis: cache, fila e pub/sub
- queue: worker de jobs assíncronos
- scheduler: agendador do Laravel
- vite: dev server do frontend

## Rotas basicas disponiveis

- GET /up
- GET /api/v1/health/pos
- GET /api/v1/blueprint/routes
