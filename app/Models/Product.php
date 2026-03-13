<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'internal_code',
        'category_id',
        'name',
        'unit',
        'ncm',
        'cest',
        'ean_primary',
        'price_cents',
        'cost_cents',
        'stock_minimum',
        'is_weighed',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'is_weighed' => 'boolean',
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];
}
