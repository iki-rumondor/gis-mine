<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ForestArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'geojson',
    ];

    protected $casts = [
        'geojson' => 'array',
    ];
}
