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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class VillaManager extends Authenticatable implements Auditable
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

    protected $table = 'villa_managers';
    protected $guarded = ['id'];

    protected $uppercase = [
        'name',
        'position',
        'email',
        'description',
        'status',
    ];


    const STATUS_ON_DUTY = 'ON_DUTY';
    const STATUS_OFF_DUTY = 'OFF_DUTY';
    const STATUS_ON_LEAVE = 'ON_LEAVE';
    const STATUS_UNAVAILABLE = 'UNAVAILABLE';
    const STATUS_INACTIVE = 'INACTIVE';

    const SCHEDULABLE_STATUSES = [
        self::STATUS_ON_DUTY,
        self::STATUS_OFF_DUTY,
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_public' => 'boolean',
        // 'status_updated_at' => 'datetime',
    ];

    public function shifts(): HasMany
    {
        return $this->hasMany(VillaManagerShift::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('is_public', true);
    }

    public function scopeSchedulable(Builder $query): Builder
    {
        return $query
            ->active()
            ->whereIn('status', self::SCHEDULABLE_STATUSES);
    }

    public function scopeOnDuty(Builder $query): Builder
    {
        return $query
            ->active()
            ->where('status', self::STATUS_ON_DUTY);
    }
}
