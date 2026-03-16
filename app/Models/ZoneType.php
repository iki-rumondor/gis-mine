<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ZoneType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'color',
        'opacity',
        'description',
    ];

    protected $casts = [
        'opacity' => 'float',
    ];

    public function zones(): HasMany
    {
        return $this->hasMany(Zone::class);
    }
}
