<?php
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$experienceItems = is_array($experienceItems ?? null) ? $experienceItems : [];
$businessImage = $GLOBALS['weburl'] . 'upload/home/experience/why-choose-grandlane-home.png'; // $$$$$ Server-hosted business image follows the same public path contract as the experience and hero media.
?>
<section class="gl-section gl-experience" id="experience" data-gl-experience>
    <div class="gl-container">
        <div class="gl-section__intro"><!-- $$$$$ Align the experience eyebrow, heading, and description with the content grid below. -->
            <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'experience_eyebrow', 'The Grandlane experience'); ?></p>
            <h2><?= grandlane_home_refresh_term($homeContent, 'experience_title', 'Step in. Breathe out.'); ?></h2>
            <p><?= grandlane_home_refresh_term($homeContent, 'experience_description', 'Thoughtful details and discreet service transform every journey into your personal sanctuary.'); ?></p>
        </div>
        <div class="gl-experience__grid">
            <div class="gl-experience__media" aria-hidden="true">
                <div class="gl-experience__sticky"><div class="gl-experience__frame">
                    <?php foreach ($experienceItems as $index => $item): ?>
                        <?php $experienceAlt = grandlane_home_refresh_term($homeContent, (string) ($item['alt_term'] ?? ''), (string) ($item['alt'] ?? '')); ?>
                        <img class="<?= $index === 0 ? 'is-active' : ''; ?>" src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= $experienceAlt; ?>" loading="lazy" data-gl-experience-image="<?= $index; ?>">
                    <?php endforeach; ?>
                    <div class="gl-experience__shade"></div>
                    <div class="gl-experience__progress"><?php foreach ($experienceItems as $index => $item): ?><span class="<?= $index === 0 ? 'is-active' : ''; ?>" data-gl-experience-progress="<?= $index; ?>"></span><?php endforeach; ?></div>
                </div></div>
            </div>
            <div class="gl-experience__copy">
                <?php foreach ($experienceItems as $index => $item): ?>
                    <?php
                    $experienceTitle = grandlane_home_refresh_term($homeContent, (string) ($item['title_term'] ?? ''), (string) ($item['title'] ?? ''));
                    $experienceDescription = grandlane_home_refresh_rich_term($homeContent, (string) ($item['description_term'] ?? ''), (string) ($item['description'] ?? '')); // $$$$$ Render only allowlisted rich HTML from the three experience description codes.
                    $experienceAlt = grandlane_home_refresh_term($homeContent, (string) ($item['alt_term'] ?? ''), (string) ($item['alt'] ?? ''));
                    ?>
                    <article class="gl-experience__panel <?= $index === 0 ? 'is-active' : ''; ?>" data-gl-experience-panel="<?= $index; ?>">
                        <div class="gl-experience__mobile-image"><img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= $experienceAlt; ?>" loading="lazy"></div>
                        <span><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?> - <?= str_pad((string) count($experienceItems), 2, '0', STR_PAD_LEFT); ?></span>
                        <h3><?= $experienceTitle; ?></h3>
                        <div class="gl-experience__description"><?= $experienceDescription; ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="gl-section" id="business">
    <div class="gl-container gl-business">
        <div class="gl-device-card" style="background-image:url('<?= htmlspecialchars($businessImage, ENT_QUOTES, 'UTF-8'); ?>');background-position:center;background-size:cover;background-repeat:no-repeat"><!-- $$$$$ Keep the approved artwork top-aligned and remove the previous white fade overlay. -->
            <div class="gl-business__review"><div class="gl-rating">★★★★★</div><p><?= grandlane_home_refresh_term($homeContent, 'business_review', 'Flawless from booking to drop-off. The perfect balance of Swiss precision and luxury.'); ?></p></div>
        </div>
        <div>
            <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'business_eyebrow', 'Why Grandlane'); ?></p>
            <h2><?= grandlane_home_refresh_term($homeContent, 'business_title', 'A quieter kind of luxury.'); ?></h2>
            <p><?= grandlane_home_refresh_term($homeContent, 'business_description', 'We build chauffeur service around attention and discretion: punctual operations, clean vehicles, and responsive dispatch.'); ?></p>
            <ul class="gl-feature-list">
                <li><strong><?= grandlane_home_refresh_term($homeContent, 'feature_chauffeurs_title', 'Chauffeurs, not drivers'); ?></strong><span><?= grandlane_home_refresh_term($homeContent, 'feature_chauffeurs_text', 'Trained, discreet professionals with local insight.'); ?></span></li>
                <li><strong><?= grandlane_home_refresh_term($homeContent, 'feature_vehicles_title', 'Immaculate vehicles'); ?></strong><span><?= grandlane_home_refresh_term($homeContent, 'feature_vehicles_text', 'Late-model Mercedes fleet, climate control, chargers and bottled water.'); ?></span></li>
                <li><strong><?= grandlane_home_refresh_term($homeContent, 'feature_fares_title', 'Fixed, all-inclusive fares'); ?></strong><span><?= grandlane_home_refresh_term($homeContent, 'feature_fares_text', 'No surge pricing, no unclear extras.'); ?></span></li>
                <li><strong><?= grandlane_home_refresh_term($homeContent, 'feature_support_title', '24/7 human support'); ?></strong><span><?= grandlane_home_refresh_term($homeContent, 'feature_support_text', 'Operations support before, during and after every ride.'); ?></span></li>
            </ul>
        </div>
    </div>
</section>
