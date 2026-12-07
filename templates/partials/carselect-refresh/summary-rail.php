<?php
// $$$$$ Carselect refresh summary rail: journey recap, current selection and the step-3 call to action.
$journey = is_array($journey ?? null) ? $journey : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$rail = is_array($rail ?? null) ? $rail : [];
$includedKeys = is_array($content['included'] ?? null) ? $content['included'] : [];
$pickup = trim((string) ($journey['pickup'] ?? ''));
$destination = trim((string) ($journey['destination'] ?? ''));
$dateLabel = trim((string) ($journey['date_label'] ?? ''));
$timeLabel = trim((string) ($journey['time_label'] ?? ''));
$durationLabel = trim((string) ($journey['duration_label'] ?? ''));
$selectedId = (int) ($rail['selected_id'] ?? 0);
$selectedClass = trim((string) ($rail['selected_class'] ?? ''));
$selectedPrice = trim((string) ($rail['selected_price'] ?? ''));
$passengers = (int) ($rail['passengers'] ?? 0);
if ($passengers < 1) {
    $passengers = 1;
}
// $$$$$ The rail holds a single call to action: it is the only control that posts task=select_car, so the
// pending and ready labels travel with the button instead of being two separate elements.
$continueLabel = grandlane_carselect_term($content, 'rail_cta', 'Continue to passenger details');
$pendingLabel = grandlane_carselect_term($content, 'rail_cta_pending', 'Select a vehicle first');
?>
<aside class="gl-carselect-rail">
    <?php
    // $$$$$ Route map replaces the dark "Your journey" recap at the top of the rail. The old recap markup
    // stays (commented) below so it returns by uncommenting, and the journey_pickup_label/
    // journey_dropoff_label/rail_journey terms in config/carselect-refresh-content.php are intentionally
    // left untouched for the same reason.
    // Two known stops render a full route; one known stop falls back to a single-point pin; no stop at
    // all renders nothing so the rail never shows an empty map frame.
    // $$$$$ The map must never print a distance or duration of its own: the keyless directions embed used
    // to draw Google's live estimate (e.g. "25 min / 11.9 km") right next to the journey bar's booking
    // values (e.g. "11.91 km · 17 mins"), so the same trip showed two different journeys. The route is now
    // drawn by the Maps JS renderer with suppressInfoWindows, the same shortest-distance request step 1
    // priced, and the only numbers on the map are the journey-bar payload mirrored into
    // .gl-carselect-rail__map-meta. The keyless embed stays as the no-script fallback.
    $carselectMapQuery = '';
    $carselectRouteMap = ($pickup !== '' && $destination !== '');
    if ($carselectRouteMap) {
        $carselectMapQuery = 'saddr=' . rawurlencode($pickup) . '&daddr=' . rawurlencode($destination);
    } elseif ($pickup !== '' || $destination !== '') {
        $carselectMapQuery = 'q=' . rawurlencode($pickup !== '' ? $pickup : $destination);
    }
    ?>
    <?php if ($carselectMapQuery !== ''): ?>
    <div class="gl-carselect-rail__map"<?= $carselectRouteMap ? ' data-carselect-route-map data-carselect-origin="' . htmlspecialchars($pickup, ENT_QUOTES, 'UTF-8') . '" data-carselect-destination="' . htmlspecialchars($destination, ENT_QUOTES, 'UTF-8') . '"' : ''; ?>>
        <iframe title="<?= grandlane_carselect_term($content, 'rail_journey', 'Your journey'); ?>" src="https://www.google.com/maps?<?= htmlspecialchars($carselectMapQuery, ENT_QUOTES, 'UTF-8'); ?>&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        <?php /* $$$$$ Same string the journey bar renders, so the two never disagree. */ ?>
        <?php if ($durationLabel !== ''): ?>
        <span class="gl-carselect-rail__map-meta"><?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php /*
    <div class="gl-carselect-rail__journey">
        <div class="gl-carselect-rail__journey-head">
            <span class="gl-carselect-rail__eyebrow"><?= grandlane_carselect_term($content, 'rail_journey', 'Your journey'); ?></span>
            <?= grandlane_carselect_icon('badge-check', 18); ?>
        </div>
        <div class="gl-carselect-rail__timeline">
            <span class="gl-carselect-rail__timeline-rail" aria-hidden="true"></span>
            <div class="gl-carselect-rail__stops">
                <?php if ($pickup !== ''): ?>
                <div class="gl-carselect-rail__stop">
                    <span class="gl-carselect-rail__label"><?= grandlane_carselect_term($content, 'journey_pickup_label', 'Pickup'); ?></span>
                    <span class="gl-carselect-rail__value"><?= htmlspecialchars($pickup, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <?php endif; ?>
                <?php if ($destination !== ''): ?>
                <div class="gl-carselect-rail__stop">
                    <span class="gl-carselect-rail__label"><?= grandlane_carselect_term($content, 'journey_dropoff_label', 'Drop-off'); ?></span>
                    <span class="gl-carselect-rail__value"><?= htmlspecialchars($destination, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="gl-carselect-rail__meta">
            <?php if ($dateLabel !== ''): ?><span><?= grandlane_carselect_icon('calendar', 14); ?> <?= htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            <?php if ($timeLabel !== ''): ?><span><?= grandlane_carselect_icon('clock', 14); ?> <?= htmlspecialchars($timeLabel, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
            <?php if ($durationLabel !== ''): ?><span><?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
        </div>
    </div>
    */ ?>
    <div class="gl-carselect-rail__body">
        <div class="gl-carselect-rail__selected">
            <div class="gl-carselect-rail__selected-copy">
                <span class="gl-carselect-rail__label"><?= grandlane_carselect_term($content, 'rail_selected_vehicle', 'Selected vehicle'); ?></span>
                <?php /* $$$$$ data-carselect-rail-name is the node the step-2 selection script repaints from the tapped tile. */ ?>
                <?php if ($selectedClass !== ''): ?>
                <?php else: ?>
                <h2 class="gl-carselect-rail__selected-name gl-carselect-rail__selected-name--empty" data-carselect-rail-name><?= grandlane_carselect_term($content, 'rail_no_vehicle', 'Choose a vehicle to continue'); ?></h2>
                <?php endif; ?>
            </div>
            <?php /* $$$$$ Always rendered, even when empty, so the selection script always has a price node to repaint. */ ?>
            <span class="gl-carselect-rail__selected-price" data-carselect-rail-price<?= $selectedPrice === '' ? ' style="display:none"' : ''; ?>><?= htmlspecialchars($selectedPrice, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <div>
            <h2 class="gl-carselect-rail__selected-name" data-carselect-rail-name><?= htmlspecialchars($selectedClass, ENT_QUOTES, 'UTF-8'); ?></h2>
        </div>
        <p class="gl-carselect-rail__note"><?= grandlane_carselect_term($content, 'rail_price_note', 'Fixed price · includes meet & greet'); ?></p>
        <?php /* $$$$$ Passengers field commented out on request for the right summary rail. Nothing was
           deleted: the row markup, the $passengers value and the rail_passengers term stay in place, so
           the field returns by un-commenting below. The matching .gl-carselect-rail__passengers* rules
           in css/carselect-refresh-test.css are likewise kept.
        <div class="gl-carselect-rail__passengers">
            <span class="gl-carselect-rail__passengers-label"><?= grandlane_carselect_term($content, 'rail_passengers', 'Passengers'); ?></span>
            <span class="gl-carselect-rail__passengers-value"><?= $passengers; ?></span>
        </div>
        */ ?>
        <?php if (!empty($includedKeys)): ?>
        <details class="gl-carselect-rail__included">
            <summary class="gl-carselect-rail__included-summary">
                <span><?= grandlane_carselect_term($content, 'rail_included', 'What’s included'); ?></span>
                <?= grandlane_carselect_icon('chevron-down', 16); ?>
            </summary>
            <ul class="gl-carselect-rail__included-list">
                <?php foreach ($includedKeys as $includedKey): ?>
                    <?php $includedValue = grandlane_carselect_term_value($content, (string) $includedKey, ''); ?>
                    <?php if ($includedValue !== ''): ?><li><?= grandlane_carselect_icon('check', 14); ?> <span><?= htmlspecialchars($includedValue, ENT_QUOTES, 'UTF-8'); ?></span></li><?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </details>
        <?php endif; ?>
        <?php /* $$$$$ Single step-3 control. Tapping a tile only repaints the rail, so this button is what
           actually posts the highlighted cabin (data-id is kept in step by the selection script). */ ?>
        <button type="button" class="gl-carselect-rail__cta<?= $selectedId > 0 ? '' : ' gl-carselect-rail__cta--pending'; ?>" data-carselect-continue data-id="<?= $selectedId; ?>" data-carselect-label-continue="<?= htmlspecialchars($continueLabel, ENT_QUOTES, 'UTF-8'); ?>" data-carselect-label-pending="<?= htmlspecialchars($pendingLabel, ENT_QUOTES, 'UTF-8'); ?>"<?= $selectedId > 0 ? '' : ' disabled aria-disabled="true"'; ?> onclick="carselectContinue()"><span data-carselect-cta-text><?= $selectedId > 0 ? $continueLabel : $pendingLabel; ?></span> <?= grandlane_carselect_icon('arrow-right', 16); ?></button>
        <p class="gl-carselect-rail__secure"><?= grandlane_carselect_icon('credit-card', 14); ?> <?= grandlane_carselect_term($content, 'rail_secure', 'Secure payment · no hidden fees'); ?></p>
    </div>
</aside>
