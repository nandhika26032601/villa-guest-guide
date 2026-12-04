<?php

namespace App\Services;

use App\Models\VillaManager\NearestHospital;
use App\Models\VillaManager\VillaBeverage;
use App\Models\VillaManager\VillaEmergencyNumber;
use App\Models\VillaManager\VillaMeal;
use App\Models\VillaManager\VillaWifi;
use App\Services\VillaManager\VillaManagerService;

class GuestGuideService
{
    public function __construct(
        protected VillaManagerService $villaManagerService
    ) {}

    public function getData(): array
    {
        return [
            'contacts' => $this->villaManagerService->getContacts(),
            'wifi' => (new VillaWifi())->getData(),
            'meals' => (new VillaMeal())->getGuestGuideMeals(),
            'emergency' => (new VillaEmergencyNumber())->getData(),
            'hospital' => NearestHospital::current(),
            'beverages' => (new VillaBeverage())->getData(),
        ];
    }
}
