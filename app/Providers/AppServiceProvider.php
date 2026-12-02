<?php

namespace App\Providers;

use App\Models\Label\Label;
use App\Models\Label\LabelDocument;
use App\Models\Master\Category;
use App\Models\Master\PoStatus;
use App\Models\VillaManager\VillaManager;
use App\Models\VillaManager\VillaMeal;
use App\Models\VillaManager\VillaWifi;
use App\Observers\VillaManager\{VillaManagerObserver, VillaMealObserver, VillaWifiObserver};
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
    public function boot(): void
    {
        VillaManager::observe(VillaManagerObserver::class);
        VillaWifi::observe(VillaWifiObserver::class);
        VillaMeal::observe(VillaMealObserver::class);
    }
}
