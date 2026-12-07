<?php
// $$$$$ Empty listing state provides a useful concierge path instead of silently omitting an unavailable source.
$content = is_array($content ?? null) ? $content : ['terms' => []];
?>
<div class="gl-city-empty">
    <h3><?= grandlane_refresh_term($content, 'empty_title', 'No entries are available.'); ?></h3>
    <p><?= grandlane_refresh_term($content, 'empty_description', 'Please contact our concierge team to arrange your journey.'); ?></p>
    <a class="gl-button" href="<?= htmlspecialchars((string) ($links['contact'] ?? 'tel:+41788285835'), ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($content, 'empty_action', 'Contact our concierge'); ?></a>
</div>
