<?php
// $$$$$ Fleet refresh slider: reuses the shared [data-gl-slider] engine, control styles and counter format.
$vehicles = is_array($vehicles ?? null) ? $vehicles : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$links = is_array($links ?? null) ? $links : [];
$sliderLabel = grandlane_fleet_term_value($content, 'fleet_slider_label', 'Grandlane fleet');
?>
<section class="gl-section gl-fleet-detail" id="fleet">
    <div class="gl-container">
        <div class="gl-slider__header">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_fleet_term($content, 'fleet_kicker', 'Our cars'); ?></p>
                <h2><?= grandlane_fleet_term($content, 'fleet_title', 'Choose your ride.'); ?></h2>
                <p><?= grandlane_fleet_term($content, 'fleet_description', ''); ?></p>
            </div>
            <?php if (count($vehicles) > 1): ?>
            <div class="gl-slider__controls">
                <button type="button" data-gl-slider-previous aria-label="<?= grandlane_fleet_term($content, 'fleet_previous', 'Previous car'); ?>">&larr;</button>
                <span class="gl-slider__status" data-gl-slider-status aria-live="polite"></span>
                <button type="button" data-gl-slider-next aria-label="<?= grandlane_fleet_term($content, 'fleet_next', 'Next car'); ?>">&rarr;</button>
            </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($vehicles)): ?>
        <div class="gl-slider gl-slider--fleet-detail" data-gl-slider data-gl-slider-delay="7000" aria-label="<?= htmlspecialchars($sliderLabel, ENT_QUOTES, 'UTF-8'); ?>" aria-roledescription="carousel">
            <div class="gl-slider__viewport" data-gl-slider-viewport>
                <div class="gl-slider__track" data-gl-slider-track>
                    <?php foreach ($vehicles as $vehicle): ?>
                        <?php $this->insert('partials/fleet-refresh/vehicle-card', ['vehicle' => $vehicle, 'content' => $content, 'links' => $links]); ?>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php if (count($vehicles) > 1): ?><div class="gl-slider__dots" data-gl-slider-dots aria-label="<?= htmlspecialchars($sliderLabel, ENT_QUOTES, 'UTF-8'); ?>"></div><?php endif; // $$$$$ Dot navigation matches the shared fleet slider used on every other refreshed page. ?>
        </div>
        <?php else: ?>
        <div class="gl-fleet-detail__empty">
            <h3><?= grandlane_fleet_term($content, 'fleet_empty_title', 'Our fleet is being updated'); ?></h3>
            <p><?= grandlane_fleet_term($content, 'fleet_empty_description', ''); ?></p>
            <a class="gl-fleet-detail__book" href="<?= htmlspecialchars((string) ($links['contact'] ?? '#booking'), ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_fleet_term($content, 'fleet_empty_action', 'Contact our concierge'); ?></a>
        </div>
        <?php endif; ?>
    </div>
</section>
