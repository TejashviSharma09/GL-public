<?php

global $CCpu;

// $$$$$ Existing homepage schema types now consume the active-language production metadata and admin-backed homepage records.
$schemaPageData = is_array($pageData ?? null) ? $pageData : [];
$schemaServices = is_array($homeServices ?? null) ? $homeServices : [];
$schemaCities = is_array($homeCities ?? null) ? $homeCities : [];
$schemaFaqs = is_array($homeFaqs ?? null) ? $homeFaqs : [];
$schemaBaseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/').'/';
$schemaCanonicalUrl = (string) ($GLOBALS['currentURL'] ?? $schemaBaseUrl);
$schemaSiteName = (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer');
$schemaDescription = trim((string) ($schemaPageData['meta_d'] ?? ''));
$schemaLogo = (string) ($GLOBALS['logoimage'] ?? ($schemaBaseUrl.'images/grandlane-transfer-banner-image-schema.webp'));

$schemaPlainText = static function ($value): string {
    $decoded = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string) preg_replace('/\s+/u', ' ', strip_tags($decoded)));
};
$schemaAbsoluteUrl = static function ($url) use ($schemaBaseUrl): string {
    $url = trim((string) $url);
    if ($url === '' || $url === '#') {
        return $schemaBaseUrl;
    }
    if (preg_match('~^https?://~i', $url)) {
        return $url;
    }
    return rtrim($schemaBaseUrl, '/').'/'.ltrim($url, '/');
};

$schemaAreas = ['Switzerland', 'Europe'];
foreach ($schemaCities as $schemaCity) {
    $cityName = $schemaPlainText($schemaCity['title'] ?? '');
    if ($cityName !== '') {
        $schemaAreas[] = $cityName;
    }
}
$schemaAreas = array_values(array_unique($schemaAreas));

$schemaOffers = [];
foreach ($schemaServices as $schemaService) {
    $serviceName = $schemaPlainText($schemaService['title'] ?? '');
    if ($serviceName === '') {
        continue;
    }
    $schemaOffers[] = [
        '@type' => 'Offer',
        'url' => $schemaAbsoluteUrl($schemaService['schema_url'] ?? ($schemaService['url'] ?? '')), // $$$$$ Keep indexed homepage schema on production service canonicals while visual cards use staged routes.
        'itemOffered' => [
            '@type' => 'Service',
            'name' => $serviceName,
            'description' => $schemaPlainText($schemaService['text'] ?? ''),
        ],
    ];
}

$schemaLanguages = [];
foreach (($CCpu->langList ?? []) as $languageCode => $languageTitle) {
    $schemaLanguages[] = (string) $languageTitle;
}
if (!$schemaLanguages) {
    $schemaLanguages[] = strtoupper((string) ($CCpu->lang ?? 'en'));
}

$organizationSchema = [
    '@context' => 'https://schema.org',
    '@type' => ['LocalBusiness'],
    '@id' => rtrim($schemaCanonicalUrl, '/').'#organization',
    'url' => $schemaCanonicalUrl,
    'name' => $schemaSiteName,
    'description' => $schemaDescription,
    'logo' => $schemaLogo,
    'image' => [$schemaLogo],
    'sameAs' => [
        'https://www.facebook.com/GrandLane-Transfer-101879605700872',
        'https://www.instagram.com/grandlanetransfers/',
        'https://x.com/SwissGrandlane',
        'https://www.linkedin.com/company/grandlanetransfer/',
        'https://vk.com/grandlanetransfer',
    ],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Ackerstrasse 23',
        'addressLocality' => 'Kloten',
        'addressRegion' => 'Zurich',
        'postalCode' => '8302',
        'addressCountry' => 'CH',
    ],
    'telephone' => '+41 78 828 58 35',
    'email' => 'info@grandlanetransfer.com',
    'contactPoint' => [[
        '@type' => 'ContactPoint',
        'telephone' => '+41 78 828 58 35',
        'contactType' => 'Customer Service',
        'availableLanguage' => $schemaLanguages,
    ]],
    'priceRange' => '$$',
    "currenciesAccepted"=> "CHF, EUR, GBP, USD", 
    'areaServed' => $schemaAreas,
    'makesOffer' => $schemaOffers,
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'opens' => '00:00',
        'closes' => '23:59',
    ]],
];

$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script type="application/ld+json"><?= json_encode($organizationSchema, $jsonFlags); ?></script>
<?php
$faqEntities = [];
foreach ($schemaFaqs as $schemaFaq) {
    $question = $schemaPlainText($schemaFaq['title'] ?? '');
    $answer = $schemaPlainText($schemaFaq['text'] ?? '');
    if ($question === '' || $answer === '') {
        continue;
    }
    $faqEntities[] = [
        '@type' => 'Question',
        'name' => $question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
    ];
}
if ($faqEntities):
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntities];
?>
<script type="application/ld+json"><?= json_encode($faqSchema, $jsonFlags); ?></script>
<?php endif; ?>
