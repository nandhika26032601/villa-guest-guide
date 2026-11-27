<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use App\Traits\AuditablePivotSyncTrait;
use App\Traits\SetDeletedByTrait;
use App\Traits\StoreInUppercaseTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Supplier extends Authenticatable implements Auditable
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

    protected $table = 'suppliers';
    protected $guarded = ['id'];

    protected $uppercase = [
        'code',
        'name',
        'address',
        'contact_person',
        'country_code',
        'account_code',
    ];
}
