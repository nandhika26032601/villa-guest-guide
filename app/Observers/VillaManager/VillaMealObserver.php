<?php

namespace App\Observers\VillaManager;

use App\Models\VillaManager\VillaMeal;
use Illuminate\Support\Facades\Auth;

class VillaMealObserver
{
    public function creating(VillaMeal $villaMeal): void
    {
        if (empty($villaMeal->created_by)) {

            $villaMeal->created_by = Auth::user()?->nik;
        }
    }

    public function updating(VillaMeal $villaMeal): void
    {
        if (empty($villaMeal->updated_by)) {

            $villaMeal->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(VillaMeal $villaMeal): void {}
}
