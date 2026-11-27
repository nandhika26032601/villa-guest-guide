<?php

namespace Database\Seeders;

use App\Models\Master\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['name' => 'casing'],
            ['name' => 'cushion'],
            ['name' => 'furniture cover'],
        ];

        foreach ($datas as $key => $v) {
            Category::firstOrCreate([
                'name' => $v['name'],
                'created_by' => 'system',
                'updated_by' => 'system',
            ]);
        }
    }
}
