<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdempotencyKey extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'route',
        'request_hash',
        'response_code',
        'response_body',
        'created_at',
    ];

    public $timestamps = false;
}
