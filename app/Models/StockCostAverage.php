<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockCostAverage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'store_id',
        'product_id',
        'average_cost_cents',
        'last_movement_at',
    ];

    protected $casts = [
        'last_movement_at' => 'datetime',
    ];
}
