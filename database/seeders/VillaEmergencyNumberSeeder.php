<?php

namespace Database\Seeders;

use App\Models\VillaManager\VillaEmergencyNumber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class VillaEmergencyNumberSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name_en' => 'General Emergency',
                'name_id' => 'Darurat Umum',
                'phone_number' => '112',
                'dial_number' => '112',
                'sort_order' => 1,
            ],
            [
                'name_en' => 'Police',
                'name_id' => 'Polisi',
                'phone_number' => '110',
                'dial_number' => '110',
                'sort_order' => 2,
            ],
            [
                'name_en' => 'Ambulance',
                'name_id' => 'Ambulans',
                'phone_number' => '118 / 119',
                'dial_number' => '119',
                'sort_order' => 3,
            ],
            [
                'name_en' => 'Fire Department',
                'name_id' => 'Pemadam Kebakaran',
                'phone_number' => '113',
                'dial_number' => '113',
                'sort_order' => 4,
            ],
        ];

        foreach ($data as $item) {
            $key = Str::slug($item['name_en'], '_');
            unset($item['dial_number']); // Remove the 'dial_number' key from the item array
            $model = VillaEmergencyNumber::firstOrNew([
                'key' => $key,
            ]);

            if (!$model->exists) {
                $model->fill($item);
                $model->key = $key;
                $model->is_active = true;
                $model->save();
            }
        }
    }
}
