<?php
// $$$$$ Carselect refresh journey strip: the live booking summary that replaces the legacy
// partials/bookingheader.php banner on the refreshed step 2. Values come from the controller payload.
$journey = is_array($journey ?? null) ? $journey : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$pickup = trim((string) ($journey['pickup'] ?? ''));
$destination = trim((string) ($journey['destination'] ?? ''));
$dateLabel = trim((string) ($journey['date_label'] ?? ''));
$timeLabel = trim((string) ($journey['time_label'] ?? ''));
$durationLabel = trim((string) ($journey['duration_label'] ?? ''));
$modeKey = ($journey['type'] ?? '') === 'one_way' ? 'mode_one_way' : 'mode_hourly';
?>
<div class="gl-carselect-journey">
    <div class="gl-container gl-carselect-journey__inner">
        <div class="gl-carselect-journey__group gl-carselect-journey__route">
            <?php if ($pickup !== ''): ?>
            <span class="gl-carselect-journey__place gl-carselect-journey__place--pickup"><?= grandlane_carselect_icon('map-pin', 16); ?> <span><?= htmlspecialchars($pickup, ENT_QUOTES, 'UTF-8'); ?></span></span>
            <?php endif; ?>
            <?php if ($destination !== ''): ?>
            <span class="gl-carselect-journey__arrow"><?= grandlane_carselect_icon('arrow-right', 14); ?></span>
            <span class="gl-carselect-journey__place"><?= htmlspecialchars($destination, ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>
        </div>
        <?php if ($dateLabel !== ''): ?>
        <span class="gl-carselect-journey__rule" aria-hidden="true"></span>
        <div class="gl-carselect-journey__group">
            <span><?= grandlane_carselect_icon('calendar', 16); ?> <?= htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <?php endif; ?>
        <?php if ($timeLabel !== ''): ?>
        <div class="gl-carselect-journey__group">
            <span><?= grandlane_carselect_icon('clock', 16); ?> <?= htmlspecialchars($timeLabel, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <?php endif; ?>
        <?php if ($durationLabel !== ''): ?>
        <div class="gl-carselect-journey__group gl-carselect-journey__duration">
            <span><?= htmlspecialchars($durationLabel, ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <?php endif; ?>
        <span class="gl-carselect-journey__mode"><?= grandlane_carselect_term($content, $modeKey, 'One way'); ?></span>
        <?php if (!empty($isDemo)): ?>
        <span class="gl-carselect-journey__demo"><?= grandlane_carselect_term($content, 'demo_chip', 'Demo data'); ?></span>
        <?php endif; ?>
    </div>
</div>
