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

class NearestHospital extends Authenticatable implements Auditable
{
    use HasFactory,
        HasUuids,
        SoftDeletes,
        AuditableTrait,
        AuditablePivotSyncTrait,
        StoreInUppercaseTrait,
        // HasAutoKeyTrait,
        SetDeletedByTrait {
        SetDeletedByTrait::runSoftDelete insteadof SoftDeletes;

        SoftDeletes::runSoftDelete as runSoftDeleteOriginal;
    }

    protected $table = 'nearest_hospitals';
    protected $guarded = ['id'];

    public const KEY_MAIN = 'main';

    public static function current(): ?self
    {
        return static::query()
            ->where('record_key', self::KEY_MAIN)
            ->first();
    }
}
