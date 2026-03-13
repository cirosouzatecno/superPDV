<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncInbox extends Model
{
    use HasFactory;

    protected $table = 'sync_inbox';

    protected $fillable = [
        'store_id',
        'terminal_uuid',
        'event_uuid',
        'event_name',
        'payload',
        'status',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];
}
