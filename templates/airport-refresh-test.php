<?php



global $CCpu, $Main, $Db, $templates, $pageData, $defaultLinks;

$this->insert('partials/refresh/helpers'); // $$$$$ Shared refresh helpers are used by home and airport test pages.

$airportContent = is_array($airportContent ?? null) ? $airportContent : ['terms' => []];
$airportRefresh = is_array($airportRefresh ?? null) ? $airportRefresh : [];
$airport = is_array($airportRefresh['airport'] ?? null) ? $airportRefresh['airport'] : [];
$airportBlocks = is_array($airportRefresh['blocks'] ?? null) ? $airportRefresh['blocks'] : [];
$airportCars = is_array($airportRefresh['cars'] ?? null) ? $airportRefresh['cars'] : [];
$airportFaqs = is_array($airportRefresh['faqs'] ?? null) ? $airportRefresh['faqs'] : [];
$airportReviews = is_array($airportRefresh['reviews'] ?? null) ? $airportRefresh['reviews'] : [];
$relatedAirports = is_array($airportRefresh['relatedAirports'] ?? null) ? $airportRefresh['relatedAirports'] : [];
$airportPriceTables = is_array($airportRefresh['priceTables'] ?? null) ? $airportRefresh['priceTables'] : [];
$airportExploreLinks = is_array($airportRefresh['exploreLinks'] ?? null) ? $airportRefresh['exploreLinks'] : [];
$airportSeo = is_array($airportSeo ?? null) ? $airportSeo : []; // $$$$$ Refresh-only SEO payload supplied by the airport test controller.

$this->layout('layouts/refreshlayout'); // $$$$$ Avoid changing the shared layout used by live pages.
?>

<?php $this->push('meta'); ?>
<?php // $$$$$ Render escaped refresh metadata and airport-specific structured data without touching the live meta partial. ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $airportSeo]); ?>
<?php $this->insert('partials/airport-refresh/structured-data', ['seo' => $airportSeo, 'airport' => $airport, 'faqs' => $airportFaqs]); ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css" />
<link rel="preload" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css"></noscript>
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css" /><!-- $$$$$ Load the inner-banner overlay without a stale frosty white fade. -->
<!-- $$$$$ Bust cached airport CSS after normalizing legacy price-table colors. -->
    <link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260829-common-inner-banner-1" rel="stylesheet" type="text/css" /><!-- $$$$$ Bust cached inner-hero sizing for the shared 1455x650 banner. -->
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page">
    <?php $this->insert('partials/airport-refresh/hero', ['layout' => $this, 'airport' => $airport, 'content' => $airportContent, 'link' => $link, 'seo' => $airportSeo]); // $$$$$ Supply localized production alternates to the refresh header language switcher. ?>

    <?php $this->insert('partials/airport-refresh/trust-strip', ['content' => $airportContent]); ?>

    <?php $this->insert('partials/airport-refresh/content-blocks', ['airport' => $airport, 'blocks' => $airportBlocks, 'content' => $airportContent, 'links' => $link]); ?>

    <?php $this->insert('partials/shared-refresh/fleet', ['cars' => $airportCars, 'content' => $airportContent, 'links' => $link]); ?>

    <?php $this->insert('partials/shared-refresh/why-grandlane'); // $$$$$ All refresh groups use one translated Why Grandlane component. ?>

    <?php // $this->insert('partials/airport-refresh/booking-steps', ['airport' => $airport, 'content' => $airportContent]); ?>

    <?php // $this->insert('partials/airport-refresh/pricing', ['airport' => $airport, 'content' => $airportContent, 'priceTables' => $airportPriceTables]); ?>

    <?php // $$$$$ Disabled duplicate explore render: original record links stay inline and related airports render once below. ?>
    <?php // $this->insert('partials/airport-refresh/explore', ['links' => $airportExploreLinks, 'airports' => $relatedAirports, 'content' => $airportContent]); ?>

    <?php $this->insert('partials/shared-refresh/reviews', ['reviews' => $airportReviews, 'content' => $airportContent]); ?>

    <?php $this->insert('partials/shared-refresh/faq', ['faqs' => $airportFaqs, 'content' => $airportContent, 'viewAllUrl' => grandlane_refresh_blue_preview_url($link['faq'] ?? ($defaultLinks['faq'] ?? ''), ''), 'viewAllLabel' => (string) ($airportContent['terms']['view_all']['value'] ?? 'View All')]); // $$$$$ Match the homepage FAQ action with a translated label and isolated blue-theme destination. ?>

    <?php $this->insert('partials/airport-refresh/related-airports', ['airports' => $relatedAirports, 'content' => $airportContent]); ?>

    <?php $this->insert('partials/footer-new', ['homeContent' => $airportContent, 'services' => []]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<script src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<?php $this->end(); ?>

<?php $this->push('afterscriptsbottom'); ?>
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. -->
<script src="<?= $GLOBALS['weburl']; ?>js/airport-refresh-test.js?v=20260810-airport-refresh-test-3"></script>
<?php $this->end(); ?>
