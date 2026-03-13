<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NfceDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'environment',
        'series',
        'number',
        'access_key',
        'status',
        'protocol',
        'xml_path',
        'danfe_path',
        'authorized_at',
        'rejected_reason',
    ];

    protected $casts = [
        'authorized_at' => 'datetime',
    ];
}
