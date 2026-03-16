<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\MiningLocation;
use App\Models\MiningPermit;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
        ]);

        $district = District::create(['name' => 'Kecamatan Muara Enim']);
        District::create(['name' => 'Kecamatan Lawang Kidul']);

        $permit = MiningPermit::create([
            'permit_number' => 'IU-2023-001',
            'holder_name' => 'PT Tambang Makmur',
            'valid_from' => '2023-01-01',
            'valid_until' => '2033-01-01',
        ]);

        MiningLocation::create([
            'name' => 'Tambang Bukit Asam Site B',
            'latitude' => -3.754,
            'longitude' => 103.766,
            'status' => 'legal',
            'district_id' => $district->id,
            'permit_id' => $permit->id,
            'description' => 'Tambang batubara aktif',
        ]);

        MiningLocation::create([
            'name' => 'Tambang Ilegal Muara',
            'latitude' => -3.760,
            'longitude' => 103.770,
            'status' => 'illegal',
            'district_id' => $district->id,
            'permit_id' => null,
            'description' => 'Tambang liar di pinggir sungai',
        ]);

        $this->call([
            ZoneTypeSeeder::class,
            ZoneSeeder::class,
        ]);
    }
}
