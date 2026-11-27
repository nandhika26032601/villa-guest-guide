<?php

namespace App\Observers\Label;

use App\Models\Label\LabelDocument;
use Illuminate\Support\Facades\Auth;

class LabelDocumentObserver
{
    public function creating(LabelDocument $labelDocument): void
    {
        if (empty($labelDocument->created_by)) {

            $labelDocument->created_by = Auth::user()?->nik;
        }
    }

    public function updating(LabelDocument $labelDocument): void
    {
        if (empty($labelDocument->updated_by)) {

            $labelDocument->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(LabelDocument $labelDocument): void
    {
        $labelDocument->labels->each(function ($lab) {
            $lab->delete();
        });
    }

    /**
     * Handle the Label "restored" event.
     */
    public function restored(LabelDocument $labelDocument): void
    {
        //
    }

    /**
     * Handle the Label "force deleted" event.
     */
    public function forceDeleted(LabelDocument $labelDocument): void
    {
        //
    }
}
