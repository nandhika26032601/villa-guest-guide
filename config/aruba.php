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

    'allowed_networks' => array_values(array_filter(
        array_map('trim', explode(
            ',',
            env('ARUBA_ALLOWED_NETWORKS', '')
        ))
    )),

    'session_lifetime' => (int) env(
        'ARUBA_SESSION_LIFETIME',
        120
    ),

    'portal_url' => env('ARUBA_PORTAL_URL'),

];
