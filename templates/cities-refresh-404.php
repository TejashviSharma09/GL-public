<?php

global $CCpu, $defaultLinks; // $$$$$ Dedicated listing 404 keeps the translated refresh shell outside the live error template.

$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$refreshContent = is_array($refreshContent ?? null) ? $refreshContent : ['terms' => []];
$languagePrefix = ($CCpu->lang ?? '') !== ($CCpu->mainLang ?? '') ? rawurlencode((string) $CCpu->lang) . '/' : '';
$citiesUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/') . '/' . $languagePrefix . 'cities-refresh-test/';
$seo = ['title' => '404 | Grandlane Transfer', 'robots' => 'noindex, follow'];

$this->layout('layouts/refreshlayout'); // $$$$$ Staged listing errors reuse the isolated refresh layout.
?>

<?php $this->push('meta'); ?><?php $this->insert('partials/refresh/seo-meta', ['seo' => $seo]); ?><?php $this->end(); ?>
<?php $this->push('csshead'); ?>
<!-- $$$$$ Reuse established refresh styles on the dedicated city-listing 404. -->
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20261121-mobile-nav-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load shared mobile booking and slider-control fixes. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260815-airport-pricing-1" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/cities-refresh-test.css?v=20260815-cities-refresh-1" rel="stylesheet" type="text/css"><!-- $$$$$ Share the isolated listing visual treatment on its dedicated 404. -->
<?php $this->end(); ?>

<!-- $$$$$ Genuine 404 body retains translated navigation, a valid staged return link, and the shared footer. -->
<main class="grandlane-page gl-airport-refresh-page gl-cities-refresh-page">
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $refreshContent, 'refreshSeo' => $seo]); ?>
    <section class="gl-section"><div class="gl-container"><p class="gl-eyebrow">404</p><h1><?= grandlane_refresh_term($refreshContent, 'not_found_description', 'The requested city directory page is unavailable.'); ?></h1><a class="gl-button" href="<?= htmlspecialchars($citiesUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($refreshContent, 'back_to_cities', 'View all cities'); ?></a></div></section>
    <?php $this->insert('partials/footer-new', ['homeContent' => $refreshContent, 'services' => []]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Load only the shared navigation dependencies required by the staged error shell. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?><script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. --><?php $this->end(); ?>
