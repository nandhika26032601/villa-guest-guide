<?php

namespace App\Observers\Master;

use App\Models\Master\PoStatus;
use Illuminate\Support\Facades\Auth;

class PoStatusObserver
{
    public function creating(PoStatus $poStatus): void
    {
        if (empty($poStatus->created_by)) {
            $poStatus->created_by = Auth::user()?->nik;
        }
    }

    public function updating(PoStatus $poStatus): void
    {
        if (empty($poStatus->updated_by)) {

            $poStatus->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(PoStatus $poStatus): void
    {
        $poStatus->labels->each(function ($mo) {
            $mo->delete();
        });
    }

    /**
     * Handle the PoStatus "restored" event.
     */
    public function restored(PoStatus $poStatus): void
    {
        //
    }

    /**
     * Handle the PoStatus "force deleted" event.
     */
    public function forceDeleted(PoStatus $poStatus): void
    {
        //
    }
}
