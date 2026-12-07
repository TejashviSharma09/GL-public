<?php
// $$$$$ Page-specific empty state keeps failed localization coverage useful without inventing airport links.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$links = is_array($links ?? null) ? $links : [];
?>
<div class="gl-destinations-empty" role="status">
    <span class="gl-destinations-empty__icon" aria-hidden="true"><?= grandlane_refresh_icon('globe'); ?></span>
    <h3><?= grandlane_refresh_term($content, 'empty_title', 'No destinations are available.'); ?></h3>
    <p><?= grandlane_refresh_term($content, 'empty_description', 'Please contact our concierge team to arrange your journey.'); ?></p>
    <a class="gl-button" href="<?= htmlspecialchars((string) ($links['contact'] ?? '#booking-form'), ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($content, 'empty_action', 'Contact our concierge'); ?></a>
</div>
