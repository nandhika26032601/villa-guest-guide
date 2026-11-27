<?php

namespace App\Traits;

use OwenIt\Auditing\Models\Audit;
use Illuminate\Support\Str;

trait AuditablePivotSyncTrait
{
    public function auditOldNew(
        string $event,
        array $old,
        array $new
    ): void {
        if ($old === $new) {
            return;
        }

        Audit::create([
            'id' => (string) Str::uuid(),
            'auditable_type' => static::class,
            'auditable_id'   => $this->getKey(),
            'event'          => $event,
            'old_values'     => $old,
            'new_values'     => $new,
            'user_id'        => auth()->id(),
            'user_type'      => auth()->check() ? get_class(auth()->user()) : null,
            'ip_address'     => request()->ip(),
            'user_agent'     => request()->userAgent(),
            'url'            => request()->fullUrl(),
        ]);
    }
}
