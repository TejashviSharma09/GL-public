<?php

// $$$$$ Service refresh fixed-copy contract resolves through the shared dashboard dictionary/fallback helper.
return [
    'terms' => [
        'hero_badge' => ['code' => 'MSG_SERVICE_REFRESH_HERO_BADGE', 'fallback' => 'Private chauffeur service'],
        'hero_description' => ['code' => 'MSG_SERVICE_REFRESH_HERO_DESCRIPTION', 'fallback' => 'A private chauffeur service shaped around your journey, schedule and comfort.'],
        'content_eyebrow' => ['code' => 'MSG_SERVICE_REFRESH_CONTENT_EYEBROW', 'fallback' => 'Chauffeur service'],
        'book_service' => ['code' => 'MSG_SERVICE_REFRESH_BOOK_SERVICE', 'fallback' => 'Book this service'],
        'book_on_call' => ['code' => 'MSG_AIRPORT_REFRESH_BOOK_ON_CALL', 'fallback' => 'Book on call'],
        // $$$$$ Why Grandlane copy is centralized in partials/shared-refresh/why-grandlane.php.
        'fleet_eyebrow' => ['code' => 'MSG_HOME_REFRESH_FLEET_EYEBROW', 'fallback' => 'Our fleet'],
        'fleet_title' => ['code' => 'MSG_HOME_REFRESH_FLEET_TITLE', 'fallback' => 'Choose your ride.'],
        'fleet_description' => ['code' => 'MSG_HOME_REFRESH_FLEET_DESCRIPTION', 'fallback' => 'Every vehicle is meticulously maintained and equipped for private chauffeur travel.'],
        'fleet_passengers' => ['code' => 'MSG_HOME_REFRESH_FLEET_PASSENGERS', 'fallback' => 'Passengers'],
        'fleet_luggage' => ['code' => 'MSG_HOME_REFRESH_FLEET_LUGGAGE', 'fallback' => 'Luggage'],
        'fleet_minimum_fare' => ['code' => 'MSG_HOME_REFRESH_FLEET_MINIMUM_FARE', 'fallback' => 'Minimum fare'],
        'book_ride' => ['code' => 'MSG_HOME_REFRESH_BOOK_RIDE', 'fallback' => 'Book a ride'],
        'learn_more' => ['code' => 'MSG_HOME_REFRESH_LEARN_MORE', 'fallback' => 'Learn more'],
        'reviews_eyebrow' => ['code' => 'MSG_HOME_REFRESH_REVIEWS_EYEBROW', 'fallback' => 'Reviews'],
        'reviews_title' => ['code' => 'MSG_HOME_REFRESH_REVIEWS_TITLE', 'fallback' => 'Loved on Google.'],
        'faq_eyebrow' => ['code' => 'MSG_HOME_REFRESH_FAQ_EYEBROW', 'fallback' => 'FAQ'],
        'faq_title' => ['code' => 'MSG_HOME_REFRESH_FAQ_TITLE', 'fallback' => 'Questions, answered.'],
        'talk_to_concierge' => ['code' => 'MSG_HOME_REFRESH_TALK_TO_CONCIERGE', 'fallback' => 'Talk to concierge'],
        'airports_eyebrow' => ['code' => 'MSG_SERVICE_REFRESH_AIRPORTS_EYEBROW', 'fallback' => 'Airport transfers'],
        'airports_title' => ['code' => 'MSG_SERVICE_REFRESH_AIRPORTS_TITLE', 'fallback' => 'Continue your journey at leading airports.'],
        'related_services_eyebrow' => ['code' => 'MSG_SERVICE_REFRESH_RELATED_EYEBROW', 'fallback' => 'More services'], // $$$$$ Localize the controller-backed related-service section.
        'related_services_title' => ['code' => 'MSG_SERVICE_REFRESH_RELATED_TITLE', 'fallback' => 'Explore more ways to travel.'],
    ],
    // $$$$$ Review names and fallback copy mirror the shared refresh review presentation while text remains dictionary-backed.
    'reviews' => [
        ['name' => 'Roland Veres', 'text_code' => 'MSG_ALL_CR2', 'fallback' => 'Excellent service, punctual driver and a comfortable ride.', 'context' => 'Google review'],
        ['name' => 'Thomas Larsen', 'text_code' => 'MSG_ALL_CR3', 'fallback' => 'A premium transfer experience from booking to arrival.', 'context' => 'Google review'],
        ['name' => 'Lorand Birta', 'text_code' => 'MSG_ALL_CR4', 'fallback' => 'Professional chauffeur, clean vehicle and smooth communication.', 'context' => 'Google review'],
        ['name' => 'Hunor Veres', 'text_code' => 'MSG_ALL_CR6', 'fallback' => 'Reliable airport pickup and a very comfortable journey.', 'context' => 'Google review'],
    ],
];
