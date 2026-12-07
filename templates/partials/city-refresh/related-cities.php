<?php
// $$$$$ Related cities use a simple text-only list of controller-resolved current-language named staging URLs.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$cities = is_array($cities ?? null) ? $cities : [];
?>
<?php if ($cities): ?>
<section class="gl-section gl-related-cities"><div class="gl-container"><div class="gl-section__intro"><p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'related_eyebrow', 'More destinations'); ?></p><h2><?= grandlane_refresh_term($content, 'related_title', 'Explore more city transfers.'); ?></h2></div><ul class="gl-related-cities__list"><?php foreach ($cities as $record): $title = grandlane_refresh_plain_text($record['title'] ?? ''); $url = trim((string) ($record['url'] ?? '')); if ($title === '' || $url === '') { continue; } ?><li><a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></li><?php endforeach; ?></ul></div></section>
<?php endif; ?>
