<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'document',
        'name',
        'email',
        'phone',
        'birthdate',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'is_active' => 'boolean',
        'metadata' => 'array',
    ];
}
