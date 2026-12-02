<?php

namespace App\Services\VillaManager;

use App\Models\VillaManager\VillaManager;
use App\Models\VillaManager\VillaManagerShift;
use Carbon\Carbon;
use Carbon\CarbonImmutable;

class VillaManagerService
{
    public function syncStatus(): int
    {
        $now = CarbonImmutable::now('Asia/Jakarta');

        $updated = 0;

        VillaManager::schedulable()
            ->with([
                'shifts' => function ($query) {
                    $query->active();
                }
            ])
            ->chunkById(100, function ($managers) use ($now, &$updated) {

                foreach ($managers as $manager) {

                    $isOnDuty = $manager->shifts->contains(
                        fn($shift) => $this->isWithinShift($shift, $now)
                    );

                    $newStatus = $isOnDuty
                        ? VillaManager::STATUS_ON_DUTY
                        : VillaManager::STATUS_OFF_DUTY;

                    // Skip when status has not changed.
                    if ($manager->status === $newStatus) {
                        continue;
                    }

                    // Recheck eligibility before updating.
                    $updated += VillaManager::schedulable()
                        ->whereKey($manager->id)
                        ->where('status', $manager->status)
                        ->update([
                            'status' => $newStatus,
                            'status_updated_at' => now(),
                        ]);
                }
            });

        return $updated;
    }

    public function isWithinShift(
        VillaManagerShift $shift,
        CarbonImmutable $now
    ): bool {
        $today = $now->dayOfWeekIso;
        $yesterday = $now->subDay()->dayOfWeekIso;

        $currentTime = $now->format('H:i:s');

        $startTime = $shift->start_time;
        $endTime = $shift->end_time;

        // Invalid shift duration.
        if ($startTime === $endTime) {
            return false;
        }

        // Regular shift, e.g. 07:00 - 17:00.
        if ($startTime < $endTime) {
            return $shift->day_of_week === $today
                && $currentTime >= $startTime
                && $currentTime < $endTime;
        }

        // Overnight shift, before midnight.
        if (
            $shift->day_of_week === $today
            && $currentTime >= $startTime
        ) {
            return true;
        }

        // Overnight shift, after midnight.
        return $shift->day_of_week === $yesterday
            && $currentTime < $endTime;
    }

    public function saveShifts(
        VillaManager $manager,
        array $shifts,
        ?string $userNik = null
    ): void {
        // Remove previous schedules.
        $manager->shifts()->update([
            'deleted_by' => $userNik,
        ]);

        $manager->shifts()->delete();

        // Generate schedules based on selected working days.
        foreach ($shifts as $shift) {

            foreach (array_unique($shift['days']) as $day) {

                $manager->shifts()->create([
                    'day_of_week' => $day,
                    'start_time' => $shift['start_time'],
                    'end_time' => $shift['end_time'],
                    'is_active' => $shift['is_active'],
                    'created_by' => $userNik,
                ]);
            }
        }
    }

    public function getGroupedShifts(VillaManager $manager): array
    {
        return $manager->shifts()
            ->orderBy('day_of_week')
            ->get()
            ->groupBy(function ($shift) {
                return implode('|', [
                    $shift->start_time,
                    $shift->end_time,
                    (int) $shift->is_active,
                ]);
            })
            ->map(function ($items) {

                $first = $items->first();

                return [
                    'days' => $items
                        ->pluck('day_of_week')
                        ->unique()
                        ->sort()
                        ->values()
                        ->all(),

                    'start_time' => substr($first->start_time, 0, 5),
                    'end_time' => substr($first->end_time, 0, 5),
                    'is_active' => $first->is_active,
                ];
            })
            ->values()
            ->all();
    }

    public function getContacts(): array
    {
        return VillaManager::query()
            ->active()
            ->public()
            ->where('status', '!=', VillaManager::STATUS_INACTIVE)
            ->with([
                'shifts' => fn($query) => $query
                    ->active()
                    ->orderBy('day_of_week')
                    ->orderBy('start_time'),
            ])
            ->orderByRaw("
            CASE
                WHEN status = 'ON_DUTY' THEN 0
                WHEN status = 'OFF_DUTY' THEN 1
                WHEN status = 'ON_LEAVE' THEN 2
                WHEN status = 'UNAVAILABLE' THEN 3
                ELSE 4
            END
        ")
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function ($manager) {

                $shifts = $manager->shifts
                    ->groupBy(
                        fn($shift) =>
                        $shift->start_time . '|' . $shift->end_time
                    )
                    ->map(function ($items) {

                        $first = $items->first();

                        return [
                            'days' => $items
                                ->pluck('day_of_week')
                                ->unique()
                                ->sort()
                                ->values()
                                ->all(),

                            'start_time' => substr($first->start_time, 0, 5),
                            'end_time' => substr($first->end_time, 0, 5),
                        ];
                    })
                    ->values()
                    ->all();

                return [
                    'id' => $manager->id,
                    'name' => $manager->name,
                    'position' => $manager->position,
                    'phone' => $manager->phone_number,
                    'whatsapp' => $manager->whatsapp_number,
                    'email' => $manager->email,
                    'description' => $manager->description,
                    'status' => $manager->status,

                    'initials' => collect(explode(' ', $manager->name))
                        ->filter()
                        ->take(2)
                        ->map(fn($name) => mb_strtoupper(mb_substr($name, 0, 1)))
                        ->implode(''),

                    'is_on_duty' => $manager->status
                        === VillaManager::STATUS_ON_DUTY,

                    'shifts' => $shifts,

                    'working_hours' => collect($shifts)
                        ->map(
                            fn($shift) =>
                            $shift['start_time'] . ' – ' . $shift['end_time']
                        )
                        ->implode(', '),

                    'status_updated_at' => Carbon::createFromFormat('Y-m-d H:i:s', $manager->status_updated_at)
                        ?->format('Y-m-d H:i:s'),
                ];
            })
            ->all();
    }
}
