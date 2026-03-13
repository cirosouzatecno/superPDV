<?php

return [
    'prefix' => '/api/v1',
    'middleware' => ['auth:sanctum', 'terminal.context'],
    'groups' => [
        'auth' => [
            [
                'method' => 'POST',
                'uri' => '/auth/login',
                'action' => 'AuthController@login',
                'purpose' => 'Autenticar operador no terminal.',
            ],
            [
                'method' => 'POST',
                'uri' => '/auth/supervisor-override',
                'action' => 'AuthController@supervisorOverride',
                'purpose' => 'Autorizar descontos, cancelamentos e outras excecoes.',
            ],
            [
                'method' => 'POST',
                'uri' => '/auth/logout',
                'action' => 'AuthController@logout',
                'purpose' => 'Encerrar sessao atual do terminal.',
            ],
        ],
        'catalog' => [
            [
                'method' => 'GET',
                'uri' => '/catalog/products/search',
                'action' => 'ProductSearchController@index',
                'purpose' => 'Consulta rapida por descricao, SKU ou codigo de barras.',
            ],
            [
                'method' => 'GET',
                'uri' => '/catalog/products/{barcode}',
                'action' => 'BarcodeResolutionController@show',
                'purpose' => 'Resolver leitura de EAN e codigo de balanca.',
            ],
            [
                'method' => 'GET',
                'uri' => '/catalog/prices/refresh',
                'action' => 'CatalogSyncController@pull',
                'purpose' => 'Baixar alteracoes de catalogo e preco para cache local.',
            ],
        ],
        'pos' => [
            [
                'method' => 'POST',
                'uri' => '/pos/sessions/open',
                'action' => 'CashRegisterSessionController@open',
                'purpose' => 'Abrir caixa e registrar valor inicial.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales',
                'action' => 'SaleController@store',
                'purpose' => 'Criar ou persistir venda offline em lote.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/items',
                'action' => 'SaleItemController@store',
                'purpose' => 'Adicionar item em venda em andamento.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/discount',
                'action' => 'SaleDiscountController@store',
                'purpose' => 'Aplicar desconto conforme limite e permissao.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/cancel',
                'action' => 'SaleCancellationController@store',
                'purpose' => 'Cancelar venda com autorizacao e auditoria.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/finalize',
                'action' => 'SaleFinalizeController@store',
                'purpose' => 'Finalizar venda, baixar estoque e acionar fiscal.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/payments/pix',
                'action' => 'PixPaymentController@store',
                'purpose' => 'Gerar cobranca PIX e acompanhar liquidacao.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/payments/tef',
                'action' => 'TefPaymentController@store',
                'purpose' => 'Autorizar transacao TEF/acquirente.',
            ],
            [
                'method' => 'POST',
                'uri' => '/pos/sales/{sale}/returns',
                'action' => 'SaleReturnController@store',
                'purpose' => 'Registrar devolucao parcial ou total.',
            ],
        ],
        'stock' => [
            [
                'method' => 'GET',
                'uri' => '/stock/levels',
                'action' => 'StockLevelController@index',
                'purpose' => 'Consultar saldo por loja e produto.',
            ],
            [
                'method' => 'POST',
                'uri' => '/stock/adjustments',
                'action' => 'StockAdjustmentController@store',
                'purpose' => 'Registrar ajuste manual autorizado.',
            ],
            [
                'method' => 'GET',
                'uri' => '/stock/replenishment-alerts',
                'action' => 'ReplenishmentAlertController@index',
                'purpose' => 'Listar produtos abaixo do minimo.',
            ],
        ],
        'fiscal' => [
            [
                'method' => 'POST',
                'uri' => '/fiscal/nfce/issue/{sale}',
                'action' => 'NfceIssueController@store',
                'purpose' => 'Emitir NFC-e para a venda.',
            ],
            [
                'method' => 'POST',
                'uri' => '/fiscal/nfce/cancel/{sale}',
                'action' => 'NfceCancellationController@store',
                'purpose' => 'Cancelar NFC-e conforme regra fiscal.',
            ],
            [
                'method' => 'GET',
                'uri' => '/fiscal/nfce/status/{sale}',
                'action' => 'NfceStatusController@show',
                'purpose' => 'Consultar status do documento fiscal.',
            ],
        ],
        'sync' => [
            [
                'method' => 'POST',
                'uri' => '/sync/push',
                'action' => 'SyncPushController@store',
                'purpose' => 'Receber lote de eventos gerados offline.',
            ],
            [
                'method' => 'GET',
                'uri' => '/sync/pull',
                'action' => 'SyncPullController@index',
                'purpose' => 'Distribuir alteracoes de catalogo, preco e permissao.',
            ],
            [
                'method' => 'POST',
                'uri' => '/sync/ack',
                'action' => 'SyncAckController@store',
                'purpose' => 'Confirmar eventos sincronizados com sucesso.',
            ],
        ],
        'integrations' => [
            [
                'method' => 'POST',
                'uri' => '/integrations/whatsapp/receipt/{sale}',
                'action' => 'WhatsappReceiptController@store',
                'purpose' => 'Enfileirar envio do cupom digital.',
            ],
            [
                'method' => 'POST',
                'uri' => '/integrations/whatsapp/webhook',
                'action' => 'WhatsappWebhookController@handle',
                'purpose' => 'Receber callback do provider com status de entrega.',
            ],
        ],
    ],
];
