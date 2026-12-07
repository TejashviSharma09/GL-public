<?php
// $$$$$ Listing benefits preserve the legacy safe-travel, door-to-door, and punctuality section with refreshed cards.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$items = [
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF4'] ?? 'Safe and convenient travel', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF10'] ?? 'Trusted chauffeurs provide safe and comfortable door-to-door travel.'],
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF2'] ?? 'No hidden charges', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF11'] ?? 'Clear pricing and secure payments with no unexpected extras.'],
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF3'] ?? 'Reach on time', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF12'] ?? 'Punctual chauffeurs keep every journey running to schedule.'],
];
$legacyWhyTitle = trim(grandlane_refresh_plain_text(($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF9'] ?? '') . ' ' . ($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF8'] ?? ''))); // $$$$$ Preserve the exact dashboard heading used by the live listing when available.
?>
<section class="gl-section gl-airport-why gl-cities-why"><div class="gl-container"><div class="gl-section__intro"><p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_term($content, 'why_eyebrow', 'Why Grandlane'); ?></p><h2><?= $legacyWhyTitle !== '' ? htmlspecialchars($legacyWhyTitle, ENT_QUOTES, 'UTF-8') : grandlane_refresh_term($content, 'why_title', 'A convenient way of travelling.'); ?></h2><p><?= grandlane_refresh_term($content, 'why_description', 'Safe door-to-door travel, transparent pricing and punctual chauffeurs for every journey.'); ?></p></div><div class="gl-airport-why__grid"><?php foreach ($items as $item): ?><article><span class="gl-airport-why__check"><?= grandlane_refresh_icon('check'); ?></span><h3><?= htmlspecialchars(grandlane_refresh_plain_text($item['title']), ENT_QUOTES, 'UTF-8'); ?></h3><p><?= htmlspecialchars(grandlane_refresh_plain_text($item['body']), ENT_QUOTES, 'UTF-8'); ?></p></article><?php endforeach; ?></div></div></section>
