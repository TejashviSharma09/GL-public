<?php

global $defaultLinks; // $$$$$ Full listing template renders only normalized controller payloads.

$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$citiesPage = is_array($citiesPage ?? null) ? $citiesPage : [];
$citiesContent = is_array($citiesContent ?? null) ? $citiesContent : ['terms' => []];
$cities = is_array($cities ?? null) ? $cities : [];
$intercities = is_array($intercities ?? null) ? $intercities : [];
$cityServices = is_array($cityServices ?? null) ? $cityServices : [];
$citiesSeo = is_array($citiesSeo ?? null) ? $citiesSeo : [];

$this->layout('layouts/refreshlayout'); // $$$$$ Keep the complete redesign isolated from templates/morecity.php.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $citiesSeo]); ?>
<?php $this->insert('partials/cities-refresh/structured-data', ['seo' => $citiesSeo, 'cities' => $cities, 'intercities' => $intercities, 'services' => $cityServices]); // $$$$$ Listing schema consumes production URLs while cards retain their required route targets. ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Load the shared blue design system followed by the only listing-specific stylesheet. -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css">
<link rel="preload" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript><link rel="stylesheet" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css"></noscript>
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load the inner-banner overlay without a stale frosty white fade. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260829-common-inner-banner-1" rel="stylesheet" type="text/css"><!-- $$$$$ Bust cached inner-hero sizing for the shared 1455x650 banner. -->
<link href="<?= $GLOBALS['weburl']; ?>css/cities-refresh-test.css?v=20260819-cities-directory-1" rel="stylesheet" type="text/css"><!-- $$$$$ Refresh cache key includes the simplified text-first city directory. -->
<?php $this->end(); ?>

<!-- $$$$$ Preserve the hero, all three source lists, why-grandlane content, contact form, and footer from the live listing. -->
<main class="grandlane-page gl-airport-refresh-page gl-cities-refresh-page">
    <?php $this->insert('partials/cities-refresh/hero', ['layout' => $this, 'page' => $citiesPage, 'content' => $citiesContent, 'link' => $link, 'seo' => $citiesSeo]); ?>
    <?php $this->insert('partials/cities-refresh/city-list', ['records' => $cities, 'content' => $citiesContent, 'links' => $link]); ?>
    <?php $this->insert('partials/cities-refresh/intercity-list', ['records' => $intercities, 'content' => $citiesContent, 'links' => $link]); ?>
    <?php $this->insert('partials/cities-refresh/service-list', ['records' => $cityServices, 'content' => $citiesContent, 'links' => $link]); ?>
    <?php $this->insert('partials/shared-refresh/why-grandlane'); // $$$$$ All refresh groups use one translated Why Grandlane component. ?>
    <?php $this->insert('partials/contact', ['layout' => $this]); // $$$$$ Retain the functional legacy contact/captcha section below the directory. ?>
    <?php $this->insert('partials/footer-new', ['homeContent' => $citiesContent, 'services' => $cityServices]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh booking dependency order. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Reuse refresh navigation and booking behavior without page-specific JavaScript. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. --><script src="<?= $GLOBALS['weburl']; ?>js/airport-refresh-test.js?v=20260810-airport-refresh-test-3"></script>
<?php $this->end(); ?>
