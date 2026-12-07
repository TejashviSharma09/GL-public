<?php
// $$$$$ CollectionPage, BreadcrumbList, and three independent ItemLists reference production URLs exclusively.
$seo = is_array($seo ?? null) ? $seo : [];
$sources = ['cities' => $cities ?? [], 'intercity-rides' => $intercities ?? [], 'services' => $services ?? []];
$canonical = trim((string) ($seo['canonical'] ?? ''));
if ($canonical === '') { return; }
$graph = [[
    '@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Grandlane Transfer', 'item' => (string) ($seo['home_url'] ?? '')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => grandlane_refresh_plain_text($seo['page_name'] ?? 'Cities'), 'item' => $canonical],
    ],
]];
$mainEntities = [];
foreach ($sources as $sourceKey => $records) {
    $items = []; $position = 1;
    foreach ((array) $records as $record) {
        $name = grandlane_refresh_plain_text($record['title'] ?? '');
        $url = trim((string) ($record['production_url'] ?? ''));
        if ($name !== '' && $url !== '') { $items[] = ['@type' => 'ListItem', 'position' => $position++, 'name' => $name, 'url' => $url]; }
    }
    $id = $canonical . '#' . $sourceKey;
    $graph[] = ['@type' => 'ItemList', '@id' => $id, 'name' => ucwords(str_replace('-', ' ', $sourceKey)), 'numberOfItems' => count($items), 'itemListElement' => $items];
    $mainEntities[] = ['@id' => $id];
}
$collection = ['@type' => 'CollectionPage', '@id' => $canonical . '#webpage', 'url' => $canonical, 'name' => grandlane_refresh_plain_text($seo['page_name'] ?? 'Cities'), 'breadcrumb' => ['@id' => $canonical . '#breadcrumb'], 'mainEntity' => $mainEntities];
if (!empty($seo['description'])) { $collection['description'] = grandlane_refresh_plain_text($seo['description']); }
array_splice($graph, 1, 0, [$collection]);
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], $jsonFlags); ?></script>
