<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashRegisterSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_id',
        'terminal_id',
        'opened_by',
        'supervisor_id',
        'opened_at',
        'closed_at',
        'opening_amount_cents',
        'closing_amount_cents',
        'status',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];
}
