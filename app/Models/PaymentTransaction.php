<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'method',
        'provider',
        'status',
        'amount_cents',
        'external_id',
        'authorization_code',
        'payload',
        'authorized_at',
        'captured_at',
        'cancelled_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'authorized_at' => 'datetime',
        'captured_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];
}
