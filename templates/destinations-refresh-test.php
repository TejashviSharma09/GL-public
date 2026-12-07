<?php

global $defaultLinks; // $$$$$ Render only the controller-owned destinations payload on the isolated test route.

$this->insert('partials/refresh/helpers'); // $$$$$ Reuse page-neutral escaping, icons, and translation helpers.

$link = is_array($link ?? null) ? $link : $defaultLinks;
$destinationsPage = is_array($destinationsPage ?? null) ? $destinationsPage : [];
$destinationsContent = is_array($destinationsContent ?? null) ? $destinationsContent : ['terms' => []];
$destinationGroups = is_array($destinationGroups ?? null) ? $destinationGroups : [];
$destinationsCars = is_array($destinationsCars ?? null) ? $destinationsCars : [];
$destinationsSeo = is_array($destinationsSeo ?? null) ? $destinationsSeo : [];

$this->layout('layouts/refreshlayout'); // $$$$$ Keep the directory redesign isolated from the live homelayout used by destinations.php.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $destinationsSeo]); // $$$$$ Use localized production ws_pages metadata on the noindex staging page. ?>
<?php $this->insert('partials/destinations-refresh/structured-data', ['seo' => $destinationsSeo, 'groups' => $destinationGroups]); // $$$$$ Emit production-backed CollectionPage, ItemList, and Breadcrumb schema. ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Steps 1-5 reuse the established blue design system; page-specific CSS remains in the later styling phase. -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css">
<link rel="preload" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css"></noscript>
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load the inner-banner overlay without a stale frosty white fade. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260829-common-inner-banner-1" rel="stylesheet" type="text/css"><!-- $$$$$ Bust cached inner-hero sizing for the shared 1455x650 banner. -->
<link href="<?= $GLOBALS['weburl']; ?>css/destinations-refresh-test.css?v=20260819-destinations-contact-align-1" rel="stylesheet" type="text/css"><!-- $$$$$ Cache key includes aligned directory copy and the pre-footer contact form. -->
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page gl-destinations-refresh-page">
    <?php $this->insert('partials/destinations-refresh/hero', ['layout' => $this, 'page' => $destinationsPage, 'content' => $destinationsContent, 'link' => $link, 'seo' => $destinationsSeo]); // $$$$$ Minimal page-specific boundary reuses the refresh navbar and booking form. ?>

    <?php $this->insert('partials/destinations-refresh/directory', ['groups' => $destinationGroups, 'content' => $destinationsContent, 'links' => $link]); // $$$$$ Controller-grouped airports render without template SQL. ?>

    <?php $this->insert('partials/shared-refresh/fleet', ['cars' => $destinationsCars, 'content' => $destinationsContent, 'links' => $link]); // $$$$$ Reuse the database-backed shared fleet. ?>

    <?php $this->insert('partials/contact', ['layout' => $this]); // $$$$$ Preserve the functional translated contact form immediately before the destinations footer. ?>

    <?php $this->insert('partials/footer-new', ['homeContent' => $destinationsContent, 'services' => []]); // $$$$$ Reuse the translated refresh footer. ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh booking dependency order. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<?php $this->end(); ?>

<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Reuse refresh navigation, booking, and fleet-slider behavior without new page JavaScript. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. -->
<script src="<?= $GLOBALS['weburl']; ?>js/airport-refresh-test.js?v=20260810-airport-refresh-test-3"></script>
<?php $this->end(); ?>
