<?php
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$services = is_array($services ?? null) ? $services : [];
?>
<section class="gl-section" id="services">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'services_eyebrow', 'Our services'); ?></p>
            <h2><?= grandlane_home_refresh_term($homeContent, 'services_title', 'One chauffeur, every journey.'); ?></h2>
            <p><?= grandlane_home_refresh_term($homeContent, 'services_description', 'From short airport rides to full-day Alpine escapes, every booking is handled by a single, trusted team.'); ?></p>
        </div>
        <div class="gl-card-grid gl-card-grid--four">
            <?php foreach ($services as $service): ?>
                <article class="gl-card gl-service-card"><!-- $$$$$ Equal-height service card keeps its action aligned at the bottom. -->
                    <!-- <div class="gl-card__icon"><?= grandlane_home_test_icon($service['icon']); ?></div> -->
                    <div class="gl-card__icon"><?= grandlane_home_test_icon('shield'); ?></div>
                    <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?= htmlspecialchars($service['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <a class="gl-service-card__action" href="<?= htmlspecialchars($service['url'], ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'learn_more', 'Learn more'); ?> <?= grandlane_home_test_icon('arrow'); ?></a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
