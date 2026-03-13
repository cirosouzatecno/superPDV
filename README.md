# SuperPDV Backend

Esqueleto Laravel 10 para PDV de supermercado com foco em operacao offline, sincronizacao quase em tempo real e suporte a multiplos terminais.

## Stack

- Laravel 10
- PHP 8.2 (via Docker)
- MySQL 8
- Redis 7
- Nginx
- Vue 3 + Inertia
- Sanctum

## Estrutura preparada

- `docs/escopo-tecnico-pdv.md`: escopo tecnico completo
- `database/migrations/*`: modelagem inicial de acesso, catalogo, vendas, estoque, fiscal e integracoes
- `routes/api.php`: rotas criticas do PDV implementadas
- `app/Domain` e `app/Infrastructure`: camadas de dominio e infraestrutura
- `docker-compose.yml`: ambiente local completo para desenvolvimento

## Subindo o ambiente

1. Build e start:

```bash
docker compose up -d --build
```

2. Instalar dependencias:

```bash
docker compose exec app composer install
docker compose exec app npm install
```

3. Gerar chave e aplicar migrations:

```bash
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

4. Rodar front-end:

```bash
docker compose exec app npm run dev
```

Aplicacao disponivel em `http://localhost:8080`.

## OpenAPI

O scaffold usa Scribe. Para gerar docs:

```bash
docker compose exec app php artisan scribe:generate
```

## Criterios de aceitacao (base)

- Build OK (composer + npm).
- Venda com impressao (job enfileirado).
- NFC-e em homologacao (job fiscal enfileirado).
- Testes automatizados executando via `php artisan test`.
