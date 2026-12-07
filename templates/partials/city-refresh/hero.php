<?php
// $$$$$ City hero uses localized banner content, database imagery, production alternates, and the shared booking form.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$city = is_array($city ?? null) ? $city : [];
$seo = is_array($seo ?? null) ? $seo : [];
$heroTitle = grandlane_refresh_plain_text(($city['banner_text'] ?? '') ?: (($city['page_title'] ?? '') ?: ($city['city_name'] ?? '')));
?>
<section class="gl-hero gl-airport-hero gl-city-hero" id="booking">
    <div class="gl-hero__media"><img src="<?= htmlspecialchars(grandlane_refresh_inner_banner_url(), ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars((string) ($city['hero_alt'] ?? $heroTitle), ENT_QUOTES, 'UTF-8'); ?>" width="1455" height="650" loading="eager" fetchpriority="high"></div><!-- $$$$$ City detail pages use the shared 1455x650 inner banner. -->
    <div class="gl-hero__overlay"></div>
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $content, 'refreshSeo' => $seo]); ?>
    <div class="gl-container gl-hero__content">
        <div class="gl-hero__copy">
            <!-- $$$$$ Hero badge intentionally hidden across refreshed pages; keep this markup available for restoration.
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_icon('star'); ?> <?= grandlane_refresh_term($content, 'hero_badge', 'Private city transfer'); ?></p>
            -->
            <h1><?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= grandlane_refresh_term($content, 'hero_description', 'Private chauffeur travel shaped around your schedule and destination.'); ?></p>
        </div>
        <div class="gl-booking gl-booking--site-form" id="booking-form">
            <?php $this->insert('partials/heroarea-h-new', ['layout' => $layout, 'home_figma_test' => true, 'refreshContent' => $content]); ?>
        </div>
    </div>
</section>
