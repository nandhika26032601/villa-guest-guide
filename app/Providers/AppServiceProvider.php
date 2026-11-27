<?php

namespace App\Providers;

use App\Models\Label\Label;
use App\Models\Label\LabelDocument;
use App\Models\Master\Category;
use App\Models\Master\PoStatus;
use App\Observers\Label\LabelDocumentObserver;
use App\Observers\Label\LabelObserver;
use App\Observers\Master\CategoryObserver;
use App\Observers\Master\PoStatusObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
