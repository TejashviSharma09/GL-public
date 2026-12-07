<?php
// $$$$$ Service refresh JSON-LD is derived only from controller metadata and FAQs visible on this page.
$seo = is_array($seo ?? null) ? $seo : [];
$service = is_array($service ?? null) ? $service : [];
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
$serviceName = $plainText($seo['service_name'] ?? ($service['title'] ?? ''));
$homeUrl = trim((string) ($seo['home_url'] ?? ''));
if ($canonical === '' || $serviceName === '' || $homeUrl === '') {
    return; // $$$$$ Never emit partial or misleading structured data.
}

$schemaService = [
    '@type' => 'Service',
    '@id' => $canonical . '#service',
    'name' => $serviceName,
    'serviceType' => $plainText($seo['service_type'] ?? 'Private chauffeur service'),
    'url' => $canonical,
    'provider' => [
        '@type' => 'Organization',
        'name' => $plainText($seo['site_name'] ?? 'Grandlane Transfer'),
        'url' => $homeUrl,
        'telephone' => '+41 78 828 58 35',
    ],
];
if (!empty($seo['description'])) {
    $schemaService['description'] = $plainText($seo['description']);
}
if (!empty($seo['image'])) {
    $schemaService['image'] = (string) $seo['image'];
}

// $$$$$ Breadcrumb schema points at production canonical URLs even while the redesign remains staged.
$graph = [
    [
        '@type' => 'BreadcrumbList',
        '@id' => $canonical . '#breadcrumb',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Grandlane Transfer', 'item' => $homeUrl],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $serviceName, 'item' => $canonical],
        ],
    ],
    $schemaService,
];

$faqEntities = [];
foreach ($faqs as $faq) {
    $question = $plainText($faq['title'] ?? '');
    $answer = $excerpt($faq['text'] ?? '');
    if ($question !== '' && $answer !== '') {
        $faqEntities[] = [
            '@type' => 'Question',
            'name' => $question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
        ];
    }
}
if ($faqEntities) {
    $graph[] = [
        '@type' => 'FAQPage',
        '@id' => $canonical . '#faq',
        'mainEntity' => $faqEntities,
    ]; // $$$$$ FAQ schema exactly matches the service-filtered FAQ component.
}

$schema = ['@context' => 'https://schema.org', '@graph' => $graph];
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script type="application/ld+json"><?= json_encode($schema, $jsonFlags); ?></script>
