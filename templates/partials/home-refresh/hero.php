<?php
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$glHeroVideoUrl = (string) ($GLOBALS['grandlane_home_hero_video'] ?? ($GLOBALS['weburl'] . 'upload/bg-vid.mp4'));
$glHeroVideoPoster = (string) ($GLOBALS['grandlane_home_hero_poster'] ?? '');
$glHeroImageDirectory = dirname(__DIR__, 3) . '/images/';
$glHeroImageBaseUrl = ($GLOBALS['weburl'] ?? '/') . 'images/';
$glHeroDesktopFilename = is_file($glHeroImageDirectory . 'grandlane-transfer-home-banner-desktop.webp')
    ? 'grandlane-transfer-home-banner-desktop.webp'
    : 'grandlane-transfer-chauffeur-service-common-banner.png';
$glHeroMobileFilename = 'grandlane-transfer-home-banner-mobile.webp';
$glHasMobileHeroImage = is_file($glHeroImageDirectory . $glHeroMobileFilename);
?>
<section class="gl-hero" id="top">
    <div class="gl-hero__media" aria-hidden="true">
        <picture style="display:block;width:100%;height:100%;">
            <?php if ($glHasMobileHeroImage): ?>
                <source media="(max-width: 760px)" srcset="<?= htmlspecialchars($glHeroImageBaseUrl . $glHeroMobileFilename, ENT_QUOTES, 'UTF-8'); ?>">
            <?php endif; ?>
            <img src="<?= htmlspecialchars($glHeroImageBaseUrl . $glHeroDesktopFilename, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="1905" height="760" loading="eager" fetchpriority="high" style="display:block;width:100%;height:100%;object-fit:cover;object-position:center;">
        </picture>
        <!-- Temporarily disabled while the static home banner is in use.
        <video class="gl-hero__video" autoplay muted loop playsinline preload="auto" poster="<?= htmlspecialchars($glHeroVideoPoster, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($glHeroVideoUrl !== ''): ?><source src="<?= htmlspecialchars($glHeroVideoUrl, ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4"><?php endif; ?>
        </video>
        -->
    </div>
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $homeContent]); ?><!-- $$$$$ Shared refresh header contract. -->
    <div class="gl-container gl-hero__content">
        <div class="gl-hero__copy">
            <!-- $$$$$ Hero badge intentionally hidden across refreshed pages; keep this markup available for restoration.
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_home_test_icon('star'); ?> <?= grandlane_home_refresh_term($homeContent, 'hero_badge', 'Switzerland - Since 2014'); ?></p>
            -->
            <h1><?= grandlane_home_test_term('MSG_ALL_GTSCU1', 'Effortless luxury, chauffeured across Switzerland.'); ?></h1>
            <p><?= grandlane_home_test_term('MSG_ALL_GTSCU2', 'Punctual airport transfers and by-the-hour hire in over 50 Swiss cities. Discreet chauffeurs, immaculate vehicles, one seamless ride.'); ?></p>
        </div>
        <div class="gl-booking gl-booking--site-form" id="booking">
            <?php $this->insert('partials/heroarea-h-new', ['layout' => $layout, 'home_figma_test' => true, 'refreshContent' => $homeContent]); ?><!-- $$$$$ Shared refresh booking contract. -->
        </div>
    </div>
</section>

<section class="gl-stats">
    <div class="gl-container gl-stats__grid">
        <div><strong>50+</strong><span><?= grandlane_home_refresh_term($homeContent, 'stats_cities_label', 'Swiss cities served'); ?></span></div>
        <div><strong>10 yrs</strong><span><?= grandlane_home_refresh_term($homeContent, 'stats_experience_label', 'Trusted chauffeur service'); ?></span></div>
        <div><strong>4.9/5</strong><span><?= grandlane_home_refresh_term($homeContent, 'stats_rating_label', 'Guest satisfaction'); ?></span></div>
        <div><strong>24/7</strong><span><?= grandlane_home_refresh_term($homeContent, 'stats_dispatch_label', 'Concierge dispatch'); ?></span></div>
    </div>
</section>
