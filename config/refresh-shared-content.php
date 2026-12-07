<?php

// $$$$$ Shared refresh UI terms are available to every redesigned page and future refresh controller.
return [
    'terms' => [
        'header_contact' => [
            'code' => 'MSG_HOME_REFRESH_FOOTER_CONTACT',
            'fallback' => 'Contact',
            'fallbacks' => [
                'ru' => 'Контакты',
                'de' => 'Kontakt',
                'fr' => 'Contact',
                'es' => 'Contacto',
                'it' => 'Contatti',
            ],
        ],
        'booking_time' => [
            'code' => 'MSG_HOME_REFRESH_BOOKING_TIME',
            'fallback' => 'Time',
            'fallbacks' => [
                'ru' => 'Время',
                'de' => 'Zeit',
                'fr' => 'Heure',
                'es' => 'Hora',
                'it' => 'Ora',
            ],
        ],
        // $$$$$ Detail-page FAQ actions reuse the same translated View All label as the refreshed homepage.
        'view_all' => [
            'code' => 'MSG_HOME_REFRESH_VIEW_ALL',
            'fallback' => 'View All',
        ],
    ],
];
