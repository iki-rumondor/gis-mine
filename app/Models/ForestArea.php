<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ForestArea extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'color',
        'opacity',
        'visible_on_public',
        'description',
        'geojson',
        'geojson_file',
    ];

    protected function casts(): array
    {
        return [
            'geojson' => 'array',
            'opacity' => 'float',
            'visible_on_public' => 'boolean',
        ];
    }

    /**
     * Resolve the best available GeoJSON data: from JSON column first, then from uploaded file.
     *
     * @return array<mixed>|null
     */
    public function resolvedGeoJson(): ?array
    {
        if (! empty($this->geojson)) {
            return $this->geojson;
        }

        if ($this->geojson_file && Storage::disk('public')->exists($this->geojson_file)) {
            $contents = Storage::disk('public')->get($this->geojson_file);

            return json_decode($contents, true);
        }

        return null;
    }
}
