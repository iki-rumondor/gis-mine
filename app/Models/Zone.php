<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Zone extends Model
{
    use HasFactory;

    protected $table = 'zones';

    protected $fillable = [
        'zone_type_id',
        'name',
        'visible_on_public',
        'geojson',
    ];

    protected function casts(): array
    {
        return [
            'geojson' => 'array',
            'visible_on_public' => 'boolean',
        ];
    }

    /**
     * Get the color from the related zone type.
     */
    public function getColorAttribute(): string
    {
        return $this->zoneType?->color ?? '#3388ff';
    }

    /**
     * Get the opacity from the related zone type.
     */
    public function getOpacityAttribute(): float
    {
        return $this->zoneType?->opacity ?? 0.35;
    }

    public function zoneType(): BelongsTo
    {
        return $this->belongsTo(ZoneType::class);
    }

    /**
     * Resolve the best available GeoJSON data from the JSON column.
     *
     * @return array<mixed>|null
     */
    public function resolvedGeoJson(): ?array
    {
        $geojson = $this->geojson;

        if (blank($geojson)) {
            return null;
        }

        if (is_string($geojson)) {
            return json_decode($geojson, true);
        }

        return $geojson;
    }
}
