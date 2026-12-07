<?php
// $$$$$ Listing hero combines localized ws_pages context with the shared refresh navigation and booking workflow.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$page = is_array($page ?? null) ? $page : [];
$seo = is_array($seo ?? null) ? $seo : [];
$heroTitle = grandlane_refresh_plain_text(($content['terms']['hero_title']['value'] ?? '') ?: ($page['title'] ?? 'All Cities'));
?>
<section class="gl-hero gl-airport-hero gl-cities-hero" id="booking">
    <div class="gl-hero__media"><img src="<?= htmlspecialchars(grandlane_refresh_inner_banner_url(), ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?>" width="1455" height="650" loading="eager" fetchpriority="high"></div><!-- $$$$$ Cities listing uses the shared 1455x650 inner banner. -->
    <div class="gl-hero__overlay"></div>
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $content, 'refreshSeo' => $seo]); ?>
    <div class="gl-container gl-hero__content">
        <div class="gl-hero__copy">
            <!-- $$$$$ Hero badge intentionally hidden across refreshed pages; keep this markup available for restoration.
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_icon('globe'); ?> <?= grandlane_refresh_term($content, 'hero_badge', 'Cities and chauffeur routes'); ?></p>
            -->
            <h1><?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= grandlane_refresh_term($content, 'hero_description', 'Your ground transportation is just a call away.'); ?></p>
        </div>
        <div class="gl-booking gl-booking--site-form" id="booking-form">
            <?php $this->insert('partials/heroarea-h-new', ['layout' => $layout, 'home_figma_test' => true, 'refreshContent' => $content]); ?>
        </div>
    </div>
</section>
