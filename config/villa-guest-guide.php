<?php

return [
    // Guest-facing data, extracted from the supplied Villa Guest Guide PDF.
    // Replace null contact numbers with approved real numbers before publishing.
    'wifi' => ['ssid' => 'URECEL INDONESIA', 'password' => 'urecel123'],
    'contacts' => [
        ['name' => 'Arifin', 'start' => '07:00', 'end' => '17:00', 'phone' => null, 'whatsapp' => null],
        ['name' => 'Mooira', 'start' => '17:00', 'end' => '07:00', 'phone' => null, 'whatsapp' => null],
    ],
    'meals' => [
        ['key' => 'breakfast', 'time' => '07:00', 'approximate' => false],
        ['key' => 'lunch', 'time' => '12:00', 'approximate' => true],
        ['key' => 'dinner', 'time' => '19:00', 'approximate' => true],
    ],
    'emergency' => [
        ['key' => 'general', 'number' => '112', 'dial' => '112'],
        ['key' => 'police', 'number' => '110', 'dial' => '110'],
        ['key' => 'ambulance', 'number' => '118 / 119', 'dial' => '118'],
        ['key' => 'fire', 'number' => '113', 'dial' => '113'],
    ],
    'hospital' => [
        'name' => 'RSI Sultan Hadlirin Jepara',
        'address' => 'Jl. Jepara – Bangsri Km. 3, Kuwasen, Jepara, Indonesia',
        'phone' => '0291597723',
    ],
];
