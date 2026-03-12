# SuperPDV Backend

Backend Laravel para o sistema de PDV de supermercado com foco em operacao offline, sincronizacao quase em tempo real e suporte a multiplos terminais.

## Stack

- Laravel 12
- PHP 8.3 (via Docker)
- MySQL 8.4
- Redis 7
- Nginx

## Estrutura ja preparada

- `docs/escopo-tecnico-pdv.md`: escopo tecnico completo
- `database/migrations/*`: modelagem inicial de acesso, catalogo, vendas, estoque, fiscal e integracoes
- `routes/api.php`: mapa inicial das rotas criticas do PDV
- `docker-compose.yml`: ambiente local completo para desenvolvimento

## Subindo o ambiente

1. Build e start:

```bash
docker compose up -d --build
```

2. Instalar dependencias (se necessario):

```bash
docker compose exec app composer install
```

3. Gerar chave e aplicar migrations:

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

4. Validar rotas da API:

```bash
docker compose exec app php artisan route:list --path=api/v1
```

Aplicacao disponivel em `http://localhost:8080`.

## Servicos Docker

- `app`: PHP-FPM da aplicacao
- `nginx`: entrada HTTP
- `mysql`: banco principal
- `redis`: cache, filas e pub/sub
- `queue`: processamento assíncrono
- `scheduler`: execucao do scheduler

## Observacoes

- O arquivo `.env` ja esta configurado para os hosts internos do Docker (`mysql` e `redis`).
- As rotas em `routes/api.php` foram mapeadas com resposta `501` ate a implementacao dos controllers.
- A migration de acesso foi ajustada para estender a tabela `users` padrao do Laravel, evitando conflito com a migration base.
