<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DigitalReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'customer_phone',
        'customer_email',
        'channel',
        'status',
        'receipt_url',
        'qr_code_payload',
        'provider_message_id',
        'sent_at',
        'last_error',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
