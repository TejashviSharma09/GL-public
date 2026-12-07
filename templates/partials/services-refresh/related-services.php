<?php
// $$$$$ Related service cards render only controller-validated localized staged URLs.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$services = is_array($services ?? null) ? $services : [];
?>
<?php if (!empty($services)): ?>
<section class="gl-section gl-airport-related gl-service-related" aria-labelledby="related-services-title">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'related_services_eyebrow', 'More services'); ?></p>
            <h2 id="related-services-title"><?= grandlane_refresh_term($content, 'related_services_title', 'Explore more ways to travel.'); ?></h2>
        </div>
        <ul class="gl-airport-related__grid">
            <?php foreach ($services as $relatedService): ?>
                <li>
                    <a href="<?= htmlspecialchars((string) ($relatedService['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="gl-airport-related__icon"><?= grandlane_refresh_icon('star'); ?></span>
                        <span><?= htmlspecialchars(grandlane_refresh_plain_text($relatedService['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="gl-airport-related__arrow"><?= grandlane_refresh_icon('arrow'); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>
