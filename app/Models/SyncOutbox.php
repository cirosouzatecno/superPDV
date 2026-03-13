<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncOutbox extends Model
{
    use HasFactory;

    protected $table = 'sync_outbox';

    protected $fillable = [
        'store_id',
        'terminal_uuid',
        'aggregate_type',
        'aggregate_id',
        'event_name',
        'payload',
        'status',
        'available_at',
        'processed_at',
        'retry_count',
    ];

    protected $casts = [
        'payload' => 'array',
        'available_at' => 'datetime',
        'processed_at' => 'datetime',
    ];
}
