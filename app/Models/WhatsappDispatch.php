<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappDispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'digital_receipt_id',
        'phone',
        'provider',
        'template_name',
        'status',
        'external_message_id',
        'payload',
        'last_error',
        'queued_at',
        'sent_at',
        'delivered_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'queued_at' => 'datetime',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];
}
