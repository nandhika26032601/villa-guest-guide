<?php

namespace Database\Seeders;

use App\Models\VillaManager\VillaManager;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillaManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $managers = [
            [
                'name' => 'Arifin',
                'position' => 'Villa Manager',
                'phone_number' => null,
                'whatsapp_number' => null,
                'email' => null,
                'description' => null,
                'sort_order' => 1,
            ],
            [
                'name' => 'Mooira',
                'position' => 'Villa Manager',
                'phone_number' => null,
                'whatsapp_number' => null,
                'email' => null,
                'description' => null,
                'sort_order' => 2,
            ],
        ];

        foreach ($managers as $manager) {
            VillaManager::firstOrCreate(
                [
                    'name' => $manager['name'],
                ],
                array_merge($manager, [
                    'status' => VillaManager::STATUS_OFF_DUTY,
                    'status_updated_at' => now(),
                    'is_active' => true,
                    'is_public' => true,
                ])
            );
        }
    }
}
