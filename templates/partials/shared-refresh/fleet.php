<?php
$content = is_array($content ?? null) ? $content : ['terms' => []];
$cars = is_array($cars ?? null) ? $cars : [];
$links = is_array($links ?? null) ? $links : [];
$currency = (string) ($_SESSION['currency'] ?? 'CHF');
$fleetBookingUrl = grandlane_refresh_blue_preview_url($links['booknow'] ?? '', '#booking-form'); // $$$$$ Every refreshed page now shares the localized blue booking destination used by the homepage fleet.
?>
<?php if (!empty($cars)): ?>
<section class="gl-section gl-section--blue" id="fleet">
    <div class="gl-container">
        <div class="gl-slider__header">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'fleet_eyebrow', 'Our fleet'); ?></p>
                <h2><?= grandlane_refresh_term($content, 'fleet_title', 'Choose your ride.'); ?></h2>
                <p><?= grandlane_refresh_term($content, 'fleet_description', 'Every vehicle is meticulously maintained and equipped for private chauffeur travel.'); ?></p>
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
                    <?php foreach ($cars as $car): ?>
                        <?php
                        $image = !empty($car['image']) ? $GLOBALS['carurl'] . $car['image'] : $GLOBALS['weburl'] . 'references/assets/img/fleet-sedan.svg';
                        $title = grandlane_refresh_plain_text($car['title'] ?? '');
                        $class = grandlane_refresh_plain_text(($car['title_class'] ?? '') ?: ($car['title_category'] ?? ''));
                        $capacity = (int) ($car['capacity'] ?? 0);
                        $luggage = (int) ($car['luggage'] ?? 0);
                        $minimumPrice = isset($car['minimum_price']) && (float) $car['minimum_price'] > 0 ? price_format($car['minimum_price']) : null;
                        ?>
                        <article class="gl-fleet-card" data-gl-slider-slide>
                            <div class="gl-fleet-card__image">
                                <img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            </div>
                            <div class="gl-fleet-card__body">
                                <div class="gl-fleet-card__heading"><!-- $$$$$ Match the homepage fleet title reserve across every refreshed inner page. -->
                                    <h3><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h3>
                                    <p class="gl-fleet-card__class"><?= htmlspecialchars($class, ENT_QUOTES, 'UTF-8'); ?></p>
                                </div>
                                <dl class="gl-fleet-card__specs">
                                    <?php if ($capacity > 0): ?><div><dt><?= grandlane_refresh_term($content, 'fleet_passengers', 'Passengers'); ?></dt><dd><?= $capacity; ?></dd></div><?php endif; ?>
                                    <?php if ($luggage > 0): ?><div><dt><?= grandlane_refresh_term($content, 'fleet_luggage', 'Luggage'); ?></dt><dd><?= $luggage; ?> Normal, <?= $luggage; ?> Bags</dd></div><?php endif; ?>
                                    <?php if ($minimumPrice !== null): ?><div><dt><?= grandlane_refresh_term($content, 'fleet_minimum_fare', 'Minimum fare'); ?></dt><dd><?= htmlspecialchars((string) $minimumPrice . ' ' . $currency, ENT_QUOTES, 'UTF-8'); ?></dd></div><?php endif; ?>
                                </dl>
                                <div class="gl-fleet-card__actions"><!-- $$$$$ Anchor both actions to one consistent bottom edge on every refreshed fleet card. -->
                                    <a class="gl-fleet-card__book" href="<?= htmlspecialchars($fleetBookingUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($content, 'book_ride', 'Book a ride'); ?> <?= grandlane_refresh_icon('arrow'); ?></a><!-- $$$$$ Shared fleet booking remains inside the staged blue experience. -->
                                    <a class="gl-fleet-card__more" href="<?= htmlspecialchars($links['ourfleet'] ?? '#fleet', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($content, 'learn_more', 'Learn more'); ?></a>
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
<?php endif; ?>
