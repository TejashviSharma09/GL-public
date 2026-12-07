<?php

global $defaultLinks; // $$$$$ Full intercity template renders only controller-owned localized data.

$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$intercityContent = is_array($intercityContent ?? null) ? $intercityContent : ['terms' => []];
$intercityRefresh = is_array($intercityRefresh ?? null) ? $intercityRefresh : [];
$intercityBlocks = is_array($intercityBlocks ?? null) ? $intercityBlocks : [];
$intercityCars = is_array($intercityCars ?? null) ? $intercityCars : [];
$intercityFaqs = is_array($intercityFaqs ?? null) ? $intercityFaqs : [];
$intercityReviews = is_array($intercityReviews ?? null) ? $intercityReviews : [];
$topIntercityAirports = is_array($topIntercityAirports ?? null) ? $topIntercityAirports : [];
$relatedIntercities = is_array($relatedIntercities ?? null) ? $relatedIntercities : [];
$intercitySeo = is_array($intercitySeo ?? null) ? $intercitySeo : [];

$this->layout('layouts/refreshlayout'); // $$$$$ Keep the complete redesign isolated from templates/intercity.php.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $intercitySeo]); ?>
<?php $this->insert('partials/intercity-refresh/structured-data', ['seo' => $intercitySeo, 'route' => $intercityRefresh, 'faqs' => $intercityFaqs]); // $$$$$ Route schema uses production URLs and only visible FAQs. ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Load the established refresh design system followed by the only intercity-specific stylesheet. -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css">
<link rel="preload" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript><link rel="stylesheet" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css"></noscript>
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load the inner-banner overlay without a stale frosty white fade. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260829-common-inner-banner-1" rel="stylesheet" type="text/css"><!-- $$$$$ Bust cached inner-hero sizing for the shared 1455x650 banner. -->
<link href="<?= $GLOBALS['weburl']; ?>css/intercity-refresh-test.css?v=20260820-intercity-call-cta-1" rel="stylesheet" type="text/css"><!-- $$$$$ Cache key includes the corrected translated intercity call CTA. -->
<?php $this->end(); ?>

<!-- $$$$$ Preserve every meaningful live intercity section while adding shared fleet, reviews, and related-route discovery. -->
<main class="grandlane-page gl-airport-refresh-page gl-intercity-refresh-page">
    <?php $this->insert('partials/intercity-refresh/hero', ['layout' => $this, 'route' => $intercityRefresh, 'content' => $intercityContent, 'link' => $link, 'seo' => $intercitySeo]); ?>
    <?php $this->insert('partials/intercity-refresh/content-blocks', ['route' => $intercityRefresh, 'blocks' => $intercityBlocks, 'content' => $intercityContent]); ?>
    <?php $this->insert('partials/shared-refresh/fleet', ['cars' => $intercityCars, 'content' => $intercityContent, 'links' => $link]); ?>
    <?php $this->insert('partials/shared-refresh/why-grandlane'); // $$$$$ All refresh groups use one translated Why Grandlane component. ?>
    <?php $this->insert('partials/intercity-refresh/call-cta', ['content' => $intercityContent]); // $$$$$ Preserve the independent translated intercity phone CTA. ?>
    <?php $this->insert('partials/intercity-refresh/top-airports', ['airports' => $topIntercityAirports, 'content' => $intercityContent]); // $$$$$ Preserve the legacy top-airport discovery section with staged named links. ?>
    <?php $this->insert('partials/shared-refresh/reviews', ['reviews' => $intercityReviews, 'content' => $intercityContent]); ?>
    <?php $this->insert('partials/shared-refresh/faq', ['faqs' => $intercityFaqs, 'content' => $intercityContent, 'viewAllUrl' => $link['faq'] ?? '', 'viewAllLabel' => 'View All']); // $$$$$ Preserve the live route FAQ path and global FAQ link. ?>
    <?php $this->insert('partials/intercity-refresh/related-routes', ['routes' => $relatedIntercities, 'content' => $intercityContent]); ?>
    <?php $this->insert('partials/contact', ['layout' => $this]); // $$$$$ Retain the legacy intercity contact/captcha conversion section. ?>
    <?php $this->insert('partials/footer-new', ['homeContent' => $intercityContent, 'services' => []]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh booking dependency order without adding page-specific JavaScript. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Reuse refresh navigation, booking, slider, and FAQ behavior. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. --><script src="<?= $GLOBALS['weburl']; ?>js/airport-refresh-test.js?v=20260810-airport-refresh-test-3"></script>
<?php $this->end(); ?>
