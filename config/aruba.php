<?php

return [

    'captive_portal_enabled' => env(
        'ARUBA_CAPTIVE_PORTAL_ENABLED',
        false
    ),

    'acknowledgement' => env(
        'ARUBA_ACKNOWLEDGEMENT',
        'InstantOn.Acknowledge'
    ),

];
