<?php
$content = is_array($content ?? null) ? $content : ['terms' => []];
$airports = is_array($airports ?? null) ? $airports : [];
?>
<?php if (!empty($airports)): ?>
<section class="gl-section gl-airport-related">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'related_eyebrow', 'Nearby airports'); ?></p>
            <h2><?= grandlane_refresh_term($content, 'related_title', 'More airport transfers in this country.'); ?></h2>
        </div>
        <ul class="gl-airport-related__grid">
            <?php foreach ($airports as $airport): ?>
                <?php $airportTitle = grandlane_refresh_plain_text($airport['title'] ?? ''); ?>
                <li>
                    <a href="<?= htmlspecialchars((string) ($airport['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="gl-airport-related__icon"><?= grandlane_refresh_icon('plane'); ?></span>
                        <span><?= htmlspecialchars($airportTitle, ENT_QUOTES, 'UTF-8'); ?></span>
                        <span class="gl-airport-related__arrow"><?= grandlane_refresh_icon('arrow'); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>
