<?php

namespace App\Models\Label;

use App\Models\Master\PoStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use OwenIt\Auditing\Auditable as AuditableTrait;
use App\Traits\AuditablePivotSyncTrait;
use App\Traits\SetDeletedByTrait;
use App\Traits\StoreInUppercaseTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Label extends Authenticatable implements Auditable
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

    protected $table = 'labels';
    protected $guarded = ['id'];

    protected $uppercase = [
        'item_desc',
        'kode_fabric'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'nik');
    }

    public function statusPo()
    {
        return $this->belongsTo(PoStatus::class, 'po_status_id', 'id');
    }
}
