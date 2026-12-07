<?php

// $$$$$ City-detail fixed copy and reviews follow the shared refresh translation resolver.
return [
    'terms' => [
        'hero_badge' => ['code' => 'MSG_CITY_REFRESH_HERO_BADGE', 'fallback' => 'Private city transfer'],
        'hero_description' => ['code' => 'MSG_CITY_REFRESH_HERO_DESCRIPTION', 'fallback' => 'Private chauffeur travel shaped around your schedule and destination.'],
        'content_eyebrow' => ['code' => 'MSG_CITY_REFRESH_CONTENT_EYEBROW', 'fallback' => 'City chauffeur service'],
        'book_city' => ['code' => 'MSG_CITY_REFRESH_BOOK_CITY', 'fallback' => 'Book this transfer'],
        'book_on_call' => ['code' => 'MSG_AIRPORT_REFRESH_BOOK_ON_CALL', 'fallback' => 'Book on call'],
        // $$$$$ Why Grandlane copy is centralized in partials/shared-refresh/why-grandlane.php.
        // $$$$$ Keep the original CTA eyebrow and headline as separate translated records.
        'call_eyebrow' => ['code' => 'MSG_ALL_GTSCU23', 'fallback' => 'Your airport journey partner'],
        'call_title' => ['code' => 'MSG_ALL_GTSCU24', 'fallback' => 'Eliminating hassles from your airport transfers'],
        'call_description' => ['code' => 'MSG_ALL_GTSCU25', 'fallback' => 'Our concierge team is available to help plan your city transfer.'],
        'call_action' => ['code' => 'MSG_ALL_GTSCU26', 'fallback' => 'Book on call'],
        'related_eyebrow' => ['code' => 'MSG_CITY_REFRESH_RELATED_EYEBROW', 'fallback' => 'More destinations'],
        'related_title' => ['code' => 'MSG_CITY_REFRESH_RELATED_TITLE', 'fallback' => 'Explore more city transfers.'],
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
        'not_found_description' => ['code' => 'MSG_CITY_REFRESH_NOT_FOUND_DESCRIPTION', 'fallback' => 'The requested city page is unavailable.'],
        'back_to_cities' => ['code' => 'MSG_CITY_REFRESH_BACK_TO_CITIES', 'fallback' => 'View all cities'],
    ],
    // $$$$$ Review text resolves from the same dashboard entries used by the existing refresh detail groups.
    'reviews' => [
        ['name' => 'Roland Veres', 'text_code' => 'MSG_ALL_CR2', 'fallback' => 'Excellent service, punctual driver and a comfortable ride.', 'context' => 'Google review'],
        ['name' => 'Thomas Larsen', 'text_code' => 'MSG_ALL_CR3', 'fallback' => 'A premium transfer experience from booking to arrival.', 'context' => 'Google review'],
        ['name' => 'Lorand Birta', 'text_code' => 'MSG_ALL_CR4', 'fallback' => 'Professional chauffeur, clean vehicle and smooth communication.', 'context' => 'Google review'],
        ['name' => 'Hunor Veres', 'text_code' => 'MSG_ALL_CR6', 'fallback' => 'Reliable pickup and a very comfortable journey.', 'context' => 'Google review'],
    ],
];
