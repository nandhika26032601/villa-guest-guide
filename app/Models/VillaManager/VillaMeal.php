<?php

namespace App\Models\VillaManager;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use App\Traits\AuditablePivotSyncTrait;
use App\Traits\SetDeletedByTrait;
use App\Traits\StoreInUppercaseTrait;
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
        SetDeletedByTrait {
        SetDeletedByTrait::runSoftDelete insteadof SoftDeletes;

        SoftDeletes::runSoftDelete as runSoftDeleteOriginal;
    }

    protected $table = 'meals';
    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saving(function (VillaMeal $meal) {
            if (!$meal->exists || $meal->isDirty('name_en')) {
                $meal->key = static::generateKey(
                    $meal->name_en,
                    $meal->id
                );
            }
        });
    }

    public static function generateKey(
        string $name,
        $ignoreId = null
    ): string {
        $name = preg_replace('/\band\b/i', ' ', $name);

        $baseKey = Str::slug($name) ?: 'meal';
        $baseKey = substr($baseKey, 0, 50);

        $key = $baseKey;
        $counter = 2;

        while (
            static::withTrashed()
            ->where('key', $key)
            ->when(
                $ignoreId !== null,
                fn($query) => $query->where('id', '!=', $ignoreId)
            )
            ->exists()
        ) {
            $key = $baseKey . '-' . $counter++;
        }

        return $key;
    }
    public function getGuestGuideMeals(): array
    {
        return VillaMeal::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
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

                    'time' => substr(
                        (string) $meal->meal_time,
                        0,
                        5
                    ),

                    'approximate' => (bool) $meal->approximate,
                ];
            })
            ->values()
            ->all();
    }
}
