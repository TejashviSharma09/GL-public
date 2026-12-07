<?php

// $$$$$ Intercity-detail fixed copy and reviews resolve through the shared refresh translation contract.
return [
    'terms' => [
        'hero_badge' => ['code' => 'MSG_INTERCITY_REFRESH_HERO_BADGE', 'fallback' => 'Private intercity transfer'],
        'hero_description' => ['code' => 'MSG_INTERCITY_REFRESH_HERO_DESCRIPTION', 'fallback' => 'A private chauffeur, a premium vehicle and a direct door-to-door journey between cities.'],
        'content_eyebrow' => ['code' => 'MSG_INTERCITY_REFRESH_CONTENT_EYEBROW', 'fallback' => 'Intercity chauffeur service'],
        'book_route' => ['code' => 'MSG_INTERCITY_REFRESH_BOOK_ROUTE', 'fallback' => 'Book this route'],
        'book_on_call' => ['code' => 'MSG_AIRPORT_REFRESH_BOOK_ON_CALL', 'fallback' => 'Book on call'],
        // $$$$$ Why Grandlane copy is centralized in partials/shared-refresh/why-grandlane.php.
        // $$$$$ Keep the original CTA eyebrow, headline, and description as independent translated records, matching the corrected city CTA.
        'call_eyebrow' => ['code' => 'MSG_ALL_GTSCU23', 'fallback' => 'Your airport journey partner'],
        'call_title' => ['code' => 'MSG_ALL_GTSCU24', 'fallback' => 'Eliminating hassles from your airport transfers'],
        'call_description' => ['code' => 'MSG_ALL_GTSCU25', 'fallback' => 'Our concierge team can help plan stops, timing, luggage and special requests.'],
        'call_action' => ['code' => 'MSG_ALL_GTSCU26', 'fallback' => 'Book on call'],
        'airports_eyebrow' => ['code' => 'MSG_INTERCITY_REFRESH_AIRPORTS_EYEBROW', 'fallback' => 'Airport connections'],
        'airports_title' => ['code' => 'MSG_INTERCITY_REFRESH_AIRPORTS_TITLE', 'fallback' => 'Continue your journey through major airports.'],
        'related_eyebrow' => ['code' => 'MSG_INTERCITY_REFRESH_RELATED_EYEBROW', 'fallback' => 'More routes'],
        'related_title' => ['code' => 'MSG_INTERCITY_REFRESH_RELATED_TITLE', 'fallback' => 'Explore more private intercity transfers.'],
        'fleet_eyebrow' => ['code' => 'MSG_HOME_REFRESH_FLEET_EYEBROW', 'fallback' => 'Our fleet'],
        'fleet_title' => ['code' => 'MSG_HOME_REFRESH_FLEET_TITLE', 'fallback' => 'Choose your ride.'],
        'fleet_description' => ['code' => 'MSG_HOME_REFRESH_FLEET_DESCRIPTION', 'fallback' => 'Every vehicle is meticulously maintained and equipped for comfortable long-distance travel.'],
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
        'not_found_description' => ['code' => 'MSG_INTERCITY_REFRESH_NOT_FOUND_DESCRIPTION', 'fallback' => 'The requested intercity route is unavailable.'],
        'back_to_routes' => ['code' => 'MSG_INTERCITY_REFRESH_BACK_TO_ROUTES', 'fallback' => 'View all routes'],
    ],
    // $$$$$ Review text reuses dashboard dictionary entries already established by the other refreshed detail groups.
    'reviews' => [
        ['name' => 'Roland Veres', 'text_code' => 'MSG_ALL_CR2', 'fallback' => 'Excellent service, punctual driver and a comfortable ride.', 'context' => 'Google review'],
        ['name' => 'Thomas Larsen', 'text_code' => 'MSG_ALL_CR3', 'fallback' => 'A premium transfer experience from booking to arrival.', 'context' => 'Google review'],
        ['name' => 'Lorand Birta', 'text_code' => 'MSG_ALL_CR4', 'fallback' => 'Professional chauffeur, clean vehicle and smooth communication.', 'context' => 'Google review'],
        ['name' => 'Hunor Veres', 'text_code' => 'MSG_ALL_CR6', 'fallback' => 'Reliable pickup and a very comfortable long-distance journey.', 'context' => 'Google review'],
    ],
];
