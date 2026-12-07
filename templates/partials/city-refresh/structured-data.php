<?php
// $$$$$ City Service, breadcrumb, and visible FAQ schema reference production URLs and controller-filtered records only.
$seo = is_array($seo ?? null) ? $seo : [];
$city = is_array($city ?? null) ? $city : [];
$faqs = is_array($faqs ?? null) ? $faqs : [];
$canonical = trim((string) ($seo['canonical'] ?? ''));
$homeUrl = trim((string) ($seo['home_url'] ?? ''));
$cityName = grandlane_refresh_plain_text($seo['city_name'] ?? ($city['city_name'] ?? ''));
if ($canonical === '' || $homeUrl === '' || $cityName === '') { return; }
$service = ['@type' => 'Service', '@id' => $canonical . '#service', 'name' => $cityName, 'serviceType' => grandlane_refresh_plain_text($seo['service_type'] ?? 'Private city transfer'), 'url' => $canonical, 'provider' => ['@type' => 'Organization', 'name' => grandlane_refresh_plain_text($seo['site_name'] ?? 'Grandlane Transfer'), 'url' => $homeUrl, 'telephone' => '+41 78 828 58 35']];
if (!empty($seo['description'])) { $service['description'] = grandlane_refresh_plain_text($seo['description']); }
if (!empty($seo['image'])) { $service['image'] = (string) $seo['image']; }
$graph = [[
    '@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Grandlane Transfer', 'item' => $homeUrl],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Cities', 'item' => (string) ($seo['cities_url'] ?? '')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $cityName, 'item' => $canonical],
    ],
], $service];
$entities = [];
foreach ($faqs as $faq) { $question = grandlane_refresh_plain_text($faq['title'] ?? ''); $answer = grandlane_refresh_excerpt((string) ($faq['text'] ?? ''), 420); if ($question !== '' && $answer !== '') { $entities[] = ['@type' => 'Question', 'name' => $question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]]; } }
if ($entities) { $graph[] = ['@type' => 'FAQPage', '@id' => $canonical . '#faq', 'mainEntity' => $entities]; }
$jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => $graph], $jsonFlags); ?></script>
