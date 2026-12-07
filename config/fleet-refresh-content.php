<?php

// $$$$$ Fleet refresh content contract: dashboard dictionary codes stay authoritative for every
// fixed label, while vehicle records, prices and capacities remain owned by ws_cars.
// templates/ourfleet.php and templates/partials/shared-refresh/fleet.php are intentionally untouched.
return [
    'terms' => [
        // $$$$$ Hero
        'hero_kicker' => ['code' => 'MSG_FLEET_REFRESH_HERO_KICKER', 'fallback' => 'The Grandlane fleet'],
        'hero_title' => ['code' => 'MSG_FLEET_REFRESH_HERO_TITLE', 'fallback' => 'Cars that make the journey the destination.'],
        'hero_description' => ['code' => 'MSG_FLEET_REFRESH_HERO_DESCRIPTION', 'fallback' => 'A meticulously maintained line-up of late-model Mercedes-Benz vehicles - each one detailed daily and prepared for your journey before you step in.'],

        // $$$$$ Fleet slider
        'fleet_kicker' => ['code' => 'MSG_HOME_REFRESH_FLEET_EYEBROW', 'fallback' => 'Our cars'], // $$$$$ Reuses the shared refreshed fleet eyebrow.
        'fleet_title' => ['code' => 'MSG_HOME_REFRESH_FLEET_TITLE', 'fallback' => 'Choose your ride.'], // $$$$$ Reuses the shared refreshed fleet heading.
        'fleet_description' => ['code' => 'MSG_HOME_REFRESH_FLEET_DESCRIPTION', 'fallback' => 'Every vehicle is under three years old, detailed daily, and equipped with complimentary water and Wi-Fi.'], // $$$$$ Reuses the shared refreshed fleet description.
        'fleet_previous' => ['code' => 'MSG_FLEET_REFRESH_PREVIOUS', 'fallback' => 'Previous car'],
        'fleet_next' => ['code' => 'MSG_FLEET_REFRESH_NEXT', 'fallback' => 'Next car'],
        'fleet_slider_label' => ['code' => 'MSG_FLEET_REFRESH_SLIDER_LABEL', 'fallback' => 'Grandlane fleet'],
        'fleet_passengers' => ['code' => 'MSG_FLEET_REFRESH_PASSENGERS', 'fallback' => 'passengers'],
        'fleet_bags' => ['code' => 'MSG_FLEET_REFRESH_BAGS', 'fallback' => 'bags'],
        'price_from' => ['code' => 'MSG_FLEET_REFRESH_PRICE_FROM', 'fallback' => 'from'],
        'book_this_car' => ['code' => 'MSG_FLEET_REFRESH_BOOK_THIS_CAR', 'fallback' => 'Book this car'],
        'see_transfer_prices' => ['code' => 'MSG_FLEET_REFRESH_SEE_PRICES', 'fallback' => 'See transfer prices'],
        'badge_most_requested' => ['code' => 'MSG_FLEET_REFRESH_BADGE_MOST_REQUESTED', 'fallback' => 'Most requested'],
        'fleet_empty_title' => ['code' => 'MSG_FLEET_REFRESH_EMPTY_TITLE', 'fallback' => 'Our fleet is being updated'],
        'fleet_empty_description' => ['code' => 'MSG_FLEET_REFRESH_EMPTY_DESCRIPTION', 'fallback' => 'Please contact our concierge team and we will arrange the right vehicle for your journey.'],
        'fleet_empty_action' => ['code' => 'MSG_FLEET_REFRESH_EMPTY_ACTION', 'fallback' => 'Contact our concierge'],

        // $$$$$ Vehicle feature labels resolved per class through the vehicle_features map below.
        'feature_wifi' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_WIFI', 'fallback' => 'Complimentary Wi-Fi'],
        'feature_water' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_WATER', 'fallback' => 'Bottled still & sparkling water'],
        'feature_leather' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_LEATHER', 'fallback' => 'Leather interior'],
        'feature_climate' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_CLIMATE', 'fallback' => 'Climate control'],
        'feature_rear_seating' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_REAR_SEATING', 'fallback' => 'Executive rear seating'],
        'feature_ambient_lighting' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_AMBIENT', 'fallback' => 'Ambient lighting'],
        'feature_privacy_glass' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_PRIVACY', 'fallback' => 'Privacy glass'],
        'feature_charging' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_CHARGING', 'fallback' => 'Onboard charging'],
        'feature_up_to_six' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_UP_TO_SIX', 'fallback' => 'Up to 6 passengers'],
        'feature_luggage_bay' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_LUGGAGE_BAY', 'fallback' => 'Generous luggage bay'],
        'feature_child_seats' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_CHILD_SEATS', 'fallback' => 'Child seats on request'],
        'feature_ski_box' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_SKI_BOX', 'fallback' => 'Ski-box compatible'],
        'feature_electric' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_ELECTRIC', 'fallback' => 'Fully electric'],
        'feature_zero_emissions' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_ZERO_EMISSIONS', 'fallback' => 'Zero local emissions'],
        'feature_panoramic_roof' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_PANORAMIC', 'fallback' => 'Panoramic roof'],
        'feature_hyperscreen' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_HYPERSCREEN', 'fallback' => 'Hyperscreen infotainment'],
        'feature_chauffeur' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_CHAUFFEUR', 'fallback' => 'Professional chauffeur'],

        // $$$$$ Shared cabin inclusions: every fleet card shows this identical bullet set through the
        // vehicle_features map below, so the labels live once here instead of per class.
        'feature_meet_greet' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_MEET_GREET', 'fallback' => 'Personal meet & greet'],
        'feature_wait_time' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_WAIT_TIME', 'fallback' => '60 minutes’ free wait time'],
        'feature_cancellation' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_CANCELLATION', 'fallback' => 'Free cancellation up to 48 hours before pickup.'],
        'feature_amenities' => ['code' => 'MSG_FLEET_REFRESH_FEATURE_AMENITIES', 'fallback' => 'Complimentary bottled water, Wi-Fi, tissues & wipes.'],

        // $$$$$ Experience zigzag copy
        'experience_chauffeur_kicker' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_KICKER', 'fallback' => 'The chauffeur'],
        'experience_chauffeur_title' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_TITLE', 'fallback' => 'Driven by professionals, not just drivers.'],
        'experience_chauffeur_text' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_TEXT', 'fallback' => 'Every Grandlane chauffeur is background-checked, locally licensed and trained in discreet, anticipatory service. Expect doors opened, luggage handled and routes planned before you ask.'],
        'experience_chauffeur_bullet_1' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_BULLET_1', 'fallback' => 'English-speaking chauffeurs'],
        'experience_chauffeur_bullet_2' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_BULLET_2', 'fallback' => 'Discreet, privacy-first service'],
        'experience_chauffeur_bullet_3' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_BULLET_3', 'fallback' => 'Locally licensed & insured'],
        'experience_chauffeur_alt' => ['code' => 'MSG_FLEET_REFRESH_CHAUFFEUR_ALT', 'fallback' => 'Grandlane chauffeur ready to welcome a guest'],
        'experience_cabin_kicker' => ['code' => 'MSG_FLEET_REFRESH_CABIN_KICKER', 'fallback' => 'The cabin'],
        'experience_cabin_title' => ['code' => 'MSG_FLEET_REFRESH_CABIN_TITLE', 'fallback' => 'Your quiet room on wheels.'],
        'experience_cabin_text' => ['code' => 'MSG_FLEET_REFRESH_CABIN_TEXT', 'fallback' => 'Step into a spotless cabin prepared for you: bottled water, Wi-Fi, chargers and your preferred temperature set in advance. Work, rest or simply watch Switzerland go by.'],
        'experience_cabin_bullet_1' => ['code' => 'MSG_FLEET_REFRESH_CABIN_BULLET_1', 'fallback' => 'Complimentary Wi-Fi & water'],
        'experience_cabin_bullet_2' => ['code' => 'MSG_FLEET_REFRESH_CABIN_BULLET_2', 'fallback' => 'Daily detailed interiors'],
        'experience_cabin_bullet_3' => ['code' => 'MSG_FLEET_REFRESH_CABIN_BULLET_3', 'fallback' => 'Your playlist, your temperature'],
        'experience_cabin_alt' => ['code' => 'MSG_FLEET_REFRESH_CABIN_ALT', 'fallback' => 'Immaculate chauffeur cabin interior'],
        'experience_journey_kicker' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_KICKER', 'fallback' => 'The journey'],
        'experience_journey_title' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_TITLE', 'fallback' => 'Ready for every Swiss road, in every season.'],
        'experience_journey_text' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_TEXT', 'fallback' => 'From Zurich Airport to Zermatt, St. Moritz or Geneva - our fleet is winter-equipped and our chauffeurs alpine-experienced, so the mountains are never a concern.'],
        'experience_journey_bullet_1' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_BULLET_1', 'fallback' => 'Winter tyres & ski boxes'],
        'experience_journey_bullet_2' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_BULLET_2', 'fallback' => 'Alpine-experienced chauffeurs'],
        'experience_journey_bullet_3' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_BULLET_3', 'fallback' => 'All Swiss airports covered'],
        'experience_journey_alt' => ['code' => 'MSG_FLEET_REFRESH_JOURNEY_ALT', 'fallback' => 'Luxury vehicle on an alpine Swiss road'],

        // $$$$$ Assurance cards
        'assurance_vehicles_title' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_VEHICLES_TITLE', 'fallback' => 'Late-model vehicles'],
        'assurance_vehicles_text' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_VEHICLES_TEXT', 'fallback' => 'Every car under three years old, serviced on schedule.'],
        'assurance_connected_title' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_CONNECTED_TITLE', 'fallback' => 'Always connected'],
        'assurance_connected_text' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_CONNECTED_TEXT', 'fallback' => 'Complimentary Wi-Fi and device charging in every vehicle.'],
        'assurance_winter_title' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_WINTER_TITLE', 'fallback' => 'Winter ready'],
        'assurance_winter_text' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_WINTER_TEXT', 'fallback' => 'Winter tyres, snow chains and ski boxes for alpine routes.'],
        'assurance_electric_title' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_ELECTRIC_TITLE', 'fallback' => 'Electric options'],
        'assurance_electric_text' => ['code' => 'MSG_FLEET_REFRESH_ASSURANCE_ELECTRIC_TEXT', 'fallback' => 'Zero-emission travel available with our EQS class.'],

        // $$$$$ Closing call to action
        'cta_title' => ['code' => 'MSG_HOME_REFRESH_READY_TITLE', 'fallback' => 'Ready when you are.'], // $$$$$ Reuses the homepage conversion headline.
        'cta_description' => ['code' => 'MSG_HOME_REFRESH_READY_DESCRIPTION', 'fallback' => 'Choose your car, tell us where - your chauffeur handles everything else.'], // $$$$$ Reuses the homepage conversion copy.
        'cta_button' => ['code' => 'MSG_HOME_REFRESH_BOOK_RIDE', 'fallback' => 'Book your ride'], // $$$$$ Reuses the shared book_ride code used by every refreshed page.

        // $$$$$ Shared navigation and footer labels reused from the refreshed homepage dictionary.
        'header_menu' => ['code' => 'MSG_HOME_REFRESH_HEADER_MENU', 'fallback' => 'Menu'],
        'header_my_ride' => ['code' => 'MSG_HOME_REFRESH_HEADER_MY_RIDE', 'fallback' => 'My Ride'],
        'footer_tagline' => ['code' => 'MSG_HOME_REFRESH_FOOTER_TAGLINE', 'fallback' => 'Swiss chauffeur service for airport transfers, hourly hire and intercity travel.'],
        'footer_support' => ['code' => 'MSG_HOME_REFRESH_FOOTER_SUPPORT', 'fallback' => 'Support'],
        'footer_rights' => ['code' => 'MSG_HOME_REFRESH_FOOTER_RIGHTS', 'fallback' => 'All rights reserved.'],
        'footer_made' => ['code' => 'MSG_HOME_REFRESH_FOOTER_MADE', 'fallback' => 'Made in Switzerland'],
    ],

    // $$$$$ Every cabin shares one inclusion set, so a single default entry serves all classes and
    // unknown/renamed classes alike (the resolver falls back to 'default').
    'vehicle_features' => [
        'default' => ['feature_meet_greet', 'feature_wait_time', 'feature_cancellation', 'feature_amenities'],
    ],

    // $$$$$ Presentation badges stay config-driven so no database migration is required for rollout.
    'vehicle_badges' => [
        'first class' => ['term' => 'badge_most_requested', 'icon' => 'star'],
    ],

    // $$$$$ The fleet zigzag reuses the admin-managed homepage journey highlights, so its limit lives here too.
    'repeaters' => [
        'journey_highlights' => ['limit' => 6],
    ],

    // $$$$$ Reuse the approved homepage experience uploads and the shared inner-page banner.
    'hero_image' => 'images/grandlane-transfer-chauffeur-service-common-banner.png',
    'experience' => [
        ['kicker' => 'experience_chauffeur_kicker', 'title' => 'experience_chauffeur_title', 'text' => 'experience_chauffeur_text', 'bullets' => ['experience_chauffeur_bullet_1', 'experience_chauffeur_bullet_2', 'experience_chauffeur_bullet_3'], 'alt' => 'experience_chauffeur_alt', 'image' => 'upload/home/experience/the-professional-welcome.png'],
        ['kicker' => 'experience_cabin_kicker', 'title' => 'experience_cabin_title', 'text' => 'experience_cabin_text', 'bullets' => ['experience_cabin_bullet_1', 'experience_cabin_bullet_2', 'experience_cabin_bullet_3'], 'alt' => 'experience_cabin_alt', 'image' => 'upload/home/experience/comfort.png'],
        ['kicker' => 'experience_journey_kicker', 'title' => 'experience_journey_title', 'text' => 'experience_journey_text', 'bullets' => ['experience_journey_bullet_1', 'experience_journey_bullet_2', 'experience_journey_bullet_3'], 'alt' => 'experience_journey_alt', 'image' => 'upload/home/experience/safety.png'],
    ],
    'assurance' => [
        ['icon' => 'car', 'title' => 'assurance_vehicles_title', 'text' => 'assurance_vehicles_text'],
        ['icon' => 'wifi', 'title' => 'assurance_connected_title', 'text' => 'assurance_connected_text'],
        ['icon' => 'snowflake', 'title' => 'assurance_winter_title', 'text' => 'assurance_winter_text'],
        ['icon' => 'leaf', 'title' => 'assurance_electric_title', 'text' => 'assurance_electric_text'],
    ],
];
