<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLevel extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'store_id',
        'product_id',
        'quantity',
        'reserved_quantity',
        'updated_at',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
    ];
}
