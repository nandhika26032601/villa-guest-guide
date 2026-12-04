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
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class VillaWifi extends Authenticatable implements Auditable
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

    protected $table = 'villa_wifis';
    protected $guarded = ['id'];

    protected $uppercase = [
        'ssid',
    ];

    const CONNECTION_STANDARD = 'standard';
    const CONNECTION_CAPTIVE_PORTAL = 'captive_portal';

    const CONNECTION_TYPES = [
        self::CONNECTION_STANDARD,
        self::CONNECTION_CAPTIVE_PORTAL,
    ];

    protected $hidden = [
        // 'password',
    ];

    public function getData(): array
    {
        return VillaWifi::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(function ($wifi) {
                return [
                    'id'              => $wifi->id,
                    'ssid'            => $wifi->ssid,
                    'password'        => $wifi->password,
                    'connection_type' => $wifi->connection_type,
                    'sort_order'      => $wifi->sort_order,
                    'is_active'       => (bool) $wifi->is_active,
                ];
            })
            ->values()
            ->all();
    }
}
