<?php
$content = is_array($content ?? null) ? $content : ['terms' => []];
$links = is_array($links ?? null) ? $links : [];
if (empty($links)) {
    foreach ((array) ($airports ?? []) as $relatedAirport) {
        $links[] = ['label' => grandlane_refresh_plain_text($relatedAirport['title'] ?? ''), 'url' => $relatedAirport['url'] ?? '#booking-form'];
    }
}
?>
<?php if (!empty($links)): ?>
<section class="gl-section gl-airport-explore">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'explore_eyebrow', 'Explore'); ?></p>
            <h2><?= grandlane_refresh_term($content, 'explore_title', 'Nearby towns and onward journeys.'); ?></h2>
        </div>
        <div class="gl-airport-explore__links">
            <?php foreach ($links as $route): ?>
                <a href="<?= htmlspecialchars((string) (($route['url'] ?? '') ?: '#booking-form'), ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars((string) ($route['label'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
