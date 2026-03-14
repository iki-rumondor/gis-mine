<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MiningPermit extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_number',
        'holder_name',
        'valid_from',
        'valid_until',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    public function miningLocations(): HasMany
    {
        return $this->hasMany(MiningLocation::class, 'permit_id');
    }
}
