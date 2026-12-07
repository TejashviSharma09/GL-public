<?php
// $$$$$ Collection, breadcrumb, and item-list schema use production canonical URLs while visible cards stay inside the staged airport namespace.
$seo = is_array($seo ?? null) ? $seo : [];
$groups = is_array($groups ?? null) ? $groups : [];
$canonical = trim((string) ($seo['canonical'] ?? ''));
$homeUrl = trim((string) ($seo['home_url'] ?? ''));
$pageName = grandlane_refresh_plain_text($seo['destinations_name'] ?? ($seo['title'] ?? 'Destinations'));
$description = grandlane_refresh_plain_text($seo['description'] ?? '');

if ($canonical === '' || $pageName === '') {
    return;
}

$items = [];
$position = 1;
foreach ($groups as $group) {
    foreach (($group['airports'] ?? []) as $airport) {
        $name = grandlane_refresh_plain_text($airport['title'] ?? '');
        $productionUrl = trim((string) ($airport['production_url'] ?? ''));
        if ($name === '' || $productionUrl === '') {
            continue;
        }
        $items[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'name' => $name,
            'url' => $productionUrl,
        ];
    }
}

$breadcrumb = [
    '@type' => 'BreadcrumbList',
    '@id' => $canonical . '#breadcrumb',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Grandlane Transfer', 'item' => $homeUrl],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $pageName, 'item' => $canonical],
    ],
];
$itemList = [
    '@type' => 'ItemList',
    '@id' => $canonical . '#destinations',
    'name' => $pageName,
    'numberOfItems' => count($items),
    'itemListElement' => $items,
];
$collectionPage = [
    '@type' => 'CollectionPage',
    '@id' => $canonical . '#webpage',
    'url' => $canonical,
    'name' => $pageName,
    'breadcrumb' => ['@id' => $canonical . '#breadcrumb'],
    'mainEntity' => ['@id' => $canonical . '#destinations'],
];
if ($description !== '') {
    $collectionPage['description'] = $description;
}

$schema = ['@context' => 'https://schema.org', '@graph' => [$breadcrumb, $collectionPage, $itemList]];
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script type="application/ld+json"><?= json_encode($schema, $jsonFlags); ?></script>
