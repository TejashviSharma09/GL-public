<?php

global $defaultLinks; // $$$$$ Render the controller-owned service payload only on the isolated staged route.

$this->insert('partials/refresh/helpers'); // $$$$$ Reuse the page-neutral refresh escaping, icon, and translation helpers.

$page_data = is_array($page_data ?? null) ? $page_data : [];
$topairport = is_array($topairport ?? null) ? $topairport : [];
$link = is_array($link ?? null) ? $link : $defaultLinks;
$serviceContent = is_array($serviceContent ?? null) ? $serviceContent : ['terms' => [], 'reviews' => []];
$serviceBlocks = is_array($serviceBlocks ?? null) ? $serviceBlocks : [];
$serviceCars = is_array($serviceCars ?? null) ? $serviceCars : [];
$serviceFaqs = is_array($serviceFaqs ?? null) ? $serviceFaqs : [];
$serviceReviews = is_array($serviceReviews ?? null) ? $serviceReviews : [];
$relatedServices = is_array($relatedServices ?? null) ? $relatedServices : [];
$serviceSeo = is_array($serviceSeo ?? null) ? $serviceSeo : [];
$serviceHeroImage = (string) ($serviceHeroImage ?? ''); // $$$$$ Normalize controller inputs without querying or transforming domain data in the template.

$this->layout('layouts/refreshlayout'); // $$$$$ Isolate the service redesign from all legacy page layouts.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $serviceSeo]); // $$$$$ Reuse the refresh metadata renderer with service database values. ?>
<?php $this->insert('partials/services-refresh/structured-data', ['seo' => $serviceSeo, 'service' => $page_data, 'faqs' => $serviceFaqs]); // $$$$$ Emit Service, Breadcrumb, and visible FAQ schema from the controller payload. ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Reuse the established blue refresh design system and airport content primitives without legacy service styles. -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/intlTelInput.css" rel="stylesheet" type="text/css">
<link rel="preload" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="<?= $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css"></noscript>
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css"><!-- $$$$$ Load the inner-banner overlay without a stale frosty white fade. -->
<link href="<?= $GLOBALS['weburl']; ?>css/airport-refresh-test.css?v=20260829-common-inner-banner-1" rel="stylesheet" type="text/css"><!-- $$$$$ Bust cached inner-hero sizing for the shared 1455x650 banner. -->
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page gl-service-refresh-page">
    <?php $this->insert('partials/services-refresh/hero', ['layout' => $this, 'service' => $page_data, 'content' => $serviceContent, 'link' => $link, 'seo' => $serviceSeo, 'heroImage' => $serviceHeroImage]); // $$$$$ Page-specific service hero reuses shared navigation and booking. ?>

    <?php $this->insert('partials/services-refresh/content-blocks', ['service' => $page_data, 'blocks' => $serviceBlocks, 'content' => $serviceContent, 'links' => $link]); // $$$$$ Page-specific presentation consumes legacy database blocks. ?>

    <?php $this->insert('partials/shared-refresh/fleet', ['cars' => $serviceCars, 'content' => $serviceContent, 'links' => $link]); // $$$$$ Reuse the shared database-backed fleet. ?>

    <?php $this->insert('partials/shared-refresh/why-grandlane'); // $$$$$ All refresh groups use one translated Why Grandlane component. ?>

    <?php $this->insert('partials/shared-refresh/reviews', ['reviews' => $serviceReviews, 'content' => $serviceContent]); // $$$$$ Reuse the shared refresh reviews. ?>

    <?php $this->insert('partials/shared-refresh/faq', ['faqs' => $serviceFaqs, 'content' => $serviceContent, 'viewAllUrl' => grandlane_refresh_blue_preview_url($link['faq'] ?? ($defaultLinks['faq'] ?? ''), ''), 'viewAllLabel' => (string) ($serviceContent['terms']['view_all']['value'] ?? 'View All')]); // $$$$$ Match the homepage FAQ action with a translated label and isolated blue-theme destination. ?>

    <?php $this->insert('partials/services-refresh/related-services', ['services' => $relatedServices, 'content' => $serviceContent]); // $$$$$ Render controller-resolved localized named service links. ?>

    <?php $this->insert('partials/services-refresh/top-airports', ['airports' => $topairport, 'content' => $serviceContent]); // $$$$$ Render controller-resolved localized named airport links. ?>

    <?php $this->insert('partials/footer-new', ['homeContent' => $serviceContent, 'services' => []]); // $$$$$ Reuse the refresh footer and its existing database-backed service links. ?>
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
<!-- $$$$$ Reuse refresh navigation, booking, slider, and FAQ behavior without page-specific duplication. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script><!-- $$$$$ Load the shared refreshed-page image fallback. -->
<script src="<?= $GLOBALS['weburl']; ?>js/airport-refresh-test.js?v=20260810-airport-refresh-test-3"></script>
<?php $this->end(); ?>
