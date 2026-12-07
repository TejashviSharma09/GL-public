<?php

global $defaultLinks; // $$$$$ Full city-detail template renders only controller-owned data and normalized content blocks.

$this->insert('partials/refresh/helpers');
$link = is_array($link ?? null) ? $link : $defaultLinks;
$cityContent = is_array($cityContent ?? null) ? $cityContent : ['terms' => []];
$cityRefresh = is_array($cityRefresh ?? null) ? $cityRefresh : [];
$cityBlocks = is_array($cityBlocks ?? null) ? $cityBlocks : [];
$cityCars = is_array($cityCars ?? null) ? $cityCars : [];
$cityFaqs = is_array($cityFaqs ?? null) ? $cityFaqs : [];
$cityReviews = is_array($cityReviews ?? null) ? $cityReviews : [];
$relatedCities = is_array($relatedCities ?? null) ? $relatedCities : [];
$citySeo = is_array($citySeo ?? null) ? $citySeo : [];

$this->layout('layouts/refreshlayout'); // $$$$$ Keep the complete redesign isolated from templates/footercity.php.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $citySeo]); ?>
<?php $this->insert('partials/city-refresh/structured-data', ['seo' => $citySeo, 'city' => $cityRefresh, 'faqs' => $cityFaqs]); // $$$$$ Detail schema uses production URLs and only visible city FAQs. ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Load the shared blue design system followed by the only city-detail-specific stylesheet. -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css">
<link rel="preload" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'"><noscript><link rel="stylesheet" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css"></noscript>
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load the inner-banner overlay without a stale frosty white fade. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260829-common-inner-banner-1" rel="stylesheet" type="text/css"><!-- $$$$$ Bust cached inner-hero sizing for the shared 1455x650 banner. -->
<link href="<?= $GLOBALS['weburl']; ?>css/city-refresh-test.css?v=20260820-city-call-cta-1" rel="stylesheet" type="text/css"><!-- $$$$$ Cache key includes the refined translated city call CTA. -->
<?php $this->end(); ?>

<!-- $$$$$ Preserve all live city content and CTAs while adding approved shared fleet, reviews, and related-city components. -->
<main class="grandlane-page gl-airport-refresh-page gl-city-refresh-page">
    <?php $this->insert('partials/city-refresh/hero', ['layout' => $this, 'city' => $cityRefresh, 'content' => $cityContent, 'link' => $link, 'seo' => $citySeo]); ?>
    <?php $this->insert('partials/city-refresh/content-blocks', ['city' => $cityRefresh, 'blocks' => $cityBlocks, 'content' => $cityContent, 'links' => $link]); ?>
    <?php $this->insert('partials/shared-refresh/fleet', ['cars' => $cityCars, 'content' => $cityContent, 'links' => $link]); ?>
    <?php $this->insert('partials/shared-refresh/why-grandlane'); // $$$$$ All refresh groups use one translated Why Grandlane component. ?>
    <?php $this->insert('partials/city-refresh/call-cta', ['content' => $cityContent]); // $$$$$ Preserve the independent translated city phone CTA. ?>
    <?php $this->insert('partials/shared-refresh/reviews', ['reviews' => $cityReviews, 'content' => $cityContent]); ?>
    <?php $this->insert('partials/shared-refresh/faq', ['faqs' => $cityFaqs, 'content' => $cityContent, 'viewAllUrl' => $link['faq'] ?? '', 'viewAllLabel' => 'View All']); // $$$$$ Preserve the live city FAQ link after the visible city-specific questions. ?>
    <?php $this->insert('partials/city-refresh/related-cities', ['cities' => $relatedCities, 'content' => $cityContent]); ?>
    <?php $this->insert('partials/contact', ['layout' => $this]); // $$$$$ Retain the legacy city contact/captcha section after refreshed content. ?>
    <?php $this->insert('partials/footer-new', ['homeContent' => $cityContent, 'services' => []]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh booking dependency order. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/intlTelInput.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Reuse refresh navigation, booking, sliders, and FAQ behavior without new page JavaScript. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. --><script src="<?= $GLOBALS['weburl']; ?>js/airport-refresh-test.js?v=20260810-airport-refresh-test-3"></script>
<?php $this->end(); ?>
