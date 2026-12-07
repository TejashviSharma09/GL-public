<?php
// $$$$$ Isolated service hero reuses the refresh navbar and functional booking form.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$service = is_array($service ?? null) ? $service : [];
$seo = is_array($seo ?? null) ? $seo : [];
$heroTitle = grandlane_refresh_plain_text(($service['banner_text'] ?? '') ?: (($service['page_title'] ?? '') ?: ($service['title'] ?? '')));
$heroAlt = grandlane_refresh_plain_text(($service['text1_file_alt'] ?? '') ?: ($service['title'] ?? ''));
?>
<section class="gl-hero gl-airport-hero gl-service-hero" id="booking">
    <div class="gl-hero__media">
        <img src="<?= htmlspecialchars(grandlane_refresh_inner_banner_url(), ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($heroAlt, ENT_QUOTES, 'UTF-8'); ?>" width="1455" height="650" loading="eager" fetchpriority="high"><!-- $$$$$ Service detail pages use the shared 1455x650 inner banner. -->
    </div>
    <div class="gl-hero__overlay"></div>
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $content, 'refreshSeo' => $seo]); ?><!-- $$$$$ Shared refresh navbar stays on the production service route. -->
    <div class="gl-container gl-hero__content">
        <div class="gl-hero__copy">
            <!-- $$$$$ Hero badge intentionally hidden across refreshed pages; keep this markup available for restoration.
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_icon('star'); ?> <?= grandlane_refresh_term($content, 'hero_badge', 'Private chauffeur service'); ?></p>
            -->
            <h1><?= htmlspecialchars($heroTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= grandlane_refresh_term($content, 'hero_description', 'A private chauffeur service shaped around your journey, schedule and comfort.'); ?></p>
        </div>
        <div class="gl-booking gl-booking--site-form" id="booking-form">
            <?php $this->insert('partials/heroarea-h-new', ['layout' => $layout, 'home_figma_test' => true, 'refreshContent' => $content]); ?><!-- $$$$$ Shared refresh booking form retains the live reservation workflow. -->
        </div>
    </div>
</section>
