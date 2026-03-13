<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'store_id',
        'terminal_id',
        'cash_register_session_id',
        'operator_id',
        'sale_number',
        'customer_document',
        'customer_name',
        'status',
        'subtotal_cents',
        'discount_cents',
        'surcharge_cents',
        'total_cents',
        'total_items',
        'offline_origin',
        'sync_status',
        'sold_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'offline_origin' => 'boolean',
        'sold_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];
}
