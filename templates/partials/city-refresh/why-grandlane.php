<?php
// $$$$$ City benefits and phone CTA preserve the legacy why-grandlane and videohome meaning in the refreshed visual system.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$cityName = grandlane_refresh_plain_text($city['city_name'] ?? '');
$whyTitle = str_replace('{city}', $cityName, html_entity_decode((string) ($content['terms']['why_title']['value'] ?? 'Why choose Grandlane for {city}?'), ENT_QUOTES, 'UTF-8'));
$legacyWhyTitle = trim(grandlane_refresh_plain_text(($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF9'] ?? '') . ' ' . ($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF8'] ?? ''))); // $$$$$ Retain the live city benefit heading when its translated terms are populated.
$legacyCallTitle = trim(grandlane_refresh_plain_text(($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU23'] ?? '') . ' ' . ($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU24'] ?? ''))); // $$$$$ Retain both translated halves of the live phone CTA heading.
$whyItems = [
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF4'] ?? 'Safe and convenient travel', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF10'] ?? 'Trusted chauffeurs provide safe and comfortable door-to-door travel.'],
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF2'] ?? 'No hidden charges', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF11'] ?? 'Clear pricing and secure payments with no unexpected extras.'],
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF3'] ?? 'Reach on time', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF12'] ?? 'Punctual chauffeurs keep every journey running to schedule.'],
];
?>
<section class="gl-section gl-airport-why gl-city-why">
    <div class="gl-container"><div class="gl-section__intro"><p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_term($content, 'why_eyebrow', 'Why Grandlane'); ?></p><h2><?= htmlspecialchars($legacyWhyTitle !== '' ? $legacyWhyTitle : $whyTitle, ENT_QUOTES, 'UTF-8'); ?></h2><p><?= grandlane_refresh_term($content, 'why_description', 'Safe, punctual and discreet door-to-door travel with clear pricing.'); ?></p></div>
        <div class="gl-airport-why__grid"><?php foreach ($whyItems as $item): ?><article><span class="gl-airport-why__check"><?= grandlane_refresh_icon('check'); ?></span><h3><?= htmlspecialchars(grandlane_refresh_plain_text($item['title']), ENT_QUOTES, 'UTF-8'); ?></h3><p><?= htmlspecialchars(grandlane_refresh_plain_text($item['body']), ENT_QUOTES, 'UTF-8'); ?></p></article><?php endforeach; ?></div>
    </div>
</section>
<section class="gl-city-call"><div class="gl-container gl-city-call__inner"><div><h2><?= $legacyCallTitle !== '' ? htmlspecialchars($legacyCallTitle . '!!', ENT_QUOTES, 'UTF-8') : grandlane_refresh_term($content, 'call_title', 'Your journey, arranged personally.'); ?></h2><p><?= grandlane_refresh_term($content, 'call_description', 'Our concierge team is available to help plan your city transfer.'); ?></p></div><a class="gl-button" href="tel:+41788285835"><?= grandlane_refresh_icon('phone'); ?> <?= grandlane_refresh_term($content, 'call_action', 'Book on call'); ?></a></div></section>
