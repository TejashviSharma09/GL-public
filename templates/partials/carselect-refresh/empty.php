<?php
// $$$$$ Carselect refresh empty state: keeps step 2 renderable when ws_cars has no active vehicle.
// Mirrors the fleet refresh empty copy pattern without creating a booking dead end.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$link = is_array($link ?? null) ? $link : [];
$contactUrl = (string) ($link['contact'] ?? '#contact');
?>
<div class="gl-carselect-empty">
    <h2><?= grandlane_carselect_term($content, 'empty_title', 'Our vehicles are being updated'); ?></h2>
    <p><?= grandlane_carselect_term($content, 'empty_text', ''); ?></p>
    <a class="gl-carselect-empty__action" href="<?= htmlspecialchars($contactUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_carselect_term($content, 'empty_action', 'Contact our concierge'); ?></a>
</div>
