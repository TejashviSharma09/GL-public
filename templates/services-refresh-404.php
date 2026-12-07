<?php
// $$$$$ Dedicated staged service 404 keeps production error templates and service routes untouched.
global $CCpu, $defaultLinks;

$this->insert('partials/refresh/helpers');
$notFoundLabel = (string) ($GLOBALS['ar_define_langterms']['NOT_FOUND_WORD'] ?? 'Page not found');
$homeLabel = (string) ($GLOBALS['ar_define_langterms']['MSG_ALL_GO_TO_HOME_PAGE'] ?? 'Go to home page');
$notFoundDescription = (string) ($GLOBALS['ar_define_langterms']['MSG_SERVICE_REFRESH_NOT_FOUND'] ?? 'The requested chauffeur service page is unavailable.');
$notFoundSeo = [
    'title' => $notFoundLabel . ' | Grandlane Transfer',
    'description' => '',
    'robots' => 'noindex, follow',
    'language' => (string) ($CCpu->lang ?? 'en'),
    'og_locale' => 'en_US',
    'site_name' => (string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'),
    'image' => (string) ($GLOBALS['logoimage'] ?? ''),
];

$this->layout('layouts/refreshlayout'); // $$$$$ Reuse the isolated refresh document shell for staged 404 responses.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $notFoundSeo]); // $$$$$ Emit an explicit noindex metadata contract. ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Reuse the existing refresh design assets for a consistent staged error page. -->
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20261121-mobile-nav-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load shared mobile booking and slider-control fixes. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260815-airport-pricing-1" rel="stylesheet" type="text/css">
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page gl-service-refresh-page gl-airport-not-found-page">
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $refreshContent ?? ['terms' => []]]); ?><!-- $$$$$ Keep shared navigation available on staged service errors. -->
    <section class="gl-airport-not-found" aria-labelledby="service-not-found-title">
        <div class="gl-container gl-airport-not-found__content">
            <p class="gl-eyebrow">404</p>
            <h1 id="service-not-found-title"><?= htmlspecialchars($notFoundLabel, ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?= htmlspecialchars($notFoundDescription, ENT_QUOTES, 'UTF-8'); ?></p>
            <a class="gl-button" href="<?= htmlspecialchars($link['home'] ?? $GLOBALS['weburl'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($homeLabel, ENT_QUOTES, 'UTF-8'); ?></a>
        </div>
    </section>
    <?php $this->insert('partials/footer-new', ['homeContent' => $refreshContent ?? ['terms' => []], 'services' => []]); // $$$$$ Reuse the refresh footer on staged 404 responses. ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Keep the staged 404 navbar functional with the standard refresh dependencies. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>

<?php $this->push('afterscriptsbottom'); ?>
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Reuse menu interaction behavior and the shared refreshed-page image fallback. -->
<?php $this->end(); ?>
