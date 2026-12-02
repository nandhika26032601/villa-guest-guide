<?php

namespace App\Observers\VillaManager;

use App\Models\VillaManager\VillaWifi;
use Illuminate\Support\Facades\Auth;

class VillaWifiObserver
{
    public function creating(VillaWifi $villaWifi): void
    {
        if (empty($villaWifi->created_by)) {

            $villaWifi->created_by = Auth::user()?->nik;
        }
    }

    public function updating(VillaWifi $villaWifi): void
    {
        if (empty($villaWifi->updated_by)) {

            $villaWifi->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(VillaWifi $villaWifi): void {}
}
