<?php

namespace App\Observers\Master;

use App\Models\Master\Category;
use Illuminate\Support\Facades\Auth;

class CategoryObserver
{
    public function creating(Category $category): void
    {
        if (empty($category->created_by)) {
            $category->created_by = Auth::user()?->nik;
        }
    }

    public function updating(Category $category): void
    {
        if (empty($category->updated_by)) {
            $category->updated_by = Auth::user()?->nik;
        }
    }

    public function deleting(Category $category): void
    {
        $category->labels->each(function ($mo) {
            $mo->delete();
        });
    }

    /**
     * Handle the Category "restored" event.
     */
    public function restored(Category $category): void
    {
        //
    }

    /**
     * Handle the Category "force deleted" event.
     */
    public function forceDeleted(Category $category): void
    {
        //
    }
}
