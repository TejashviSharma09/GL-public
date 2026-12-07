<?php
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$cars = is_array($cars ?? null) ? $cars : [];
$fleetFallback = is_array($fleetFallback ?? null) ? $fleetFallback : [];
$fleetItems = !empty($cars) ? $cars : $fleetFallback;
?>
<section class="gl-section gl-section--blue" id="fleet">
    <div class="gl-container">
        <div class="gl-slider__header">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'fleet_eyebrow', 'Our fleet'); ?></p>
                <h2><?= grandlane_home_refresh_term($homeContent, 'fleet_title', 'Choose your ride.'); ?></h2>
                <p><?= grandlane_home_refresh_term($homeContent, 'fleet_description', 'Every vehicle is meticulously maintained and equipped for private chauffeur travel.'); ?></p>
            </div>
            <div class="gl-slider__controls" aria-label="Fleet slider controls">
                <button type="button" data-gl-slider-previous aria-label="Previous vehicles">&larr;</button>
                <span class="gl-slider__status" data-gl-slider-status aria-live="polite"></span>
                <button type="button" data-gl-slider-next aria-label="Next vehicles">&rarr;</button>
            </div>
        </div>
        <div class="gl-slider gl-slider--fleet" data-gl-slider data-gl-slider-delay="3500" aria-label="Grandlane fleet" aria-roledescription="carousel">
            <div class="gl-slider__viewport" data-gl-slider-viewport>
                <div class="gl-card-grid gl-card-grid--three gl-slider__track" data-gl-slider-track>
                    <?php foreach ($fleetItems as $index => $vehicle): ?>
                        <?php
                        $fallbackItem = !empty($fleetFallback) ? $fleetFallback[$index % count($fleetFallback)] : ['', '', ''];
                        $title = is_array($vehicle) && isset($vehicle['title']) ? $vehicle['title'] : $fallbackItem[0];
                        $class = is_array($vehicle) && isset($vehicle['title_class']) ? $vehicle['title_class'] : $fallbackItem[1];
                        $capacity = is_array($vehicle) && isset($vehicle['capacity']) ? (int) $vehicle['capacity'] : [3, 3, 7][$index % 3];
                        $luggage = is_array($vehicle) && isset($vehicle['luggage']) ? (int) $vehicle['luggage'] : [2, 2, 7][$index % 3];
                        $minimumPrice = is_array($vehicle) && isset($vehicle['minimum_price']) && (float) $vehicle['minimum_price'] > 0 ? price_format($vehicle['minimum_price']) : null;
                        $currency = (string) ($_SESSION['currency'] ?? 'CHF');
                        $fleetImage = is_array($vehicle) && !empty($vehicle['image']) ? $GLOBALS['carurl'] . $vehicle['image'] : '';
                        ?>
                        <article class="gl-fleet-card" data-gl-slider-slide>
                            <div class="gl-fleet-card__image"><?php if ($fleetImage !== ''): ?><img src="<?= htmlspecialchars($fleetImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><?php endif; ?></div>
                            <div class="gl-fleet-card__body">
                                <div class="gl-fleet-card__heading"><!-- $$$$$ Reserve one consistent title/class area so every specification table starts on the same line. -->
                                    <h3><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p class="gl-fleet-card__class"><?= htmlspecialchars((string) $class, ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                <dl class="gl-fleet-card__specs">
                                    <div><dt><?= grandlane_home_refresh_term($homeContent, 'fleet_passengers', 'Passengers'); ?></dt><dd><?= $capacity; ?></dd></div>
                                    <div><dt><?= grandlane_home_refresh_term($homeContent, 'fleet_luggage', 'Luggage'); ?></dt><dd><?= $luggage; ?> Normal, <?= $luggage; ?> Bags</dd></div>
                                    <?php if ($minimumPrice !== null): ?><div><dt><?= grandlane_home_refresh_term($homeContent, 'fleet_minimum_fare', 'Minimum fare'); ?></dt><dd><?= htmlspecialchars((string) $minimumPrice . ' ' . $currency, ENT_QUOTES, 'UTF-8'); ?></dd></div><?php endif; ?>
                                </dl>
                                <div class="gl-fleet-card__actions"><!-- $$$$$ Keep both fleet actions anchored as one consistent bottom group. -->
                                    <a class="gl-fleet-card__book" href="<?= htmlspecialchars($defaultLinks['booknow'] ?? '#booking', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'book_ride', 'Book a ride'); ?> <?= grandlane_home_test_icon('arrow'); ?></a>
                                    <a class="gl-fleet-card__more" href="<?= htmlspecialchars($defaultLinks['ourfleet'] ?? '#fleet', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'learn_more', 'Learn more'); ?></a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="gl-slider__dots" data-gl-slider-dots aria-label="Choose fleet slide"></div>
        </div>
    </div>
</section>
