<?php

return [
    'environment' => env('NFE_ENV', 'homologation'),
    'cert_path' => env('NFE_CERT_PATH'),
    'cert_password' => env('NFE_CERT_PASSWORD'),
    'csc_id' => env('NFE_CSC_ID'),
    'csc_token' => env('NFE_CSC_TOKEN'),
    'emitter' => [
        'cnpj' => env('NFE_EMITTER_CNPJ'),
        'ie' => env('NFE_EMITTER_IE'),
    ],
];
