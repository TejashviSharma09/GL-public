<?php
// $$$$$ Fleet refresh structured data: production-only ItemList and breadcrumb schema.
$seo = is_array($seo ?? null) ? $seo : [];
$vehicles = is_array($vehicles ?? null) ? $vehicles : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$canonical = trim((string) ($seo['canonical'] ?? ''));
$pageName = trim((string) ($seo['page_name'] ?? 'Our Fleet'));
$items = [];
foreach (array_values($vehicles) as $index => $vehicle) {
    $name = trim((string) ($vehicle['class_name'] ?? ''));
    $vehicleName = trim((string) ($vehicle['vehicle_name'] ?? ''));
    if ($name === '' && $vehicleName === '') {
        continue;
    }
    $items[] = [
        '@type' => 'ListItem',
        'position' => $index + 1,
        'item' => [
            '@type' => 'Product',
            'name' => $name !== '' ? $name : $vehicleName,
            'description' => trim((string) ($vehicle['description'] ?? '')),
            'image' => trim((string) ($vehicle['image_url'] ?? '')),
            'url' => $canonical !== '' ? $canonical . '#fleet' : '#fleet',
        ],
    ];
}
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'ItemList',
            'name' => $pageName,
            'itemListElement' => $items,
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => (string) ($seo['home_url'] ?? '')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $pageName, 'item' => $canonical],
            ],
        ],
    ],
];
?>
<?php if (!empty($items)): ?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<?php endif; ?>
