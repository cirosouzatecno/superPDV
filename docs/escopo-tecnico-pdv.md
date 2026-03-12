# Escopo Tecnico - PDV de Supermercado

## 1. Objetivo

Definir a base tecnica de um sistema de PDV para supermercado com foco em:

- operacao offline-first dentro da loja
- sincronizacao quase em tempo real entre terminais e retaguarda
- baixa de estoque automatica
- suporte a NFC-e e meios de pagamento mistos
- segregacao de acesso entre operador e supervisor

## 2. Stack Recomendada

- Backend: Laravel 11 com PHP 8.3
- Banco transacional local: MySQL 8
- Cache, fila e pub/sub: Redis
- Frontend POS: Vue 3 + Vite + Pinia + Dexie (recomendado) ou React + Vite + Zustand + Dexie
- Tempo real: Laravel Reverb ou WebSocket compatível com broadcast
- Integracoes assíncronas: Laravel Queues
- Fiscal: servico dedicado de emissao NFC-e via provider homologado
- Observabilidade: logs estruturados, health checks e trilha de auditoria

## 3. Arquitetura Proposta

### 3.1 Topologia

1. Cada loja opera com um nó local composto por Laravel + MySQL + Redis em rede local.
2. Cada terminal de caixa acessa o frontend SPA pela LAN e mantém cache local em IndexedDB.
3. Em queda de internet, a loja continua vendendo no nó local.
4. Em queda breve do nó local, o terminal retém a fila transacional local e reenvia quando o backend voltar.
5. A sincronizacao com retaguarda central usa padrao outbox + workers + confirmacao de entrega.

### 3.2 Decisoes de Alta Performance

- leitura de produto por codigo de barras resolve em memoria com preload dos produtos ativos por loja
- venda persiste em lote: cabecalho, itens e pagamentos em transacao unica
- estoque usa tabela de saldo atual mais tabela de movimentos para auditoria
- atalhos de teclado e foco controlado no frontend para operacao sem mouse
- eventos de sincronizacao usam tabela dedicada e processamento assíncrono
- descontos, cancelamentos e sangrias exigem permissao explicita e auditoria

### 3.3 Docker Local

Ambiente local sugerido:

- app: PHP 8.3 FPM com extensoes do Laravel
- nginx: entrega do backend e proxy para Vite em desenvolvimento
- mysql: banco transacional local da loja
- redis: cache, fila e broadcast
- queue: worker dedicado para sincronizacao, WhatsApp e fiscal
- scheduler: agendamento de tarefas recorrentes

## 4. Modulos Funcionais

- PDV: venda, cancelamento, desconto, sangria, suprimento, fechamento e reabertura controlada
- Catalogo: produtos, codigos de barras, precificacao, itens pesaveis e regras de balanca
- Estoque: saldo por loja, movimentos e alertas de reposicao
- Fiscal: emissao, contingencia, cancelamento e armazenamento do XML da NFC-e
- Financeiro: pagamentos mistos, troco, conciliacao e integracao TEF/PIX
- Seguranca: RBAC, PIN de supervisor, trilha de auditoria e sessao por terminal
- Sincronizacao: envio de eventos, reconciliacao e tratamento de conflito
- Comunicacao: cupom digital por WhatsApp

## 5. Estrutura de Banco de Dados

As migrations de referencia foram criadas em:

- [database/migrations/2026_03_12_000001_create_access_and_store_tables.php](../database/migrations/2026_03_12_000001_create_access_and_store_tables.php)
- [database/migrations/2026_03_12_000002_create_catalog_tables.php](../database/migrations/2026_03_12_000002_create_catalog_tables.php)
- [database/migrations/2026_03_12_000003_create_sales_tables.php](../database/migrations/2026_03_12_000003_create_sales_tables.php)
- [database/migrations/2026_03_12_000004_create_stock_tables.php](../database/migrations/2026_03_12_000004_create_stock_tables.php)
- [database/migrations/2026_03_12_000005_create_fiscal_and_integration_tables.php](../database/migrations/2026_03_12_000005_create_fiscal_and_integration_tables.php)

### 5.1 Entidades Principais

- lojas e terminais para suportar multi-caixa
- usuarios, papeis e permissoes para controle de acesso
- produtos, codigos de barras e precos por loja
- sessoes de caixa, vendas, itens e pagamentos
- saldo e movimentos de estoque
- documentos fiscais NFC-e
- outbox de sincronizacao e fila de envios de WhatsApp

### 5.2 Observacoes de Modelagem

- valores monetarios em centavos para evitar erro de arredondamento
- quantidades com precisao decimal para itens pesaveis
- UUID na venda para sincronizacao robusta entre loja e retaguarda
- status de sincronizacao separado do status fiscal
- auditoria persistida para operacoes sensiveis

## 6. Logica das Rotas Principais

O mapa de rotas de referencia foi criado em [routes/pdv-reference.php](../routes/pdv-reference.php).

### 6.1 Autenticacao e Sessao

- POST /api/v1/auth/login: autentica operador por usuario e senha ou PIN
- POST /api/v1/auth/supervisor-override: autoriza evento sensivel sem trocar a sessao corrente
- POST /api/v1/auth/logout: encerra sessao do terminal

