<?php

// $$$$$ Carselect refresh (booking step 2) template. Renders controller-normalized payloads only and
// stays isolated from templates/carselect.php, which remains the rollback renderer.
global $defaultLinks;

$this->insert('partials/refresh/helpers');
$this->insert('partials/carselect-refresh/helpers');

$link = is_array($link ?? null) ? $link : $defaultLinks;
$carselectPage = is_array($carselectPage ?? null) ? $carselectPage : [];
$carselectContent = is_array($carselectContent ?? null) ? $carselectContent : ['terms' => []];
$carselectVehicles = is_array($carselectVehicles ?? null) ? $carselectVehicles : [];
$carselectJourney = is_array($carselectJourney ?? null) ? $carselectJourney : [];
$carselectRail = is_array($carselectRail ?? null) ? $carselectRail : [];
$carselectSeo = is_array($carselectSeo ?? null) ? $carselectSeo : [];
$carselectIsDemo = !empty($carselectIsDemo); // $$$$$ Staged review renders only; never set on the production route.
$carselectEditUrl = (string) ($link['booknow'] ?? ($defaultLinks['booknow'] ?? '#')); // $$$$$ Step 1 remains the legacy booking form.
$carselectCount = count($carselectVehicles);
$carselectCountTerm = $carselectCount === 1 ? 'vehicle_available_singular' : 'vehicles_available';
$carselectSelectedId = (int) ($carselectRail['selected_id'] ?? 0); // $$$$$ Step 2 opens with a default cabin selected, so every tile can render its active state.

$this->layout('layouts/refreshlayout'); // $$$$$ Dedicated refresh layout keeps per-page robots, canonical and hreflang output.
?>

<?php $this->push('meta'); ?>
<?php $this->insert('partials/refresh/seo-meta', ['seo' => $carselectSeo]); ?>
<?php $this->end(); ?>

<?php $this->push('csshead'); ?>
<!-- $$$$$ Load the shared blue design system followed by the only step-2 stylesheet. -->
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/home-figma-test.css?v=20260927-destinations-wrap-1" rel="stylesheet" type="text/css">
<link href="<?= $GLOBALS['weburl']; ?>css/carselect-refresh-test.css?v=20261014-route-map-1" rel="stylesheet" type="text/css">
<?php $this->end(); ?>

<main class="grandlane-page gl-airport-refresh-page gl-carselect-refresh-page">
    <?php $this->insert('partials/header-new', ['link' => $link, 'refreshContent' => $carselectContent, 'refreshSeo' => $carselectSeo]); ?>
    <?php $this->insert('partials/carselect-refresh/journey-bar', ['journey' => $carselectJourney, 'content' => $carselectContent, 'isDemo' => $carselectIsDemo]); ?>
    <div class="gl-container gl-carselect-shell">
        <a class="gl-carselect-back" href="<?= htmlspecialchars($carselectEditUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_carselect_icon('arrow-left', 15); ?> <?= grandlane_carselect_term($carselectContent, 'edit_journey', 'Edit journey'); ?></a>
        <div class="gl-carselect-grid">
            <section class="gl-carselect-main">
                <div class="gl-carselect-head">
                    <div class="gl-carselect-head__copy">
                        <span class="gl-carselect-step"><?= grandlane_carselect_icon('sparkles', 15); ?> <?= grandlane_carselect_term($carselectContent, 'step_label', 'Step 2 of 3'); ?></span>
                        <h1 class="gl-carselect-title"><?= grandlane_carselect_term($carselectContent, 'heading', 'Choose your experience.'); ?></h1>
                        <p class="gl-carselect-subtitle"><?= grandlane_carselect_term($carselectContent, 'subheading', ''); ?></p>
                    </div>
                    <?php if ($carselectCount > 0): ?>
                    <span class="gl-carselect-count"><?= $carselectCount; ?> <?= grandlane_carselect_term($carselectContent, $carselectCountTerm, 'vehicles available'); ?></span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($carselectVehicles)): ?>
                <div class="gl-carselect-cards">
                    <?php foreach ($carselectVehicles as $carselectVehicle): ?>
                        <?php $this->insert('partials/carselect-refresh/vehicle-card', ['vehicle' => $carselectVehicle, 'content' => $carselectContent, 'isSelected' => $carselectSelectedId > 0 && (int) ($carselectVehicle['id'] ?? 0) === $carselectSelectedId]); ?>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <?php $this->insert('partials/carselect-refresh/empty', ['content' => $carselectContent, 'link' => $link]); ?>
                <?php endif; ?>
                <?php /* $$$$$ The standard band sits inside the vehicle column, directly under the fleet grid, so
                   it is exactly as wide as the cards above it and stops where the summary rail begins instead
                   of running underneath it. Being the last child of the column also means the column is as
                   tall as cards plus band, which is the scroll range the sticky rail travels across before it
                   parks flush with the bottom of the band. It used to be a direct child of the container for
                   full content width; the markup below in this file was the only thing that moved. */ ?>
                <?php $this->insert('partials/carselect-refresh/standard-band', ['content' => $carselectContent]); ?>
            </section>
            <?php $this->insert('partials/carselect-refresh/summary-rail', ['journey' => $carselectJourney, 'rail' => $carselectRail, 'content' => $carselectContent]); ?>
        </div>
    </div>
    <?php $this->insert('partials/footer-new', ['homeContent' => $carselectContent, 'link' => $link]); ?>
