<?php

// $$$$$ Fleet refresh template renders only controller-normalized payloads and stays isolated from templates/ourfleet.php.
global $defaultLinks;

$this->insert('partials/refresh/helpers');
$this->insert('partials/fleet-refresh/helpers'); // $$$$$ Fleet-only lucide icon set (users, luggage, star, car, wifi, snowflake, leaf).
$link = is_array($link ?? null) ? $link : $defaultLinks;
$fleetPage = is_array($fleetPage ?? null) ? $fleetPage : [];
$fleetContent = is_array($fleetContent ?? null) ? $fleetContent : ['terms' => []];
$fleetVehicles = is_array($fleetVehicles ?? null) ? $fleetVehicles : [];
$fleetSeo = is_array($fleetSeo ?? null) ? $fleetSeo : [];
$fleetJourneyHighlights = is_array($fleetJourneyHighlights ?? null) ? $fleetJourneyHighlights : [];

$this->layout('layouts/refreshlayout'); // $$$$$ Dedicated refresh layout keeps per-page robots, canonical and hreflang output.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $fleetSeo]); ?>
<?php $this->insert('partials/fleet-refresh/structured-data', ['seo' => $fleetSeo, 'vehicles' => $fleetVehicles, 'content' => $fleetContent]); ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Load the shared blue design system followed by the only fleet-specific stylesheet. -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260831-inner-hero-overlay-1" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/fleet-refresh-test.css?v=20260920-fleet-cta-mobile-1" rel="stylesheet" type="text/css">
<?php $this->end(); ?>

<!-- $$$$$ Preserve refreshed navigation, hero copy, vehicle data, experience, assurance, booking and footer sections. -->
<main class="grandlane-page gl-airport-refresh-page gl-fleet-refresh-page">
    <?php $this->insert('partials/fleet-refresh/hero', ['layout' => $this, 'page' => $fleetPage, 'content' => $fleetContent, 'link' => $link, 'seo' => $fleetSeo]); ?>
    <?php $this->insert('partials/fleet-refresh/slider', ['vehicles' => $fleetVehicles, 'content' => $fleetContent, 'links' => $link]); ?>
    <?php if (!empty($fleetJourneyHighlights)): ?>
    <?php $this->insert('partials/home-refresh/journey-highlights', ['journeyHighlights' => $fleetJourneyHighlights]); // $$$$$ Same admin-managed zigzag block used by the homepage. ?>
    <?php else: ?>
    <?php $this->insert('partials/fleet-refresh/experience', ['content' => $fleetContent]); // $$$$$ Config-driven fallback until dashboard records are activated. ?>
    <?php endif; ?>
    <?php $this->insert('partials/fleet-refresh/assurance', ['content' => $fleetContent]); ?>
    <?php $this->insert('partials/fleet-refresh/cta', ['content' => $fleetContent, 'links' => $link]); ?>
    <?php $this->insert('partials/footer-new', ['homeContent' => $fleetContent, 'link' => $link]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh booking dependency order. -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?>
<!-- $$$$$ Reuse refreshed navigation, slider, header and image-fallback behavior without page-specific JavaScript. -->
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script>
<?php $this->end(); ?>
