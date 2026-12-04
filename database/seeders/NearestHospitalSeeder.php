<?php

namespace Database\Seeders;

use App\Models\VillaManager\NearestHospital;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NearestHospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        NearestHospital::firstOrCreate(
            [
                'record_key' => NearestHospital::KEY_MAIN,
            ],
            [
                'name'              => 'RSI Sultan Hadlirin Jepara',
                'address'           => 'Jl. Jepara - Bangsri Km. 3, Kuwasen',
                'phone'             => '(0291) 597723',
                'distance_km'       => 3.3,
                'estimated_minutes' => 7,
                'google_maps_url'   => 'https://maps.app.goo.gl/4y5yvCTjj1YXbHi97',
                'description_en'    => null,
                'description_id'    => null,
                'is_active'         => true,
            ]
        );
    }
}
