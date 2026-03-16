<?php

namespace Database\Seeders;

use App\Models\Zone;
use App\Models\ZoneType;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hutanType = ZoneType::where('name', 'Hutan Lindung')->first();
        $tambangType = ZoneType::where('name', 'Area Pertambangan')->first();

        // Sample coordinates for Lahat area context (roughly -3.7, 103.7)
        
        // Zone 1: Hutan Lindung
        Zone::create([
            'zone_type_id' => $hutanType?->id,
            'name' => 'Hutan Lindung Bukit Barisan Selatan',
            'visible_on_public' => true,
            'geojson' => [
                'type' => 'Feature',
                'properties' => [],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [[
                        [103.70, -3.75],
                        [103.75, -3.75],
                        [103.75, -3.80],
                        [103.70, -3.80],
                        [103.70, -3.75]
                    ]]
                ]
            ],
        ]);

        // Zone 2: Pertambangan
        Zone::create([
            'zone_type_id' => $tambangType?->id,
            'name' => 'Blok Pertambangan Batubara Lahat',
            'visible_on_public' => true,
            'geojson' => [
                'type' => 'Feature',
                'properties' => [],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [[
                        [103.76, -3.72],
                        [103.78, -3.72],
                        [103.78, -3.74],
                        [103.76, -3.74],
                        [103.76, -3.72]
                    ]]
                ]
            ],
        ]);
        
        // Zone 3: Small private mining area (not on public map)
        Zone::create([
            'zone_type_id' => $tambangType?->id,
            'name' => 'Eksplorasi Swasta Lahat Timur',
            'visible_on_public' => false,
            'geojson' => [
                'type' => 'Feature',
                'properties' => [],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [[
                        [103.80, -3.70],
                        [103.81, -3.70],
                        [103.81, -3.71],
                        [103.80, -3.71],
                        [103.80, -3.70]
                    ]]
                ]
            ],
        ]);
    }
}
