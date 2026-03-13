<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReplenishmentAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'product_id',
        'status',
        'triggered_at',
        'resolved_at',
        'notes',
    ];

    protected $casts = [
        'triggered_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];
}
