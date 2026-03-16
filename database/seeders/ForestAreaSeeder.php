<?php

namespace Database\Seeders;

use App\Models\ForestArea;
use Illuminate\Database\Seeder;

class ForestAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Forest Area 1: Hutan Lindung (Green)
        ForestArea::create([
            'name' => 'Kawasan Hutan Lindung Bukit Barisan',
            'type' => 'hutan_lindung',
            'color' => '#22c55e',
            'opacity' => 0.4,
            'visible_on_public' => true,
            'description' => 'Kawasan konservasi hutan lindung untuk perlindungan ekosistem.',
            'geojson' => [
                'type' => 'Feature',
                'properties' => [],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [[
                        [103.74, -3.73],
                        [103.78, -3.73],
                        [103.78, -3.76],
                        [103.74, -3.76],
                        [103.74, -3.73],
                    ]],
                ],
            ],
        ]);

        // Forest Area 2: Permukiman (Yellow/Amber)
        ForestArea::create([
            'name' => 'Kawasan Permukiman Padat',
            'type' => 'permukiman',
            'color' => '#f59e0b',
            'opacity' => 0.3,
            'visible_on_public' => true,
            'description' => 'Wilayah pemukiman penduduk resmi.',
            'geojson' => [
                'type' => 'Feature',
                'properties' => [],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [[
                        [103.75, -3.77],
                        [103.77, -3.77],
                        [103.77, -3.79],
                        [103.75, -3.79],
                        [103.75, -3.77],
                    ]],
                ],
            ],
        ]);

        // Forest Area 3: Industri (SlateGray)
        ForestArea::create([
            'name' => 'Zona Industri Muara Enim',
            'type' => 'industri',
            'color' => '#64748b',
            'opacity' => 0.5,
            'visible_on_public' => true,
            'description' => 'Kawasan resmi untuk kegiatan operasional industri.',
            'geojson' => [
                'type' => 'Feature',
                'properties' => [],
                'geometry' => [
                    'type' => 'Polygon',
                    'coordinates' => [[
                        [103.70, -3.74],
                        [103.72, -3.74],
                        [103.72, -3.76],
                        [103.70, -3.76],
                        [103.70, -3.74],
                    ]],
                ],
            ],
        ]);
    }
}
