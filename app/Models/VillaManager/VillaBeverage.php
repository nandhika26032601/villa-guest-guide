<?php

namespace App\Models\VillaManager;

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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class VillaBeverage extends Authenticatable implements Auditable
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

    protected $table = 'beverages';
    protected $guarded = ['id'];

    protected $casts = [
        'approximate' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $attributes = [
        'icon' => 'other',
    ];

    public function getData(): array
    {
        return VillaBeverage::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('beverage_time')
            ->orderBy('created_at')
            ->get()
            ->map(function ($beverage) {
                return [
                    'key' => $beverage->key,

                    'name' => [
                        'en' => $beverage->name_en,
                        'id' => $beverage->name_id,
                    ],

                    'description' => [
                        'en' => $beverage->description_en,
                        'id' => $beverage->description_id,
                    ],

                    'time' => $beverage->beverage_time
                        ? Carbon::parse($beverage->beverage_time)
                        ->format('H:i')
                        : null,

                    'approximate' => (bool) $beverage->approximate,
                ];
            })
            ->values()
            ->toArray();
    }
}
