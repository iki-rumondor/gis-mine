<?php

namespace Database\Seeders;

use App\Models\ZoneType;
use Illuminate\Database\Seeder;

class ZoneTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            [
                'name' => 'Hutan Lindung',
                'color' => '#22c55e', // Green
                'opacity' => 0.4,
                'description' => 'Kawasan hutan yang mempunyai fungsi pokok sebagai perlindungan sistem penyangga kehidupan.',
            ],
            [
                'name' => 'Area Pertambangan',
                'color' => '#f97316', // Orange
                'opacity' => 0.5,
                'description' => 'Wilayah yang ditetapkan untuk kegiatan usaha pertambangan.',
            ],
            [
                'name' => 'Kawasan Pemukiman',
                'color' => '#eab308', // Yellow
                'opacity' => 0.3,
                'description' => 'Bagian dari lingkungan hidup di luar kawasan lindung.',
            ],
            [
                'name' => 'Perkebunan Masyarakat',
                'color' => '#84cc16', // Lime
                'opacity' => 0.4,
                'description' => 'Area perkebunan yang dikelola oleh masyarakat setempat.',
            ],
        ];

        foreach ($types as $type) {
            ZoneType::create($type);
        }
    }
}
