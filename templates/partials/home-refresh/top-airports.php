<?php
global $CCpu;
$homeContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$topairport = is_array($topairport ?? null) ? $topairport : [];
?>
<?php if (!empty($topairport)): ?>
<section class="gl-section gl-home-airports" id="top-airports">
    <div class="gl-container">
        <div class="gl-section__intro gl-section__intro--row">
            <div>
                <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'top_airports_eyebrow', 'Airport transfers'); ?></p>
                <h2><?= grandlane_home_refresh_term($homeContent, 'top_airports_title', 'Our top airports.'); ?></h2>
                <p><?= grandlane_home_refresh_term($homeContent, 'top_airports_description', "Private arrivals and departures at Switzerland's busiest airports."); ?></p>
            </div>
            <!-- <a class="gl-button gl-button--ghost" href="<?= htmlspecialchars($defaultLinks['destinations'] ?? '#cities', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'all_destinations', 'All destinations'); ?></a> -->
        </div>
        <div class="gl-home-airports__grid">
            <?php foreach ($topairport as $airport): ?>
                <?php
                $airportImage = '';
                foreach (['image', 'text1_file', 'text2_file', 'text3_file', 'text4_file'] as $imageField) {
                    if (!empty($airport[$imageField])) {
                        $airportImage = $GLOBALS['uploadairporturl'] . $airport[$imageField];
                        break;
                    }
				}
				$airportTitle = grandlane_home_refresh_plain_text((string) ($airport['title'] ?? ''));
				$airportUrl = (string) ($airport['refresh_url'] ?? ''); // $$$$$ Controller supplies the direct current-language ws_cpu slug URL.
                ?>
                <article class="gl-home-airport-card">
                    <a href="<?= htmlspecialchars($airportUrl, ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="gl-home-airport-card__media">
                            <?php if ($airportImage !== ''): ?><img src="<?= htmlspecialchars($airportImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($airportTitle, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><?php endif; ?>
                        </span>
                        <span class="gl-home-airport-card__body"><strong><?= htmlspecialchars($airportTitle, ENT_QUOTES, 'UTF-8'); ?></strong><span><?= grandlane_home_refresh_term($homeContent, 'view_transfer', 'View transfer'); ?> <?= grandlane_home_test_icon('arrow'); ?></span></span>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
