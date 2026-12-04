<?php

namespace Database\Seeders;

use App\Models\VillaManager\VillaWifi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillaWifiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['ssid' => 'URECEL INDONESIA', 'password' => 'urecel123', 'is_active' => true, 'sort_order' => 1, 'connection_type' => 'captive_portal'],
        ];
        foreach ($datas as $data) {
            VillaWifi::create($data);
        }
    }
}