</main>

<?php $this->push('scriptsbottom'); ?>
<!-- $$$$$ Preserve the proven refresh dependency order: jQuery first because partials/commonjs.php defines ajaxSend(). -->
<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script><script src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script>
<?php $this->end(); ?>
<?php $this->push('afterscriptsbottom'); ?>
<script src="<?= $GLOBALS['weburl']; ?>js/home-figma-test.js?v=20260822-image-fallback-1"></script>
<script>
    // $$$$$ The refreshed stack does not load js/blocks.js, so provide the loader contract that
    // partials/commonjs.php calls from ajaxSend(). #loaderhome is the id templates/layouts/refreshlayout.php styles.
    window.loader = window.loader || function () {
        if (typeof jQuery === 'undefined') { return; }
        if (jQuery('#loaderhome').length === 0) { jQuery('body').prepend('<div id="loaderhome"></div>'); }
    };
    window.loader_destroy = window.loader_destroy || function () {
        if (typeof jQuery === 'undefined') { return; }
        jQuery('#loaderhome').remove();
        jQuery('#loader').remove();
    };

    // $$$$$ Step 2 selection happens in the browser only. Tapping a tile (the tap target or the in-card
    // action) repaints the active card and the summary rail; nothing is posted and nothing navigates.
    // The rail's "Continue to passenger details" button is the single control that reaches step 3, so the
    // session write, the recalculated total and the redirect stay on the legacy task=select_car contract.
    window.glCarselectSelectedId = 0;

    function carselectSelect(id) {
        var target = parseInt(id, 10) || 0;
        var cards = document.querySelectorAll('[data-carselect-card]');
        var active = null;
        for (var i = 0; i < cards.length; i++) {
            var card = cards[i];
            var isActive = parseInt(card.getAttribute('data-carselect-id'), 10) === target;
            card.classList.toggle('is-selected', isActive);
            if (isActive) {
                card.setAttribute('data-carselect-selected', 'true');
                active = card;
            } else {
                card.removeAttribute('data-carselect-selected');
            }
            var tap = card.querySelector('.gl-carselect-card__tap');
            if (tap) {
                tap.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            }
        }
        if (active === null) {
            return; // $$$$$ An unknown id never changes the rail, so the active cabin can not be lost.
        }
        glCarselectSelectedId = target;
        carselectPaintRail(active);
    }

    // $$$$$ Mirror the tapped tile into the rail: cabin name, price and the id the Continue button posts.
    function carselectPaintRail(card) {
        var nameNode = document.querySelector('[data-carselect-rail-name]');
        if (nameNode) {
            nameNode.textContent = card.getAttribute('data-carselect-name') || '';
            nameNode.classList.remove('gl-carselect-rail__selected-name--empty');
        }
        var priceNode = document.querySelector('[data-carselect-rail-price]');
        if (priceNode) {
            var price = card.getAttribute('data-carselect-price') || '';
            priceNode.textContent = price;
            priceNode.style.display = price === '' ? 'none' : '';
        }
        var cta = document.querySelector('[data-carselect-continue]');
        if (cta) {
            cta.setAttribute('data-id', glCarselectSelectedId);
            cta.removeAttribute('disabled');
            cta.removeAttribute('aria-disabled');
            cta.classList.remove('gl-carselect-rail__cta--pending');
            var ctaText = cta.querySelector('[data-carselect-cta-text]');
            if (ctaText) {
                ctaText.textContent = cta.getAttribute('data-carselect-label-continue') || ctaText.textContent;
            }
        }
    }

    // $$$$$ The one and only way forward: post the cabin the visitor is looking at.
    function carselectContinue() {
        var id = parseInt(glCarselectSelectedId, 10) || 0;
        if (id <= 0) {
            return;
        }
        select_car(id);
    }

    // $$$$$ Adopt the cabin the controller rendered as active, so Continue works before the first tap.
    (function () {
        var card = document.querySelector('[data-carselect-card][data-carselect-selected="true"]');
        var id = card ? parseInt(card.getAttribute('data-carselect-id'), 10) : 0;
        if (id > 0) {
            glCarselectSelectedId = id;
        }
    }());

    // $$$$$ Booking contract: identical task/id payload and redirect handling as templates/carselect.php.
    // Reached only from carselectContinue(), never directly from a vehicle tile.
    function select_car(id) {
        var fd = new FormData;
        fd.append('task', 'select_car');
        fd.append('id', id);
        loader();
        ajaxSend(fd, function (callback) {
            try {
                var data = JSON.parse(callback);
                if (data['type'] === 'ok') {
                    window.location.href = data['link'];
                } else {
                    loader_destroy();
                }
            } catch (e) {
                loader_destroy();
                console.log(e);
            }
        }, true);
    }

    // $$$$$ Rail map. Step 1 priced the booked distance/duration from the shortest-distance driving route
    // (partials/commonbookingjs1.php: provideRouteAlternatives + getShortestRoute), so the rail draws that
    // very route with Google's own route-info window suppressed. That window was the second, contradictory
    // journey on this page; the only distance/duration now comes from the journey payload
    // (.gl-carselect-rail__map-meta). No callback fire (no key, offline, one-stop journey) simply leaves
    // the keyless embed in place.
    function carselectRefreshInitMap() {
        var wrap = document.querySelector('[data-carselect-route-map]');
        if (!wrap || typeof google === 'undefined' || !google.maps || typeof google.maps.DirectionsService !== 'function') {
            return;
        }
        var origin = wrap.getAttribute('data-carselect-origin') || '';
        var destination = wrap.getAttribute('data-carselect-destination') || '';
        if (origin === '' || destination === '') {
            return;
        }
        var fallback = wrap.querySelector('iframe');
        new google.maps.DirectionsService().route({
            origin: origin,
            destination: destination,
            travelMode: google.maps.TravelMode.DRIVING,
            provideRouteAlternatives: true
        }, function (result, status) {
            if (status !== google.maps.DirectionsStatus.OK || !result || !result.routes || !result.routes.length) {
                return; // $$$$$ Failure keeps the keyless embed, so the rail always shows a map.
            }
            var route = result.routes[0];
            for (var i = 1; i < result.routes.length; i++) {
                if (result.routes[i].legs[0].distance.value < route.legs[0].distance.value) {
                    route = result.routes[i]; // $$$$$ Same shortest-distance choice that priced the booking.
                }
            }
            result.routes = [route];
            var canvas = document.createElement('div');
            canvas.className = 'gl-carselect-rail__map-canvas';
            wrap.appendChild(canvas);
            if (fallback) {
                fallback.style.display = 'none';
            }
            var map = new google.maps.Map(canvas, {
                zoom: 12,
                mapTypeId: google.maps.MapTypeId.ROADMAP,
                clickableIcons: false
            });
            var renderer = new google.maps.DirectionsRenderer({
                suppressInfoWindows: true, // $$$$$ No Google distance/duration: the rail chip is the single source.
                polylineOptions: { strokeColor: '#1a73e8', strokeWeight: 5, strokeOpacity: 0.9 }
            });
            renderer.setMap(map);
            renderer.setDirections(result);
            if (fallback && fallback.parentNode) {
                fallback.parentNode.removeChild(fallback);
            }
        });
    }
</script>
<!-- $$$$$ Loaded after the inline script so the callback always exists first. Suppressed-info-window
     directions renderer keeps the map visual identical to the previous embed while removing its numbers. -->
<script async defer src="https://maps.googleapis.com/maps/api/js?key=<?= htmlspecialchars((string) ($GLOBALS['googleapi'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>&language=<?= htmlspecialchars((string) $GLOBALS['CCpu']->lang ?? '', ENT_QUOTES, 'UTF-8'); ?>&callback=carselectRefreshInitMap"></script>
<?php $this->end(); ?>
