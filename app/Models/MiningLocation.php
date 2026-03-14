<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MiningLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'status',
        'district_id',
        'permit_id',
        'description',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function permit(): BelongsTo
    {
        return $this->belongsTo(MiningPermit::class, 'permit_id');
    }
}
