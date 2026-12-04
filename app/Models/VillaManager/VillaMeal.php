<?php

namespace App\Models\VillaManager;

use App\Helpers\MealIconHelper;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use App\Traits\AuditablePivotSyncTrait;
use App\Traits\HasAutoKeyTrait;
use App\Traits\SetDeletedByTrait;
use App\Traits\StoreInUppercaseTrait;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class VillaMeal extends Authenticatable implements Auditable
{
    use HasFactory,
        HasUuids,
        SoftDeletes,
        AuditableTrait,
        AuditablePivotSyncTrait,
        StoreInUppercaseTrait,
        HasAutoKeyTrait,
        SetDeletedByTrait {
        SetDeletedByTrait::runSoftDelete insteadof SoftDeletes;

        SoftDeletes::runSoftDelete as runSoftDeleteOriginal;
    }

    protected $table = 'meals';
    protected $guarded = ['id'];

    protected $attributes = [
        'icon' => 'other',
    ];

    protected function getAutoKeySource(): string
    {
        return 'name_en';
    }

    protected function getAutoKeyColumn(): string
    {
        return 'key';
    }

    public function getGuestGuideMeals(): array
    {
        return VillaMeal::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('meal_time')
            ->orderBy('created_at')
            ->get()
            ->map(function ($meal) {
                return [
                    'key' => $meal->key,

                    'name' => [
                        'en' => $meal->name_en,
                        'id' => $meal->name_id,
                    ],

                    'description' => [
                        'en' => $meal->description_en,
                        'id' => $meal->description_id,
                    ],

                    'time' => $meal->meal_time
                        ? Carbon::parse($meal->meal_time)->format('H:i')
                        : null,

                    'approximate' => (bool) $meal->approximate,

                    'icon' => MealIconHelper::getIcon($meal->icon),
                ];
            })
            ->values()
            ->toArray();
    }
}
