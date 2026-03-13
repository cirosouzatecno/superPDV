<?php

return [
    'driver' => env('PRINTER_DRIVER', 'escpos'),
    'connection' => env('PRINTER_CONNECTION', 'network'),
    'host' => env('PRINTER_HOST', '127.0.0.1'),
    'port' => (int) env('PRINTER_PORT', 9100),
];
