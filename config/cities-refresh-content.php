<?php

// $$$$$ Carselect (booking step 2) refresh content contract: dashboard dictionary codes stay
// authoritative for every fixed label, while vehicle records, capacities, luggage and prices
// remain owned by ws_cars and the untouched carselect() pricing implementation.
// templates/carselect.php and templates/partials/bookingheader.php are intentionally untouched.
return [
    'terms' => [
        // $$$$$ Headline block
        'step_label' => ['code' => 'MSG_CARSELECT_REFRESH_STEP_LABEL', 'fallback' => 'Step 2 of 3'],
        'heading' => ['code' => 'MSG_CARSELECT_REFRESH_HEADING', 'fallback' => 'Choose your experience.'],
        'subheading' => ['code' => 'MSG_CARSELECT_REFRESH_SUBHEADING', 'fallback' => 'Premium made practical. Select the cabin that fits your passengers, luggage and the way you want to arrive.'],
        'vehicles_available' => ['code' => 'MSG_CARSELECT_REFRESH_VEHICLES_AVAILABLE', 'fallback' => 'vehicles available'],
        'vehicle_available_singular' => ['code' => 'MSG_CARSELECT_REFRESH_VEHICLE_AVAILABLE', 'fallback' => 'vehicle available'],
        'edit_journey' => ['code' => 'MSG_CARSELECT_REFRESH_EDIT_JOURNEY', 'fallback' => 'Edit journey'],
        'demo_chip' => ['code' => 'MSG_CARSELECT_REFRESH_DEMO_CHIP', 'fallback' => 'Demo data'],

        // $$$$$ Journey strip
        'journey_pickup_label' => ['code' => 'MSG_CARSELECT_REFRESH_PICKUP_LABEL', 'fallback' => 'Pickup'],
        'journey_dropoff_label' => ['code' => 'MSG_CARSELECT_REFRESH_DROPOFF_LABEL', 'fallback' => 'Drop-off'],
        'mode_one_way' => ['code' => 'MSG_CARSELECT_REFRESH_MODE_ONE_WAY', 'fallback' => 'One way'],
        'mode_hourly' => ['code' => 'MSG_CARSELECT_REFRESH_MODE_HOURLY', 'fallback' => 'By the hour'],
        'duration_label' => ['code' => 'MSG_CARSELECT_REFRESH_DURATION_LABEL', 'fallback' => 'Duration'],
        'distance_label' => ['code' => 'MSG_CARSELECT_REFRESH_DISTANCE_LABEL', 'fallback' => 'Distance'],

        // $$$$$ Vehicle cards. MSG_ALL_GTSCU72/73 stay in the same semantic slots as the legacy
        // step-2 template so their existing translations keep working.
        'price_note' => ['code' => 'MSG_ALL_GTSCU72', 'fallback' => 'per transfer'],
        'select_button' => ['code' => 'MSG_ALL_GTSCU73', 'fallback' => 'Select this car'],
        'select_vehicle' => ['code' => 'MSG_CARSELECT_REFRESH_SELECT_VEHICLE', 'fallback' => 'Select this vehicle'],
        'selected_vehicle' => ['code' => 'MSG_CARSELECT_REFRESH_SELECTED_VEHICLE', 'fallback' => 'Selected'],
        'guests' => ['code' => 'MSG_CARSELECT_REFRESH_GUESTS', 'fallback' => 'guests'],
        'bags' => ['code' => 'MSG_CARSELECT_REFRESH_BAGS', 'fallback' => 'bags'],
        'badge_most_requested' => ['code' => 'MSG_CARSELECT_REFRESH_BADGE_MOST_REQUESTED', 'fallback' => 'Most requested'],
        'badge_quiet_arrival' => ['code' => 'MSG_CARSELECT_REFRESH_BADGE_QUIET_ARRIVAL', 'fallback' => 'Quiet arrival'],
        'vehicle_text_label' => ['code' => 'MSG_CARSELECT_REFRESH_VEHICLE_DETAILS', 'fallback' => 'What this cabin gives you'],

        // $$$$$ Summary rail
        'rail_journey' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_JOURNEY', 'fallback' => 'Your journey'],
        'rail_selected_vehicle' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_SELECTED_VEHICLE', 'fallback' => 'Selected vehicle'],
        'rail_no_vehicle' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_NO_VEHICLE', 'fallback' => 'Choose a vehicle to continue'],
        'rail_price_note' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_PRICE_NOTE', 'fallback' => 'Fixed price 路 includes meet & greet'],
        'rail_passengers' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_PASSENGERS', 'fallback' => 'Passengers'],
        'rail_included' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_INCLUDED', 'fallback' => 'What鈥檚 included'],
        'rail_cta' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_CTA', 'fallback' => 'Continue to passenger details'],
        'rail_cta_pending' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_CTA_PENDING', 'fallback' => 'Select a vehicle first'],
        'rail_secure' => ['code' => 'MSG_CARSELECT_REFRESH_RAIL_SECURE', 'fallback' => 'Secure payment 路 no hidden fees'],

        // $$$$$ "What's included" accordion
        'included_meet' => ['code' => 'MSG_CARSELECT_REFRESH_INCLUDED_MEET', 'fallback' => 'Meet & greet with a name board'],
        'included_tracking' => ['code' => 'MSG_CARSELECT_REFRESH_INCLUDED_TRACKING', 'fallback' => 'Flight tracking and waiting time'],
        'included_water' => ['code' => 'MSG_CARSELECT_REFRESH_INCLUDED_WATER', 'fallback' => 'Complimentary still & sparkling water'],
        'included_wifi' => ['code' => 'MSG_CARSELECT_REFRESH_INCLUDED_WIFI', 'fallback' => 'Wi-Fi and chargers on board'],
        'included_child' => ['code' => 'MSG_CARSELECT_REFRESH_INCLUDED_CHILD', 'fallback' => 'Child seats on request'],
        'included_price' => ['code' => 'MSG_CARSELECT_REFRESH_INCLUDED_PRICE', 'fallback' => 'Fixed price, no hidden fees'],

        // $$$$$ Standard band
        'standard_title' => ['code' => 'MSG_CARSELECT_REFRESH_STANDARD_TITLE', 'fallback' => 'The Grandlane standard.'],
        'standard_text' => ['code' => 'MSG_CARSELECT_REFRESH_STANDARD_TEXT', 'fallback' => 'Every vehicle is detailed before collection and arrives with a professional chauffeur, complimentary water, Wi-Fi and a calm, unhurried welcome.'],
        'trust_meet' => ['code' => 'MSG_CARSELECT_REFRESH_TRUST_MEET', 'fallback' => 'Meet & greet'],
        'trust_tracking' => ['code' => 'MSG_CARSELECT_REFRESH_TRUST_TRACKING', 'fallback' => 'Flight tracking'],
        'trust_pricing' => ['code' => 'MSG_CARSELECT_REFRESH_TRUST_PRICING', 'fallback' => 'Fixed pricing'],

        // $$$$$ Empty state
        'empty_title' => ['code' => 'MSG_CARSELECT_REFRESH_EMPTY_TITLE', 'fallback' => 'Our vehicles are being updated'],
        'empty_text' => ['code' => 'MSG_CARSELECT_REFRESH_EMPTY_TEXT', 'fallback' => 'Please contact our concierge team and we will arrange the right vehicle for your journey.'],
        'empty_action' => ['code' => 'MSG_CARSELECT_REFRESH_EMPTY_ACTION', 'fallback' => 'Contact our concierge'],

        // $$$$$ Per-class feature labels resolved through the vehicle_features map below.
        'feature_wifi' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_WIFI', 'fallback' => 'Complimentary Wi-Fi'],
        'feature_water' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_WATER', 'fallback' => 'Bottled still & sparkling water'],
        'feature_leather' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_LEATHER', 'fallback' => 'Leather interior'],
        'feature_climate' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_CLIMATE', 'fallback' => 'Climate control'],
        'feature_rear_seating' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_REAR_SEATING', 'fallback' => 'Executive rear seating'],
        'feature_privacy_glass' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_PRIVACY', 'fallback' => 'Privacy glass'],
        'feature_charging' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_CHARGING', 'fallback' => 'Onboard charging'],
        'feature_up_to_six' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_UP_TO_SIX', 'fallback' => 'Up to 6 guests'],
        'feature_luggage_bay' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_LUGGAGE_BAY', 'fallback' => 'Generous luggage bay'],
        'feature_child_seats' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_CHILD_SEATS', 'fallback' => 'Child seats on request'],
        'feature_electric' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_ELECTRIC', 'fallback' => 'Fully electric'],
        'feature_zero_emissions' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_ZERO_EMISSIONS', 'fallback' => 'Zero local emissions'],
        'feature_quiet_cabin' => ['code' => 'MSG_CARSELECT_REFRESH_FEATURE_QUIET_CABIN', 'fallback' => 'Whisper-quiet cabin'],
    ],

    // $$$$$ Feature bullets stay config-driven until ws_cars gains an admin field for them.
    // Class labels and category names are both keys: a renamed class still resolves through its category.
    'vehicle_features' => [
        'business class' => ['feature_wifi', 'feature_water', 'feature_leather', 'feature_climate'],
        'luxury class' => ['feature_rear_seating', 'feature_privacy_glass', 'feature_charging', 'feature_climate'],
        'first class' => ['feature_rear_seating', 'feature_privacy_glass', 'feature_charging', 'feature_climate'],
        'executive class' => ['feature_rear_seating', 'feature_privacy_glass', 'feature_charging', 'feature_climate'],
        'electric class' => ['feature_electric', 'feature_zero_emissions', 'feature_quiet_cabin', 'feature_charging'],
        'business van' => ['feature_up_to_six', 'feature_luggage_bay', 'feature_child_seats', 'feature_wifi'],
        'van class' => ['feature_up_to_six', 'feature_luggage_bay', 'feature_child_seats', 'feature_wifi'],
        'business' => ['feature_wifi', 'feature_water', 'feature_leather', 'feature_climate'],
        'luxury' => ['feature_rear_seating', 'feature_privacy_glass', 'feature_charging', 'feature_climate'],
        'first' => ['feature_rear_seating', 'feature_privacy_glass', 'feature_charging', 'feature_climate'],
        'executive' => ['feature_rear_seating', 'feature_privacy_glass', 'feature_charging', 'feature_climate'],
        'electric' => ['feature_electric', 'feature_zero_emissions', 'feature_quiet_cabin', 'feature_charging'],
        'van' => ['feature_up_to_six', 'feature_luggage_bay', 'feature_child_seats', 'feature_wifi'],
        'default' => ['feature_wifi', 'feature_water', 'feature_climate'],
    ],

    // $$$$$ Presentation badges stay config-driven so the rollout needs no database migration.
    'vehicle_badges' => [
        'luxury class' => ['term' => 'badge_most_requested', 'icon' => 'star'],
        'first class' => ['term' => 'badge_most_requested', 'icon' => 'star'],
        'luxury' => ['term' => 'badge_most_requested', 'icon' => 'star'],
        'first' => ['term' => 'badge_most_requested', 'icon' => 'star'],
        'electric class' => ['term' => 'badge_quiet_arrival', 'icon' => 'leaf'],
        'electric' => ['term' => 'badge_quiet_arrival', 'icon' => 'leaf'],
    ],

    // $$$$$ Summary rail accordion order.
    'included' => ['included_meet', 'included_tracking', 'included_water', 'included_wifi', 'included_child', 'included_price'],

    // $$$$$ Standard band trust row.
    'trust' => [
        ['icon' => 'check', 'term' => 'trust_meet'],
        ['icon' => 'check', 'term' => 'trust_tracking'],
        ['icon' => 'check', 'term' => 'trust_pricing'],
    ],
];

