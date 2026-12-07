<?php

global $CCpu, $defaultLinks; // $$$$$ Dedicated intercity 404 stays outside the production error and intercity templates.

$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$refreshContent = is_array($refreshContent ?? null) ? $refreshContent : ['terms' => []];
$languagePrefix = ($CCpu->lang ?? '') !== ($CCpu->mainLang ?? '') ? rawurlencode((string) $CCpu->lang) . '/' : '';
$routesUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/') . '/' . $languagePrefix . 'cities-refresh-test/';
$seo = ['title' => '404 | Grandlane Transfer', 'robots' => 'noindex, follow'];

$this->layout('layouts/refreshlayout'); // $$$$$ Reuse the isolated refresh document shell for staged route errors.
?>

<?php $this->push('meta'); ?><?php $this->insert('partials/refresh/seo-meta', ['seo' => $seo]); ?><?php $this->end(); ?>
<?php $this->push('csshead'); ?>
<!-- $$$$$ Reuse established refresh assets on the dedicated intercity 404. -->
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20261121-mobile-nav-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load shared mobile booking and slider-control fixes. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260815-airport-pricing-1" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/intercity-refresh-test.css?v=20260816-intercity-refresh-1" rel="stylesheet" type="text/css">
<?php $this->end(); ?>

<!-- $$$$$ Genuine staged 404 retains translated navigation, a route-directory return path, and the shared refresh footer. -->
<main class="grandlane-page gl-airport-refresh-page gl-intercity-refresh-page">
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $refreshContent, 'refreshSeo' => $seo]); ?>
    <section class="gl-section"><div class="gl-container"><p class="gl-eyebrow">404</p><h1><?= grandlane_refresh_term($refreshContent, 'not_found_description', 'The requested intercity route is unavailable.'); ?></h1><a class="gl-button" href="<?= htmlspecialchars($routesUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($refreshContent, 'back_to_routes', 'View all routes'); ?></a></div></section>
    <?php $this->insert('partials/footer-new', ['homeContent' => $refreshContent, 'services' => []]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Load only shared navigation dependencies required by the staged error shell. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?><script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. --><?php $this->end(); ?>
