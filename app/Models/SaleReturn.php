<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'store_id',
        'terminal_id',
        'operator_id',
        'status',
        'reason',
        'total_cents',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];
}
