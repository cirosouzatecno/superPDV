<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLot extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'product_id',
        'lot_code',
        'expires_at',
        'quantity',
        'cost_cents',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
    ];
}
