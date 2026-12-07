<?php
// $$$$$ Airport refresh JSON-LD is built only from content and FAQs visibly rendered on the current page.
$seo = is_array($seo ?? null) ? $seo : [];
$airport = is_array($airport ?? null) ? $airport : [];
$faqs = is_array($faqs ?? null) ? $faqs : [];

$plainText = static function ($value): string {
    $decoded = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim((string) preg_replace('/\s+/u', ' ', strip_tags($decoded)));
};
$excerpt = static function ($value, int $limit = 420) use ($plainText): string {
    $text = $plainText($value);
    if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
        return rtrim(mb_substr($text, 0, $limit - 3, 'UTF-8')) . '...';
    }
    return strlen($text) > $limit ? rtrim(substr($text, 0, $limit - 3)) . '...' : $text;
};

$canonical = trim((string) ($seo['canonical'] ?? ''));
$airportName = $plainText($seo['airport_name'] ?? ($airport['title'] ?? ''));
$description = $plainText($seo['description'] ?? '');
$siteName = $plainText($seo['site_name'] ?? 'Grandlane Transfer');
$homeUrl = trim((string) ($seo['home_url'] ?? $GLOBALS['weburl'] ?? ''));
$destinationsUrl = trim((string) ($seo['destinations_url'] ?? ''));
$countryName = $plainText($seo['country_name'] ?? '');
$destinationsLabel = $plainText($seo['destinations_label'] ?? 'Destinations');
$serviceType = $plainText($seo['service_type'] ?? 'Private airport transfer');
$serviceName = $plainText($seo['service_name'] ?? ($airportName . ' ' . $serviceType));

if ($canonical === '' || $airportName === '') {
    return;
}

$breadcrumbItems = [[
    '@type' => 'ListItem',
    'position' => 1,
    'name' => 'Grandlane Transfer',
    'item' => $homeUrl,
]];
if ($destinationsUrl !== '') {
    $breadcrumbItems[] = [
        '@type' => 'ListItem',
        'position' => count($breadcrumbItems) + 1,
        'name' => $destinationsLabel,
        'item' => $destinationsUrl,
    ];
}
$breadcrumbItems[] = [
    '@type' => 'ListItem',
    'position' => count($breadcrumbItems) + 1,
    'name' => $airportName,
    'item' => $canonical,
];

$service = [
    '@type' => 'Service',
    '@id' => $canonical . '#service',
    'name' => $serviceName,
	'serviceType' => $serviceType,
    'url' => $canonical,
    'provider' => [
        '@type' => 'Organization',
        'name' => $siteName,
        'url' => $homeUrl,
        'telephone' => '+41 78 828 58 35',
    ],
];
if ($description !== '') {
    $service['description'] = $description;
}
if (!empty($seo['image'])) {
    $service['image'] = (string) $seo['image'];
}
$areasServed = array_values(array_filter([$airportName, $countryName]));
if ($areasServed) {
    $service['areaServed'] = array_map(static function ($area): array {
        return ['@type' => 'Place', 'name' => $area];
    }, $areasServed);
}

$graph = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => $breadcrumbItems,
    ],
    $service,
];

$faqEntities = [];
foreach ($faqs as $faq) {
    $question = $plainText($faq['title'] ?? '');
    $answer = $excerpt($faq['text'] ?? '', 420);
    if ($question === '' || $answer === '') {
        continue;
    }
    $faqEntities[] = [
        '@type' => 'Question',
        'name' => $question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
    ];
}
if ($faqEntities) {
    $graph[] = [
        '@type' => 'FAQPage',
        '@id' => $canonical . '#faq',
        'mainEntity' => $faqEntities,
    ];
}

$schema = ['@context' => 'https://schema.org', '@graph' => $graph];
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script type="application/ld+json"><?= json_encode($schema, $jsonFlags); ?></script>
