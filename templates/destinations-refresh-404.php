<?php
global $CCpu, $defaultLinks;

// $$$$$ Safe staged directory 404 exists with the route foundation so partial implementation can never expose a fatal template error.
$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$refreshContent = is_array($refreshContent ?? null) ? $refreshContent : ['terms' => []];
$notFoundLabel = (string) ($GLOBALS['ar_define_langterms']['NOT_FOUND_WORD'] ?? 'Page not found');
$homeLabel = (string) ($GLOBALS['ar_define_langterms']['MSG_ALL_GO_TO_HOME_PAGE'] ?? 'Go to home page');
$languagePrefix = ($CCpu->lang ?? '') !== ($CCpu->mainLang ?? '') ? rawurlencode((string) $CCpu->lang) . '/' : '';
$directoryUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/') . '/' . $languagePrefix . 'destinations-refresh-test/'; // $$$$$ Return users to the valid localized staging directory instead of the live page.
$notFoundSeo = [
    'title' => $notFoundLabel . ' | Grandlane Transfer',
    'description' => '',
    'robots' => 'noindex, follow',
    'language' => (string) ($CCpu->lang ?? 'en'),
    'og_locale' => 'en_US',
    'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
    'image' => (string) ($GLOBALS['logoimage'] ?? ''),
];

$this->layout('layouts/refreshlayout'); // $$$$$ Do not reuse or modify the live 404 layout.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $notFoundSeo]); ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20261121-mobile-nav-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load shared mobile booking and slider-control fixes. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260815-airport-pricing-1" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/destinations-refresh-test.css?v=20260815-destinations-refresh-1" rel="stylesheet" type="text/css"><!-- $$$$$ Share the destinations visual language on its dedicated error page. -->
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page gl-airport-not-found-page">
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $refreshContent]); ?><!-- $$$$$ Reuse translated refresh navigation on directory 404 responses. -->
    <section class="gl-airport-not-found" aria-labelledby="destinations-not-found-title">
        <div class="gl-container gl-airport-not-found__content">
            <p class="gl-eyebrow">404</p>
            <h1 id="destinations-not-found-title"><?= htmlspecialchars($notFoundLabel, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= grandlane_refresh_term($refreshContent, 'not_found_description', 'The requested destinations page is unavailable.'); ?></p>
            <div class="gl-destinations-not-found__actions">
                <a class="gl-button" href="<?= htmlspecialchars($directoryUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($refreshContent, 'back_to_destinations', 'View all destinations'); ?></a>
                <a class="gl-button gl-button--ghost" href="<?= htmlspecialchars(grandlane_refresh_blue_preview_url($link['booknow'] ?? '', '#booking-form'), ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($refreshContent, 'book_ride', 'Book a ride'); ?></a><!-- $$$$$ Staged directory error CTA stays inside the localized blue booking experience. -->
                <a class="gl-destinations-not-found__home" href="<?= htmlspecialchars($link['home'] ?? $GLOBALS['weburl'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($homeLabel, ENT_QUOTES, 'UTF-8'); ?></a>
            </div><!-- $$$$$ Offer localized recovery paths to the directory, booking flow, and home. -->
        </div>
    </section>
    <?php $this->insert('partials/footer-new', ['homeContent' => $refreshContent, 'services' => []]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>

<?php $this->push('afterscriptsbottom'); ?>
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Reuse menu behavior and the shared refreshed-page image fallback. -->
<?php $this->end(); ?>
