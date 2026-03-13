<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'line_number',
        'product_id',
        'barcode_read',
        'description',
        'unit',
        'quantity',
        'unit_price_cents',
        'gross_total_cents',
        'discount_cents',
        'net_total_cents',
        'scale_payload',
        'cancelled_at',
    ];

    protected $casts = [
        'scale_payload' => 'array',
        'cancelled_at' => 'datetime',
    ];
}
