<?php

global $CCpu, $Main, $Db, $templates, $pageData, $defaultLinks; // $$$$$ Reuse the existing FAQ route for the View All action.

$this->layout('layouts/homelayout', ['title' => (string) ($pageData['page_title'] ?? ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'))]); // $$$$$ Use the multilingual production page title rather than test-route copy.

// $$$$$ REFRESH PRODUCTION HOMEPAGE LINKS START
// Keep preview navigation isolated while allowing the same template to use
// authoritative production links during the flagged route cutover.
$refreshProductionMode = !empty($GLOBALS['grandlaneRefreshProductionMode']);
$refreshPageLinks = is_array($defaultLinks ?? null) ? $defaultLinks : [];
$refreshBaseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
$refreshLanguagePrefix = ($CCpu->lang ?? '') !== ($CCpu->mainLang ?? '') ? rawurlencode((string) $CCpu->lang) . '/' : '';
$refreshPreviewUrl = static function ($productionUrl) use ($refreshBaseUrl, $refreshProductionMode): string {
    if ($refreshProductionMode) {
        return (string) $productionUrl;
    }
    $path = (string) parse_url((string) $productionUrl, PHP_URL_PATH);
    $query = (string) parse_url((string) $productionUrl, PHP_URL_QUERY);
    return $path !== '' ? $refreshBaseUrl . '/blue-theme-test.php/' . ltrim($path, '/') . ($query !== '' ? '?' . $query : '') : '#';
};
if (!$refreshProductionMode) {
    $refreshPageLinks['destinations'] = $refreshBaseUrl . '/' . $refreshLanguagePrefix . 'destinations-refresh-test/';
    $refreshPageLinks['morecity'] = $refreshBaseUrl . '/' . $refreshLanguagePrefix . 'cities-refresh-test/';
    foreach (['faq', 'booknow', 'contact', 'blog'] as $refreshPreviewKey) {
        if (!empty($defaultLinks[$refreshPreviewKey])) {
            $refreshPageLinks[$refreshPreviewKey] = $refreshPreviewUrl($defaultLinks[$refreshPreviewKey]);
        }
    }
}
// $$$$$ REFRESH PRODUCTION HOMEPAGE LINKS END

if (!function_exists('grandlane_home_test_icon')) {
    function grandlane_home_test_icon(string $name): string
    {
        $icons = [
            'plane' => '✈',
            'clock' => '◷',
            'globe' => '◎',
            'shield' => '✓',
            'check' => '✓',
            'star' => '★',
            // 'phone' => '☎',
            'phone' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone h-4 w-4" aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>',
            'arrow' => '→',
        ];

        // $$$$$ Allow known inline SVG icons to render while keeping text icons escaped.
        $icon = (string) ($icons[$name] ?? '•');
        $iconMarkup = strpos(ltrim($icon), '<svg ') === 0 ? $icon : htmlspecialchars($icon, ENT_QUOTES, 'UTF-8');

        return '<span class="gl-icon" aria-hidden="true">' . $iconMarkup . '</span>';
    }
}

if (!function_exists('grandlane_home_test_term')) {
    function grandlane_home_test_term(string $key, string $fallback): string
    {
        // $$$$$ Decode stored entities before escaping so live language strings do not print as &#39; or &amp;.
        return htmlspecialchars(html_entity_decode((string) ($GLOBALS['ar_define_langterms'][$key] ?? $fallback), ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('grandlane_home_refresh_term')) {
    function grandlane_home_refresh_term(array $content, string $key, string $fallback = ''): string
    {
        // $$$$$ Fixed refresh copy resolves from the active-language dictionary payload before using its English fallback.
        $value = $content['terms'][$key]['value'] ?? $fallback;
        return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('grandlane_home_refresh_rich_term')) {
    function grandlane_home_refresh_rich_term(array $content, string $key, string $fallback = ''): string
    {
        // $$$$$ Escape every translated character first, then restore only exact, attribute-free content tags.
        $value = (string) ($content['terms'][$key]['value'] ?? $fallback);
        for ($pass = 0; $pass < 3; $pass++) {
            $decoded = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $value) {
                break;
            }
            $value = $decoded;
        }

        $escaped = htmlspecialchars($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $encodedTags = ['&lt;p&gt;', '&lt;/p&gt;', '&lt;ul&gt;', '&lt;/ul&gt;', '&lt;ol&gt;', '&lt;/ol&gt;', '&lt;li&gt;', '&lt;/li&gt;', '&lt;strong&gt;', '&lt;/strong&gt;', '&lt;em&gt;', '&lt;/em&gt;', '&lt;br&gt;', '&lt;br /&gt;'];
        $safeTags = ['<p>', '</p>', '<ul>', '</ul>', '<ol>', '</ol>', '<li>', '</li>', '<strong>', '</strong>', '<em>', '</em>', '<br>', '<br>'];

        return str_ireplace($encodedTags, $safeTags, $escaped);
    }
}

if (!function_exists('grandlane_home_refresh_excerpt')) {
    function grandlane_home_refresh_excerpt(string $value, int $limit = 180): string
    {
        // $$$$$ Admin rich text is reduced to clean card copy and escaped at its final output location.
        $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8')));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
            return rtrim(mb_substr($text, 0, $limit - 3, 'UTF-8')).'...';
        }
        return strlen($text) > $limit ? rtrim(substr($text, 0, $limit - 3)).'...' : $text;
    }
}

if (!function_exists('grandlane_home_refresh_plain_text')) {
    function grandlane_home_refresh_plain_text($value): string
    {
        // $$$$$ Decode stored rich-text entities before removing markup so editor HTML never prints as visible tags.
        $text = (string) $value;
        for ($pass = 0; $pass < 3; $pass++) {
            $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $text) {
                break;
            }
            $text = $decoded;
        }

        return trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
    }
}

$services = [
    ['plane', 'Airport transfers', 'Flight-tracked pickups at ZRH, GVA, BSL and beyond. 60 minutes complimentary wait time included.'],
    ['clock', 'By the hour', 'Keep your chauffeur on standby for meetings, tours, or events. Book from three hours upwards.'],
    ['globe', 'Intercity & Alpine', 'Direct rides between Zurich, Geneva, Zermatt, St. Moritz and any address across the Alps.'],
    ['shield', 'Corporate & events', 'Dedicated account management, consolidated billing, and multi-vehicle coordination.'],
];

$fleetFallback = [
    ['Business Class', 'Mercedes E-Class', '3 passengers · 2 bags'],
    ['First Class', 'Mercedes S-Class', '3 passengers · 2 bags'],
    ['Business Van', 'Mercedes V-Class', '7 passengers · 7 bags'],
];

$reviews = [
    ['Roland Veres', grandlane_home_test_term('MSG_ALL_CR2', 'Excellent service, punctual driver and a comfortable ride.')],
    ['Thomas Larsen', grandlane_home_test_term('MSG_ALL_CR3', 'A premium transfer experience from booking to arrival.')],
    ['Lorand Birta', grandlane_home_test_term('MSG_ALL_CR4', 'Professional chauffeur, clean vehicle and smooth communication.')],
    ['Hunor Veres', grandlane_home_test_term('MSG_ALL_CR6', 'Reliable airport pickup and a very comfortable journey.')],
];

// $$$$$ Supporting review metadata recreates the reference card footer without replacing existing review names or text.
$reviewDetails = [
    ['Zurich → Zermatt', '2 weeks ago'],
    ['Business traveller', '1 month ago'],
    ['Geneva airport', '3 months ago'],
    ['St. Moritz weekend', '5 months ago'],
];

$faqs = [
    ['What happens if my flight is delayed?', 'We monitor arrivals and adjust pickup timing. Airport bookings include 60 minutes of complimentary wait time.'],
    ['Are the prices fixed?', 'Yes. Confirmed quotes are fixed unless the route, service duration, or stops change.'],
    ['Can I book multiple stops or a full-day itinerary?', 'Yes. Use hourly hire for flexible itineraries, events, roadshows and multi-stop journeys.'],
    ['Do you offer corporate accounts?', 'Yes. We support consolidated billing, recurring bookings and multi-vehicle coordination.'],
];

$cityNames = ['Zurich', 'Geneva', 'Basel', 'Bern', 'Lucerne', 'Zermatt', 'St. Moritz', 'Interlaken', 'Lausanne', 'Lugano', 'Davos', 'Gstaad'];

// $$$$$ Scroll-linked Grandlane experience section content from the blue refresh reference.
$experienceImageUrls = [
    $GLOBALS['weburl'] . 'upload/home/experience/the-professional-welcome.png',
    $GLOBALS['weburl'] . 'upload/home/experience/safety.png',
    $GLOBALS['weburl'] . 'upload/home/experience/comfort.png',
]; // $$$$$ Server-hosted experience images follow the same public web-root pattern as the homepage hero video.
$experienceItems = [
    [
        'title' => 'A welcome like no other',
        'description' => 'The door is opened for you. Your luggage is stowed. Everything is taken care of before you ask.',
        'image' => $experienceImageUrls[0],
        'alt' => 'Chauffeur opening the door of a luxury black car',
    ],
    [
        'title' => 'You set the tone',
        'description' => 'Sit back and relax. Music, temperature and pace are adjusted to your preferences — not ours.',
        'image' => $experienceImageUrls[1],
        'alt' => 'Calm luxury vehicle interior prepared for a private passenger',
    ],
    [
        'title' => 'Recharge your batteries',
        'description' => 'Stay connected on the go with universal chargers, onboard Wi-Fi, still water and the day\'s papers.',
        'image' => $experienceImageUrls[2],
        'alt' => 'Luxury chauffeur beside a black car ready for a guest',
    ],
];

// $$$$$ Footer-prelude content for contact, journal, and social feed sections from the blue refresh reference.
$journalStories = [
    [
        'category' => 'Travel guide',
        'date' => 'May 12, 2026',
        'title' => 'A weekend in Zermatt: chauffeured from Zurich to the Matterhorn',
        'description' => 'How to plan a low-stress alpine escape with private transfers, mountain-view suites and the best table with a view.',
        'image' => 'https://images.unsplash.com/photo-1454496522488-7a8e488e8606?auto=format&fit=crop&w=1200&q=82',
        'url' => $refreshPageLinks['blog'] ?? '#', // $$$$$ Fallback journal cards enter the isolated blue blog listing.
    ],
    [
        'category' => 'Business travel',
        'date' => 'April 28, 2026',
        'title' => 'Flying into ZRH: the smoothest arrival routine for executives',
        'description' => 'Fast-track, meet-and-greet, and a quiet S-Class waiting kerbside - the arrival ritual our corporate clients swear by.',
        'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=82',
        'url' => $refreshPageLinks['blog'] ?? '#', // $$$$$ Fallback journal cards enter the isolated blue blog listing.
    ],
    [
        'category' => 'Lifestyle',
        'date' => 'March 15, 2026',
        'title' => 'Switzerland by season: where to be driven, and when',
        'description' => 'From spring vineyards along Lake Geneva to winter fondue in Gstaad - a chauffeur\'s calendar of the country.',
        'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=82',
        'url' => $refreshPageLinks['blog'] ?? '#', // $$$$$ Fallback journal cards enter the isolated blue blog listing.
    ],
];

// $$$$$ Normalize controller data once so the refreshed markup can remain presentation-focused.
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
// $$$$$ Review context and age labels resolve after the active-language payload has been normalized.
$reviewDetails = [
    [html_entity_decode((string) ($homeContent['terms']['review_context_1']['value'] ?? 'Zurich to Zermatt'), ENT_QUOTES, 'UTF-8'), html_entity_decode((string) ($homeContent['terms']['review_age_1']['value'] ?? '2 weeks ago'), ENT_QUOTES, 'UTF-8')],
    [html_entity_decode((string) ($homeContent['terms']['review_context_2']['value'] ?? 'Business traveller'), ENT_QUOTES, 'UTF-8'), html_entity_decode((string) ($homeContent['terms']['review_age_2']['value'] ?? '1 month ago'), ENT_QUOTES, 'UTF-8')],
    [html_entity_decode((string) ($homeContent['terms']['review_context_3']['value'] ?? 'Geneva airport'), ENT_QUOTES, 'UTF-8'), html_entity_decode((string) ($homeContent['terms']['review_age_3']['value'] ?? '3 months ago'), ENT_QUOTES, 'UTF-8')],
    [html_entity_decode((string) ($homeContent['terms']['review_context_4']['value'] ?? 'St. Moritz weekend'), ENT_QUOTES, 'UTF-8'), html_entity_decode((string) ($homeContent['terms']['review_age_4']['value'] ?? '5 months ago'), ENT_QUOTES, 'UTF-8')],
];
$serviceIcons = ['plane', 'clock', 'globe', 'shield'];
if (!empty($homeServices)) {
    $services = [];
    foreach ($homeServices as $index => $serviceRecord) {
        $services[] = [
            'icon' => $serviceIcons[$index % count($serviceIcons)],
            'title' => (string) ($serviceRecord['title'] ?? ''),
            'description' => grandlane_home_refresh_excerpt((string) ($serviceRecord['text'] ?? '')),
            'url' => (string) ($serviceRecord['staged_url'] ?? ($serviceRecord['url'] ?? '#contact')), // $$$$$ Refresh homepage service cards use localized services-refresh-test slugs during staged verification.
            'image' => (string) ($serviceRecord['image_url'] ?? ''),
            'image_alt' => (string) ($serviceRecord['image_alt'] ?? ($serviceRecord['title'] ?? '')),
        ];
    }
} else {
    // $$$$$ Existing visual service copy remains available when admin records are unavailable.
    $services = array_map(static function ($service, $index) use ($serviceIcons) {
        return ['icon' => $service[0], 'title' => $service[1], 'description' => $service[2], 'url' => '#contact', 'image' => '', 'image_alt' => $service[1]];
    }, $services, array_keys($services));
}

if (!empty($homeExperience)) {
    // $$$$$ Controller experience records replace, but do not remove, the visual fallback slides above.
    $experienceItems = $homeExperience;
}

// $$$$$ The three approved server images remain authoritative when localized controller records provide the slide copy.
foreach ($experienceItems as $experienceIndex => &$experienceItem) {
    if (isset($experienceImageUrls[$experienceIndex])) {
        $experienceItem['image'] = $experienceImageUrls[$experienceIndex];
    }
}
unset($experienceItem);

if (!empty($homeFaqs)) {
    $faqs = array_map(static function ($faq) {
        return [(string) ($faq['title'] ?? ''), grandlane_home_refresh_excerpt((string) ($faq['text'] ?? ''), 360)];
    }, $homeFaqs);
}

$cityItems = [];
if (!empty($homeCities)) {
    foreach ($homeCities as $city) {
        $cityItems[] = ['title' => (string) ($city['title'] ?? ''), 'url' => (string) ($city['url'] ?? '#contact')];
    }
} else {
    foreach ($cityNames as $cityName) {
        $cityItems[] = ['title' => $cityName, 'url' => '#contact'];
    }
}

if (!empty($homeArticles)) {
    $journalStories = [];
    foreach ($homeArticles as $article) {
        $articleDate = !empty($article['date']) ? strtotime((string) $article['date']) : false;
        $journalStories[] = [
            'category' => (string) ($homeContent['terms']['journal_eyebrow']['value'] ?? 'Journal'),
            // $$$$$ ISO-style output is language-neutral and avoids hardcoded English month names.
            'date' => $articleDate ? date('Y-m-d', $articleDate) : '',
            'title' => (string) (($article['page_title'] ?? '') ?: ($article['title'] ?? '')),
            'description' => grandlane_home_refresh_excerpt((string) ($article['summary'] ?? '')),
            'image' => (string) ($article['image_url'] ?? ''),
            'url' => !empty($article['url']) ? $refreshPreviewUrl((string) $article['url']) : (string) ($refreshPageLinks['blog'] ?? '#'), // $$$$$ Admin article cards open the matching localized blue-theme detail preview.
        ];
    }
}

// $$$$$ Use admin service media for the supporting journeys when available, retaining the existing image URLs as fallbacks.
$doorService = $services[0] ?? ['title' => '', 'image' => '', 'image_alt' => ''];
$hourlyService = $services[1] ?? $doorService;
$businessService = $services[2] ?? $hourlyService;
$doorImage = $doorService['image'] ?? '';
$hourlyImage = $hourlyService['image'] ?? '';
$doorImage = $doorImage !== '' ? $doorImage : 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?auto=format&fit=crop&w=1400&q=80';
$hourlyImage = $hourlyImage !== '' ? $hourlyImage : 'https://images.unsplash.com/photo-1600661653561-629509216228?auto=format&fit=crop&w=1400&q=80';
$businessImage = $businessService['image'] ?? '';
$businessImage = $businessImage !== '' ? $businessImage : 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80';

// $$$$$ Preserve the existing zigzag content until dashboard records are activated.
/*
$journeyHighlights = [
    [
        'image_side' => 'left',
        'image_url' => $doorImage,
        'image_alt' => $doorService['image_alt'] ?: $doorService['title'],
        'eyebrow' => html_entity_decode((string) ($homeContent['terms']['door_eyebrow']['value'] ?? 'Door-to-door'), ENT_QUOTES, 'UTF-8'),
        'title' => html_entity_decode((string) ($homeContent['terms']['door_title']['value'] ?? 'From the lobby to the runway, seamlessly.'), ENT_QUOTES, 'UTF-8'),
        'description' => html_entity_decode((string) ($homeContent['terms']['door_description']['value'] ?? 'Your chauffeur arrives ahead of time, greets you by name, and handles the luggage. Complimentary wait time is included.'), ENT_QUOTES, 'UTF-8'),
        'bullets' => [
            html_entity_decode((string) ($homeContent['terms']['meet_greet']['value'] ?? 'Meet and greet included'), ENT_QUOTES, 'UTF-8'),
            html_entity_decode((string) ($homeContent['terms']['flight_tracking']['value'] ?? 'Live flight tracking'), ENT_QUOTES, 'UTF-8'),
            html_entity_decode((string) ($homeContent['terms']['silent_ride']['value'] ?? 'Silent-ride option'), ENT_QUOTES, 'UTF-8'),
        ],
    ],
    [
        'image_side' => 'right',
        'image_url' => $hourlyImage,
        'image_alt' => $hourlyService['image_alt'] ?: $hourlyService['title'],
        'eyebrow' => html_entity_decode((string) ($homeContent['terms']['hourly_eyebrow']['value'] ?? 'By the hour'), ENT_QUOTES, 'UTF-8'),
        'title' => html_entity_decode((string) ($homeContent['terms']['hourly_title']['value'] ?? 'A moving office. Or a rolling quiet room.'), ENT_QUOTES, 'UTF-8'),
        'description' => html_entity_decode((string) ($homeContent['terms']['hourly_description']['value'] ?? 'Arrive without a timeline problem. Keep the chauffeur with you for meetings, hotel stops and late schedule changes.'), ENT_QUOTES, 'UTF-8'),
        'bullets' => [
            html_entity_decode((string) ($homeContent['terms']['wifi_chargers']['value'] ?? 'High-speed Wi-Fi and chargers'), ENT_QUOTES, 'UTF-8'),
            html_entity_decode((string) ($homeContent['terms']['water']['value'] ?? 'Still or sparkling water'), ENT_QUOTES, 'UTF-8'),
            html_entity_decode((string) ($homeContent['terms']['newspapers']['value'] ?? 'Newspapers on request'), ENT_QUOTES, 'UTF-8'),
        ],
    ],
];
*/

$journeyHighlights = [];

if (!empty($homeJourneyHighlights)) {
    // $$$$$ Dashboard records replace the fallback collection only when active records exist.
    $journeyHighlights = [];
    foreach ($homeJourneyHighlights as $highlight) {
        $journeyHighlights[] = [
            'image_side' => ($highlight['image_side'] ?? 'left') === 'right' ? 'right' : 'left',
            'image_url' => (string) (($highlight['image_url'] ?? '') ?: $doorImage),
            'image_alt' => grandlane_home_refresh_plain_text(($highlight['image_alt'] ?? '') ?: ($highlight['title'] ?? '')),
            'eyebrow' => grandlane_home_refresh_plain_text($highlight['eyebrow'] ?? ''),
            'title' => grandlane_home_refresh_plain_text($highlight['title'] ?? ''),
            'description' => grandlane_home_refresh_plain_text($highlight['description'] ?? ''),
            'bullets' => array_values(array_filter([
                grandlane_home_refresh_plain_text($highlight['bullet_1'] ?? ''),
                grandlane_home_refresh_plain_text($highlight['bullet_2'] ?? ''),
                grandlane_home_refresh_plain_text($highlight['bullet_3'] ?? ''),
            ], static function ($bullet) { return trim($bullet) !== ''; })),
        ];
    }
}
?>

<?php $this->push('meta'); ?>
<?php
// $$$$$ Production metadata has one source: the existing multilingual page record and shared meta partial.
$homeMetaData = is_array($pageData ?? null) ? $pageData : [];
$homeMetaData['page_title'] = trim((string) ($homeMetaData['page_title'] ?? '')) !== '' ? $homeMetaData['page_title'] : ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer');
$homeMetaData['meta_d'] = trim((string) ($homeMetaData['meta_d'] ?? '')) !== '' ? $homeMetaData['meta_d'] : grandlane_home_refresh_plain_text($homeContent['terms']['hero_description']['value'] ?? '');
$homeMetaData['meta_k'] = (string) ($homeMetaData['meta_k'] ?? '');
foreach (['page_title', 'meta_d', 'meta_k'] as $homeMetaKey) {
    $homeMetaData[$homeMetaKey] = htmlspecialchars(grandlane_home_refresh_plain_text($homeMetaData[$homeMetaKey] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
} // $$$$$ Decode stored entities and escape homepage metadata exactly once before the legacy meta renderer outputs it.
$this->insert('partials/meta/meta', ['page_data' => $homeMetaData, 'image' => $GLOBALS['logoimage']]);
?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<link rel="shortcut icon" href="<?= $GLOBALS['weburl']; ?>images/favicon.svg" />

<!--<link rel="preconnect" href="https://fonts.googleapis.com">-->
<!--<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>-->
<link rel="dns-prefetch" href="https://maps.googleapis.com">

<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css" />

<?php /* ?> 
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css" />
<?php */ ?> 
<link rel="stylesheet"
      href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css"
      media="print"
      onload="this.onload=null;this.media='all'">
<noscript>
    <link rel="stylesheet"
          href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css">
</noscript>

    <?php /* $$$$$ Cache-bust the home booking Places dropdown enhancement while the test page is under active development. */ ?>
    <link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260905-local-gallery-1" rel="stylesheet" type="text/css" /><!-- $$$$$ Cache-bust the local gallery conversion. -->
<link rel="preload" href="https://grandlanetransfer.com/css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://grandlanetransfer.com/css/datetimepicker/jquery.datetimepicker.css"></noscript>
<?php $this->end(); ?>

<main class="grandlane-page">
    <?php $this->insert('partials/home-refresh/hero', ['layout' => $this, 'link' => $refreshPageLinks, 'homeContent' => $homeContent]); // $$$$$ Header FAQ and Contact links stay inside the staged blue experience. ?>

    <?php // $this->insert('partials/home-refresh/top-airports', ['topairport' => $topairport, 'homeContent' => $homeContent, 'defaultLinks' => $refreshPageLinks]); ?>

    <?php $this->insert('partials/home-refresh/switzerland-airports', ['airports' => $homeSwissAirports ?? [], 'homeContent' => $homeContent, 'defaultLinks' => $refreshPageLinks]); // $$$$$ Replace the displayed section without deleting or uncommenting the retained top-airports insertion. ?>

    <?php $this->insert('partials/home-refresh/services', ['services' => $services, 'homeContent' => $homeContent]); ?>

    <?php $this->insert('partials/home-refresh/journey-highlights', ['journeyHighlights' => $journeyHighlights]); ?>

    <?php $this->insert('partials/home-refresh/fleet', ['cars' => $cars, 'fleetFallback' => $fleetFallback, 'homeContent' => $homeContent, 'defaultLinks' => $refreshPageLinks]); // $$$$$ Fleet booking actions open the blue booking page. ?>

    <?php $this->insert('partials/home-refresh/experience', ['experienceItems' => $experienceItems, 'businessImage' => $businessImage, 'homeContent' => $homeContent]); ?>

    <?php $this->insert('partials/home-refresh/reviews-destinations', ['reviews' => $reviews, 'reviewDetails' => $reviewDetails, 'cityItems' => $cityItems, 'homeContent' => $homeContent, 'defaultLinks' => $refreshPageLinks]); // $$$$$ All-destinations action opens the localized refresh directory. ?>

    <?php $this->insert('partials/home-refresh/conversion-faq', ['faqs' => $faqs, 'homeContent' => $homeContent, 'defaultLinks' => $refreshPageLinks]); // $$$$$ FAQ View All opens the blue FAQ page. ?>

    <?php $this->insert('partials/home-refresh/contact', ['homeContent' => $homeContent]); ?>

    <?php $this->insert('partials/home-refresh/journal-social', ['journalStories' => $journalStories, 'homeContent' => $homeContent, 'defaultLinks' => $refreshPageLinks]); // $$$$$ Journal listing and article links stay in the blue preview namespace. ?>

    <?php $this->insert('partials/footer-new', ['homeContent' => $homeContent, 'services' => $services, 'link' => $refreshPageLinks]); // $$$$$ New footer receives the same staged destinations, FAQ, booking, contact, and blog routes. ?>

    <?php $this->insert('partials/home-structured-data', ['homeServices' => $homeServices ?? [], 'homeCities' => $homeCities ?? [], 'homeFaqs' => $homeFaqs ?? [], 'pageData' => $homeMetaData]); // $$$$$ Preserve homepage schema with localized production values. ?>
</main>

<?php 
/*
$this->push('scriptsbottom'); ?>
<!-- $$$$$ Booking dependency load order mirrors templates/home.php before partial/common booking scripts execute. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<?php $this->end(); ?>

<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Dependency scripts were moved to scriptsbottom above so the booking partial can execute after them. -->
<!-- $$$$$ Cache-bust the home booking Places dropdown enhancement while the test page is under active development. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Cache-bust shared image fallbacks plus mobile booking controls. -->
<?php $this->end(); 
*/
?>

<?php $this->push('scriptsbottom'); ?>
<script defer src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script>
<script defer src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script>
<script defer src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script>
<script defer src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<script defer src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<script defer src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20261214-defer-1"></script>
<?php $this->end(); ?>