### 6.2 Catalogo e Consulta Rapida

- GET /api/v1/catalog/products/search: consulta rapida por EAN, descricao ou codigo interno
- GET /api/v1/catalog/products/{barcode}: resolve leitura de codigo de barras ou balanca
- GET /api/v1/catalog/prices/refresh: baixa tabela de precos e produtos alterados para cache local

### 6.3 Operacao de Caixa

- POST /api/v1/pos/sessions/open: abertura de caixa
- POST /api/v1/pos/sales: cria venda com itens e pagamentos em transacao unica
- POST /api/v1/pos/sales/{sale}/items: inclui item durante venda em andamento
- POST /api/v1/pos/sales/{sale}/discount: aplica desconto com validacao de permissao
- POST /api/v1/pos/sales/{sale}/cancel: cancela venda com trilha de auditoria
- POST /api/v1/pos/sales/{sale}/finalize: finaliza venda, baixa estoque, cria outbox e aciona fiscal
- POST /api/v1/pos/sales/{sale}/payments/pix: gera cobranca PIX e consulta liquidacao

### 6.4 Estoque

- GET /api/v1/stock/levels: consulta saldo por loja e produto
- POST /api/v1/stock/adjustments: ajuste manual autorizado
- GET /api/v1/stock/replenishment-alerts: lista alertas de reposicao

### 6.5 Fiscal

- POST /api/v1/fiscal/nfce/issue/{sale}: emite NFC-e da venda
- POST /api/v1/fiscal/nfce/cancel/{sale}: cancela documento fiscal conforme regra legal
- GET /api/v1/fiscal/nfce/status/{sale}: consulta status de autorizacao

### 6.6 Sincronizacao

- POST /api/v1/sync/push: terminal envia lote de eventos offline pendentes
- GET /api/v1/sync/pull: terminal busca alteracoes de catalogo, preco e permissao
- POST /api/v1/sync/ack: confirma processamento de eventos no terminal ou retaguarda

### 6.7 Comunicacao Digital

- POST /api/v1/integrations/whatsapp/receipt/{sale}: enfileira envio do cupom digital
- POST /api/v1/integrations/whatsapp/webhook: recebe status de entrega do provider

## 7. Fluxos Criticos

### 7.1 Venda Rapida

1. Operador abre caixa.
2. Frontend mantém foco fixo no campo de leitura.
3. Leitura de EAN ou codigo de balanca consulta cache local primeiro.
4. Item entra no carrinho com recalculo local imediato.
5. Ao finalizar, frontend envia uma unica requisicao contendo venda, itens e pagamentos.
6. Backend persiste a venda em transacao, baixa estoque, grava auditoria, cria evento de sincronizacao e aciona emissao fiscal.

### 7.2 Itens de Balanca

- codigos iniciados por prefixo configurado da balanca
- parser extrai PLU, peso e valor conforme layout da loja
- produto marcado como pesavel aceita quantidade decimal

### 7.3 Modo Offline

- terminal usa IndexedDB para fila de vendas pendentes
- cada venda possui UUID e carimbo de terminal
- sincronizacao evita duplicidade por UUID e idempotencia
- conflitos de preco ou cadastro nao bloqueiam venda concluida; geram pendencia de reconciliacao

## 8. Regras de Seguranca

- operador pode vender, consultar preco e abrir caixa
- supervisor pode autorizar desconto acima do limite, cancelamento, sangria e ajuste de estoque
- cada override de supervisor gera registro em audit_logs
- rotas sensiveis exigem middleware de permissao e contexto de terminal

## 9. Plano de Integracao WhatsApp para Cupom Digital

### 9.1 Canal Recomendado

Priorizar API oficial do WhatsApp Business via Meta Cloud API ou BSP homologado. Evitar automacao nao oficial para ambiente produtivo fiscal.

### 9.2 Fluxo de Envio

1. Venda finalizada e NFC-e autorizada.
2. Backend gera link seguro do cupom digital e QR Code.
3. Registro e criado em digital_receipts com status pending.
4. Job assíncrono cria whatsapp_dispatches com template aprovado.
5. Provider envia mensagem com link do cupom.
6. Webhook atualiza status para sent, delivered ou failed.
7. Em falha permanente, operador pode reenviar a partir da tela de historico.

### 9.3 Template Sugerido

Mensagem transacional:

"Compra realizada com sucesso no SuperPDV. Seu cupom digital esta disponivel em: {receipt_url}."

### 9.4 Requisitos de Implementacao

- consentimento do cliente para recebimento no WhatsApp
- normalizacao do telefone em E.164
- rate limiting por terminal e por loja
- retries exponenciais em falhas temporarias
- armazenamento de provider_message_id para rastreabilidade
- LGPD: mascarar dados pessoais em logs e expirar links sensiveis

## 10. Proximos Passos Sugeridos

1. Criar o projeto Laravel e aplicar estas migrations como base inicial.
2. Definir se o frontend sera Vue 3 ou React e modelar a UI de caixa com atalhos.
3. Implementar workflow fiscal e provedores reais de PIX, TEF e WhatsApp.
4. Configurar suite de testes para venda, estoque, fiscal e sincronizacao offline.