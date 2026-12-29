<?php

return [
    // The office details on every page. The name and phone are in .env, not in Git.
    'address' => env('DASTPAK_ADDRESS', '32 Park, Erbil'),
    'map_url' => 'https://maps.app.goo.gl/hWHDWvhzgc8TWaUd9',
    'contact_name' => env('DASTPAK_CONTACT_NAME'),
    'phone' => env('DASTPAK_PHONE'),

    // Most customers read Kurdish, so a new visitor sees Kurdish first.
    'first_language' => env('DASTPAK_LANGUAGE', 'ckb'),

    // The password of the demo accounts. Online, put a long secret one in .env before the seeder runs.
    'demo_password' => env('DEMO_PASSWORD') ?: 'password',

    // ckb is the code for Central Kurdish (Sorani). rtl means right to left.
    'languages' => [
        'ckb' => ['name' => 'کوردی', 'dir' => 'rtl'],
        'en' => ['name' => 'English', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'dir' => 'rtl'],
    ],
];
