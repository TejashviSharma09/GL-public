<?php
// $$$$$ Dedicated all-Switzerland airport slider; the previous top-airports partial remains available separately.
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$airports = is_array($airports ?? null) ? $airports : [];
$defaultLinks = is_array($defaultLinks ?? null) ? $defaultLinks : [];
$destinationsUrl = (string) ($defaultLinks['destinations'] ?? '#');
?>
<?php if (!empty($airports)): ?>
<section class="gl-section gl-home-airports gl-home-airports--slider" id="switzerland-airports">
    <div class="gl-container">
        <div class="gl-slider__header">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'swiss_airports_eyebrow', 'Airport transfers'); ?></p>
                <h2><?= grandlane_home_refresh_term($homeContent, 'swiss_airports_title', 'Airports across Switzerland.'); ?></h2>
                <p><?= grandlane_home_refresh_term($homeContent, 'swiss_airports_description', 'Choose a Swiss airport for private arrival and departure transfers.'); ?></p>
            </div>
            <div class="gl-slider__controls" aria-label="Airport slider controls">
                <button type="button" data-gl-slider-previous aria-label="Previous airports">&larr;</button>
                <span class="gl-slider__status" data-gl-slider-status aria-live="polite"></span>
                <button type="button" data-gl-slider-next aria-label="Next airports">&rarr;</button>
            </div>
        </div>

        <div class="gl-slider gl-slider--airports" data-gl-slider data-gl-slider-delay="4000" aria-label="Airports across Switzerland" aria-roledescription="carousel">
            <div class="gl-slider__viewport" data-gl-slider-viewport>
                <div class="gl-slider__track" data-gl-slider-track>
                    <?php foreach ($airports as $airport): ?>
                        <?php
                        $airportTitle = grandlane_home_refresh_plain_text((string) ($airport['title'] ?? ''));
                        $airportUrl = (string) ($airport['url'] ?? '');
                        $airportImage = (string) ($airport['image_url'] ?? '');
                        $airportAlt = grandlane_home_refresh_plain_text((string) (($airport['image_alt'] ?? '') ?: $airportTitle));
                        ?>
                        <article class="gl-home-airport-card" data-gl-slider-slide>
                            <a href="<?= htmlspecialchars($airportUrl, ENT_QUOTES, 'UTF-8'); ?>">
                                <span class="gl-home-airport-card__media<?= $airportImage === '' ? ' gl-home-airport-card__media--empty' : ''; ?>">
                                    <?php if ($airportImage !== ''): ?>
                                        <img src="<?= htmlspecialchars($airportImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($airportAlt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                    <?php else: ?>
                                        <span class="gl-home-airport-card__airport-mark" aria-hidden="true">✈</span>
                                    <?php endif; ?>
                                </span>
                                <span class="gl-home-airport-card__body">
                                    <strong><?= htmlspecialchars($airportTitle, ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <span><?= grandlane_home_refresh_term($homeContent, 'view_transfer', 'View transfer'); ?> <?= grandlane_home_test_icon('arrow'); ?></span>
                                </span>
                            </a>
                        </article>
                    <?php endforeach; ?>

                    <article class="gl-home-airport-card gl-home-airport-card--view-all" data-gl-slider-slide>
                        <a href="<?= htmlspecialchars($destinationsUrl, ENT_QUOTES, 'UTF-8'); ?>">
                            <span class="gl-home-airport-card__all-mark" aria-hidden="true"><?= grandlane_home_test_icon('arrow'); ?></span>
                            <span class="gl-home-airport-card__all-copy">
                                <small><?= grandlane_home_refresh_term($homeContent, 'swiss_airports_eyebrow', 'Airport transfers'); ?></small>
                                <strong><?= grandlane_home_refresh_term($homeContent, 'view_all', 'View All'); ?></strong>
                                <span><?= grandlane_home_refresh_term($homeContent, 'all_destinations', 'All destinations'); ?></span>
                            </span>
                        </a>
                    </article>
                </div>
            </div>
            <div class="gl-slider__dots" data-gl-slider-dots aria-label="Choose airport slide"></div>
        </div>
    </div>
</section>
<?php endif; ?>
