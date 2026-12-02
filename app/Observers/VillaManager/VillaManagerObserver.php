<?php

namespace App\Observers\VillaManager;

use App\Models\VillaManager\VillaManager;
use App\Models\VillaManager\VillaManagerShift;
use Illuminate\Support\Facades\Auth;

class VillaManagerObserver
{
    public function creating(VillaManager $villaManager): void
    {
        if (empty($villaManager->created_by)) {

            $villaManager->created_by = Auth::user()?->nik;
        }
    }

    public function updating(VillaManager $villaManager): void
    {
        if (empty($villaManager->updated_by)) {

            $villaManager->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(VillaManager $villaManager): void
    {
        $villaManager->shifts()
            ->get()
            ->each(fn(VillaManagerShift $villaManagerShift) => $villaManagerShift->delete());
    }

    /**
     * Handle the Label "restored" event.
     */
    public function restored(VillaManager $villaManager): void
    {
        //
    }

    /**
     * Handle the Label "force deleted" event.
     */
    public function forceDeleted(VillaManager $villaManager): void
    {
        //
    }
}
