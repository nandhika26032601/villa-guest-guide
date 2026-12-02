<?php

namespace Database\Seeders;

use App\Models\VillaManager\VillaMeal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VillaMealSeeder extends Seeder
{
    public function run(): void
    {
        $meals = [
            [
                'key' => 'breakfast',
                'name_en' => 'Breakfast',
                'name_id' => 'Sarapan',
                'description_en' =>
                'American breakfast. Nasi goreng on request. Coffee, tea or matcha.',
                'description_id' =>
                'Sarapan ala Amerika. Nasi goreng tersedia atas permintaan. Kopi, teh, atau matcha.',
                'meal_time' => '07:00',
                'approximate' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'key' => 'lunch',
                'name_en' => 'Lunch',
                'name_id' => 'Makan siang',
                'description_en' =>
                'Usually served around midday.',
                'description_id' =>
                'Biasanya disajikan sekitar tengah hari.',
                'meal_time' => '12:00',
                'approximate' => true,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'key' => 'dinner',
                'name_en' => 'Dinner',
                'name_id' => 'Makan malam',
                'description_en' =>
                'Usually served in the evening.',
                'description_id' =>
                'Biasanya disajikan pada malam hari.',
                'meal_time' => '19:00',
                'approximate' => true,
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($meals as $item) {
            $key = $item['key'];
            unset($item['key']);

            VillaMeal::firstOrCreate(
                ['key' => $key],
                $item
            );
        }
    }
}
