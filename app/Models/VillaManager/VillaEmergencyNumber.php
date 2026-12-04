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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\User as Authenticatable;

class VillaEmergencyNumber extends Authenticatable implements Auditable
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

    protected $table = 'emergency_numbers';

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected function getAutoKeySource(): string
    {
        return 'name_en';
    }

    protected function getAutoKeyColumn(): string
    {
        return 'key';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query
            ->orderBy('sort_order')
            ->orderBy('name_en');
    }

    public function getData(): array
    {
        return VillaEmergencyNumber::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn(VillaEmergencyNumber $item) => [
                'id' => $item->id,
                'key' => $item->key,
                'name_en' => $item->name_en,
                'name_id' => $item->name_id,
                'number' => $item->phone_number,
                'dial' => $item->dial_number
                    ?: $item->phone_number,
                'description_en' => $item->description_en,
                'description_id' => $item->description_id,
                'icon' => $item->icon,
            ])
            ->values()
            ->toArray();
    }
}
