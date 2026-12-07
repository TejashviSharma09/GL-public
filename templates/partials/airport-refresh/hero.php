<?php $content = is_array($content ?? null) ? $content : ['terms' => []]; ?>
<?php $seo = is_array($seo ?? null) ? $seo : []; // $$$$$ Route-aware SEO alternates keep airport language links on valid localized slugs. ?>
<section class="gl-hero gl-airport-hero" id="booking">
    <div class="gl-hero__media">
        <img src="<?= htmlspecialchars(grandlane_refresh_inner_banner_url(), ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($airport['hero_alt'] ?? $airport['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" width="1455" height="650" loading="eager" fetchpriority="high"><!-- $$$$$ Common inner-page banner replaces record-specific hero artwork without changing localized alt text. -->
    </div>
    <div class="gl-hero__overlay"></div>
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $content, 'refreshSeo' => $seo]); ?><!-- $$$$$ Shared refresh header contract. -->
    <div class="gl-container gl-hero__content">
        <div class="gl-hero__copy">
            <!-- $$$$$ Hero badge intentionally hidden across refreshed pages; keep this markup available for restoration.
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_icon('star'); ?> <?= grandlane_refresh_term($content, 'hero_badge', 'Private airport transfer'); ?></p>
            -->
            <h1><?= htmlspecialchars(grandlane_refresh_plain_text(($airport['banner_text'] ?? '') ?: ($airport['title'] ?? '')), ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= grandlane_refresh_term($content, 'hero_description', 'Book a discreet chauffeur for airport arrivals, departures, city transfers and onward travel across Europe.'); ?></p>
        </div>

        <div class="gl-booking gl-booking--site-form" id="booking-form">
            <?php $this->insert('partials/heroarea-h-new', ['layout' => $layout, 'home_figma_test' => true, 'refreshContent' => $content]); ?><!-- $$$$$ Shared refresh booking contract. -->
        </div>
    </div>
</section>
