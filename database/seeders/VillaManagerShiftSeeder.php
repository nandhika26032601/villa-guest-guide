<?php

namespace Database\Seeders;

use App\Models\VillaManager\VillaManager;
use App\Services\VillaManager\VillaManagerService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VillaManagerShiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $schedules = [
            [
                'name' => 'Arifin',
                'shifts' => [
                    [
                        'days' => [1, 2, 3, 4, 5, 6, 7],
                        'start_time' => '07:00:00',
                        'end_time' => '17:00:00',
                        'is_active' => true,
                    ],
                ],
            ],
            [
                'name' => 'Mooira',
                'shifts' => [
                    [
                        'days' => [1, 2, 3, 4, 5, 6, 7],
                        'start_time' => '17:00:00',
                        'end_time' => '07:00:00',
                        'is_active' => true,
                    ],
                ],
            ],
        ];

        DB::transaction(function () use ($schedules) {

            foreach ($schedules as $schedule) {

                $manager = VillaManager::where(
                    'name',
                    $schedule['name']
                )->firstOrFail();

                // Skip managers who already have working shifts.
                if ($manager->shifts()->withTrashed()->exists()) {
                    continue;
                }

                foreach ($schedule['shifts'] as $shift) {

                    foreach ($shift['days'] as $day) {

                        $manager->shifts()->create([
                            'day_of_week' => $day,
                            'start_time' => $shift['start_time'],
                            'end_time' => $shift['end_time'],
                            'is_active' => $shift['is_active'],
                        ]);
                    }
                }
            }
        });

        // Synchronize duty status after seeding.
        app(VillaManagerService::class)->syncStatus();
    }
}
