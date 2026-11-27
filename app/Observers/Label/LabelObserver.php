<?php

namespace App\Observers\Label;

use App\Models\Label\Label;
use Illuminate\Support\Facades\Auth;

class LabelObserver
{
    public function creating(Label $label): void
    {
        if (empty($label->created_by)) {

            $label->created_by = Auth::user()?->nik;
        }
    }

    public function updating(Label $label): void
    {
        if (empty($label->updated_by)) {

            $label->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(Label $label): void {}

    /**
     * Handle the Label "restored" event.
     */
    public function restored(Label $label): void
    {
        //
    }

    /**
     * Handle the Label "force deleted" event.
     */
    public function forceDeleted(Label $label): void
    {
        //
    }
}
