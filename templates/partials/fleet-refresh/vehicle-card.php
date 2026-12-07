<?php
// $$$$$ Fleet refresh vehicle card: the approved two-column reference layout rendered from one ws_cars record.
$vehicle = is_array($vehicle ?? null) ? $vehicle : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$links = is_array($links ?? null) ? $links : [];
$bookingUrl = (string) ($vehicle['booking_url'] ?? ($links['booknow'] ?? '#booking'));
$pricesUrl = (string) ($vehicle['prices_url'] ?? ($links['booknow'] ?? '#booking'));
$className = (string) ($vehicle['class_name'] ?? '');
$vehicleName = (string) ($vehicle['vehicle_name'] ?? '');
$description = (string) ($vehicle['description'] ?? '');
$imageUrl = (string) ($vehicle['image_url'] ?? '');
$capacity = (int) ($vehicle['capacity'] ?? 0);
$luggage = (int) ($vehicle['luggage'] ?? 0); // $$$$$ Luggage stays numeric in storage and booking; only this presentation line formats it.
$price = (string) ($vehicle['price_from'] ?? '');
$currency = (string) ($_SESSION['currency'] ?? 'CHF');
$features = is_array($vehicle['features'] ?? null) ? $vehicle['features'] : [];
$badge = is_array($vehicle['badge'] ?? null) ? $vehicle['badge'] : [];
?>
<article class="gl-fleet-detail__card" data-gl-slider-slide>
    <div class="gl-fleet-detail__media">
        <?php if ($imageUrl !== ''): ?><img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($className !== '' ? $className . ' - ' . $vehicleName : $vehicleName, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><?php endif; ?>
        <?php if (!empty($badge['label'])): ?><span class="gl-fleet-detail__badge"><?= grandlane_fleet_icon((string) ($badge['icon'] ?? 'star'), 14); ?> <?= htmlspecialchars((string) $badge['label'], ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
    </div>
    <div class="gl-fleet-detail__body">
        <div class="gl-fleet-detail__head">
            <?php if ($className !== ''): ?><h3 class="gl-fleet-detail__class"><?= htmlspecialchars($className, ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
            <?php if ($price !== ''): ?><p class="gl-fleet-detail__price"><?= grandlane_fleet_term($content, 'price_from', 'from'); ?> <?= htmlspecialchars($price . ' ' . $currency, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
        </div>
        <?php if ($vehicleName !== ''): ?><p class="gl-fleet-detail__vehicle"><?= htmlspecialchars($vehicleName, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
        <?php if ($description !== ''): ?><p class="gl-fleet-detail__text"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
        <?php if ($capacity > 0 || $luggage > 0): ?>
        <p class="gl-fleet-detail__specs">
            <?php if ($capacity > 0): ?><span><?= grandlane_fleet_icon('users'); ?> <?= $capacity; ?> <?= grandlane_fleet_term($content, 'fleet_passengers', 'passengers'); ?></span><?php endif; ?>
            <?php if ($luggage > 0): ?><span><?= grandlane_fleet_icon('luggage'); ?> <?= $luggage; ?> <?= grandlane_fleet_term($content, 'fleet_bags', 'bags'); ?></span><?php endif; ?>
        </p>
        <?php endif; ?>
        <?php if (!empty($features)): ?>
        <div class="gl-fleet-detail__rule" aria-hidden="true"></div>
        <ul class="gl-fleet-detail__features">
            <?php foreach ($features as $feature): ?><li><?= grandlane_fleet_icon('check'); ?> <span><?= htmlspecialchars((string) $feature, ENT_QUOTES, 'UTF-8'); ?></span></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <div class="gl-fleet-detail__actions">
            <a class="gl-fleet-detail__book" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_fleet_term($content, 'book_this_car', 'Book this car'); ?> <?= grandlane_fleet_icon('arrow'); ?></a>
            
            <?php /* ?>
            <a class="gl-fleet-detail__prices" href="<?= htmlspecialchars($pricesUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_fleet_term($content, 'see_transfer_prices', 'See transfer prices'); ?></a>
            <?php */ ?>
        </div>
    </div>
</article>
