<?php
// $$$$$ Fleet refresh hero: reuses the shared inner-page banner, transparent refreshed header and copy-only layout.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$page = is_array($page ?? null) ? $page : [];
$seo = is_array($seo ?? null) ? $seo : [];
$heroImagePath = trim((string) ($content['hero_image'] ?? ''));
$heroImageUrl = $heroImagePath !== ''
    ? rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/') . '/' . ltrim($heroImagePath, '/')
    : grandlane_refresh_inner_banner_url(); // $$$$$ Keep the approved 1455x650 common banner as the fallback owner of this hero.
$heroAlt = grandlane_fleet_term_value($content, 'hero_title', 'Grandlane Transfer fleet');
?>
<section class="gl-hero gl-airport-hero gl-fleet-hero" id="booking">
    <div class="gl-hero__media"><img src="<?= htmlspecialchars($heroImageUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($heroAlt, ENT_QUOTES, 'UTF-8'); ?>" width="1455" height="650" loading="eager" fetchpriority="high"></div>
    <div class="gl-hero__overlay"></div>
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $content, 'refreshSeo' => $seo]); // $$$$$ Reuse the refreshed navigation without editing it. ?>
    <div class="gl-container gl-hero__content">
        <div class="gl-hero__copy">
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_fleet_term($content, 'hero_kicker', 'The Grandlane fleet'); ?></p>
            <h1><?= grandlane_fleet_term($content, 'hero_title', 'Cars that make the journey the destination.'); ?></h1>
            <p><?= grandlane_fleet_term($content, 'hero_description', ''); ?></p>
        </div>
    </div>
</section>
