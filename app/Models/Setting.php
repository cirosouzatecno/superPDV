<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'scope_type',
        'scope_id',
        'key',
        'value',
        'value_type',
    ];

    protected $casts = [
        'value' => 'array',
    ];
}
