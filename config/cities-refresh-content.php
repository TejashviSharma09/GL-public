<?php

// $$$$$ Listing copy stays isolated while dashboard dictionary codes remain authoritative when populated.
return [
    'terms' => [
        'hero_badge' => ['code' => 'MSG_CITIES_REFRESH_HERO_BADGE', 'fallback' => 'Cities and chauffeur routes'],
        'hero_title' => ['code' => 'MSG_CITIES_REFRESH_HERO_TITLE', 'fallback' => 'All Cities'], // $$$$$ Preserve the live H1 independently from the separate translated city-list heading.
        'hero_description' => ['code' => 'MSG_CITIES_REFRESH_HERO_DESCRIPTION', 'fallback' => 'Your ground transportation is just a call away.'],
        'cities_eyebrow' => ['code' => 'MSG_CITIES_REFRESH_CITIES_EYEBROW', 'fallback' => 'Where we drive'],
        'cities_title' => ['code' => 'MSG_ALL_OUR_TOP_CITIES', 'fallback' => 'Our Top Cities'],
        'cities_description' => ['code' => 'MSG_CITIES_REFRESH_CITIES_DESCRIPTION', 'fallback' => 'Choose a city to explore private chauffeur transfers, local travel information and booking options.'],
        'intercity_eyebrow' => ['code' => 'MSG_CITIES_REFRESH_INTERCITY_EYEBROW', 'fallback' => 'City to city'],
        'intercity_title' => ['code' => 'MSG_ALL_GTSCU10', 'fallback' => 'Intercity rides'],
        'intercity_description' => ['code' => 'MSG_CITIES_REFRESH_INTERCITY_DESCRIPTION', 'fallback' => 'Travel between leading Swiss cities with a private chauffeur and a confirmed vehicle.'],
        'services_eyebrow' => ['code' => 'MSG_CITIES_REFRESH_SERVICES_EYEBROW', 'fallback' => 'Ways to travel'],
        'services_title' => ['code' => 'MSG_ALL_ALLFOOTERSERVICES', 'fallback' => 'Services'],
        'services_description' => ['code' => 'MSG_CITIES_REFRESH_SERVICES_DESCRIPTION', 'fallback' => 'Explore airport transfers, hourly hire and specialist chauffeur services.'],
        'view_city' => ['code' => 'MSG_CITIES_REFRESH_VIEW_CITY', 'fallback' => 'View city transfer'],
        'view_route' => ['code' => 'MSG_CITIES_REFRESH_VIEW_ROUTE', 'fallback' => 'View intercity ride'],
        'view_service' => ['code' => 'MSG_CITIES_REFRESH_VIEW_SERVICE', 'fallback' => 'View service'],
        'empty_title' => ['code' => 'MSG_CITIES_REFRESH_EMPTY_TITLE', 'fallback' => 'No entries are available.'],
        'empty_description' => ['code' => 'MSG_CITIES_REFRESH_EMPTY_DESCRIPTION', 'fallback' => 'Please contact our concierge team to arrange your journey.'],
        'empty_action' => ['code' => 'MSG_CITIES_REFRESH_EMPTY_ACTION', 'fallback' => 'Contact our concierge'],
        // $$$$$ Why Grandlane copy is centralized in partials/shared-refresh/why-grandlane.php.
        'not_found_description' => ['code' => 'MSG_CITIES_REFRESH_NOT_FOUND_DESCRIPTION', 'fallback' => 'The requested city directory page is unavailable.'],
        'back_to_cities' => ['code' => 'MSG_CITIES_REFRESH_BACK_TO_CITIES', 'fallback' => 'View all cities'],
    ],
];
