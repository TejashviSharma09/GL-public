<?php

// $$$$$ Impressum renders on the shared refresh shell: static legal content, no ws_cpu record and no database reads.
global $defaultLinks;

$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$seo = is_array($seo ?? null) ? $seo : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];

$this->layout('layouts/refreshlayout'); // $$$$$ Dedicated refresh layout keeps per-page robots, canonical and hreflang output.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $seo]); ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Load the shared blue design system followed by the only Impressum-specific stylesheet. -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20261121-mobile-nav-1" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/impressum.css?v=20261113-impressum-1" rel="stylesheet" type="text/css">
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page gl-impressum-page">
    <!-- $$$$$ Hero mirrors the fleet refresh banner but keeps only the centered page title. -->
    <section class="gl-hero gl-airport-hero gl-impressum-hero" id="booking">
        <div class="gl-hero__media"><img src="<?= htmlspecialchars(grandlane_refresh_inner_banner_url(), ENT_QUOTES, 'UTF-8'); ?>" alt="Grandlane chauffeur opening the door of a private transfer car" width="1455" height="650" loading="eager" fetchpriority="high"></div>
        <div class="gl-hero__overlay"></div>
        <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $content, 'refreshSeo' => $seo]); ?>
        <div class="gl-container gl-hero__content">
            <div class="gl-hero__copy gl-hero__copy--center">
                <h1>Impressum</h1>
            </div>
        </div>
    </section>

    <!-- $$$$$ Company details: image and location shortcut on the left, icon-prefixed legal cards on the right. -->
    <section class="gl-impressum" id="impressum">
        <div class="gl-container gl-impressum__grid">
            <figure class="gl-impressum__media">
                <img src="<?= $GLOBALS['weburl']; ?>upload/home/experience/comfort.png" alt="Grandlane chauffeur welcoming a guest into a private Mercedes transfer car" width="1349" height="476" loading="lazy">
                <a class="gl-impressum__map" href="https://share.google/SW8eGLjACKt4CeaUn" target="_blank" rel="noopener">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    <span>View on Google Maps</span>
                </a>
            </figure>


            <div class="gl-impressum__content">
                <p class="gl-eyebrow">Legal information</p>
                <h2 class="gl-impressum__title">Company details</h2>

                <div class="gl-impressum__cards">
                    <article class="gl-impressum-card">
                        <span class="gl-impressum-card__icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V5a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v16"/><path d="M14 10h4a1 1 0 0 1 1 1v10"/><path d="M9 8h2M9 12h2M9 16h2"/></svg>
                        </span>
                        <h3>Company</h3>
                        <p>GrandLane Transfer GmbH</p>
                        <!-- <p>Private chauffeur &amp; limousine transfers across Switzerland and Europe.</p> -->
                        <p>Limited liability company (GmbH)</p>
                        <p>Registered office: Kloten, Canton of Zurich, Switzerland</p>
                    </article>

                    <article class="gl-impressum-card">
                        <span class="gl-impressum-card__icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        </span>
                        <h3>Address</h3>
                        <p><a href="https://share.google/SW8eGLjACKt4CeaUn" target="_blank" rel="noopener">Ackerstrasse 23<br>8302 Kloten, Switzerland</a></p>
                    </article>

                    <article class="gl-impressum-card">
                        <span class="gl-impressum-card__icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 3.5h3l1.5 4-2 1.5a12 12 0 0 0 5.5 5.5l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2Z"/></svg>
                        </span>
                        <h3>Contact</h3>
                        <p><a href="tel:+41788285835">+41 78 828 58 35</a></p>
                        <p><a href="mailto:info@grandlanetransfer.com">info@grandlanetransfer.com</a></p>
                        <p>Website: <a href="https://grandlanetransfer.com">https://grandlanetransfer.com</a></p>
                    </article>

                    <article class="gl-impressum-card">
                        <span class="gl-impressum-card__icon" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4"/><path d="M10 12h6M10 16h6"/></svg>
                        </span>
                        <h3>Registration</h3>
                        <p>Commercial Register of the Canton of Zurich</p>
                        <p>Commercial register number: CH-020.4.075.854-2</p>
                        <p>UID: CHE-357.422.222</p>
                        <p>VAT number: CHE-357.422.222 MWST</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <?php $this->insert('partials/footer-new', ['homeContent' => $content, 'link' => $link]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh dependency order. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Reuse refreshed navigation and image-fallback behavior without page-specific JavaScript. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script>
<?php $this->end(); ?>
