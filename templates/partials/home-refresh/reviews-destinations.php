	<section class="gl-section gl-section--blue">
		<div class="gl-container">
			<?php /* $$$$$ Modern reviews slider header keeps the existing heading and adds accessible controls. */ ?>
			<div class="gl-slider__header">
					<div class="gl-section__intro"><p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'reviews_eyebrow', 'Reviews'); ?></p><h2><?= grandlane_home_refresh_term($homeContent, 'reviews_title', 'Loved on Google.'); ?></h2></div>
				<div class="gl-slider__controls" aria-label="Review slider controls">
					<button type="button" data-gl-slider-previous aria-label="Previous reviews">←</button>
					<span class="gl-slider__status" data-gl-slider-status aria-live="polite"></span>
					<button type="button" data-gl-slider-next aria-label="Next reviews">→</button>
				</div>
			</div>
			<?php /* $$$$$ Existing review cards remain intact inside an autoplaying, swipeable slider viewport. */ ?>
			<div class="gl-slider gl-slider--reviews" data-gl-slider data-gl-slider-delay="3500" aria-label="Google reviews" aria-roledescription="carousel">
				<div class="gl-slider__viewport" data-gl-slider-viewport>
					<div class="gl-card-grid gl-card-grid--four gl-slider__track" data-gl-slider-track>
						<?php foreach ($reviews as $reviewIndex => $review): ?>
							<?php /* $$$$$ Reference review structure: quote, aligned body, divider, reviewer details, stars and age. */ ?>
							<article class="gl-review" data-gl-slider-slide>
						<div class="gl-review__quote" aria-hidden="true">&ldquo;</div>
						<p class="gl-review__text"><?= htmlspecialchars(html_entity_decode($review[1], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?></p>
                        <footer class="gl-review__footer">
                            <div class="gl-review__person">
                                <strong><?= htmlspecialchars($review[0], ENT_QUOTES, 'UTF-8'); ?></strong>
                                <small><?= htmlspecialchars($reviewDetails[$reviewIndex][0] ?? 'Google review', ENT_QUOTES, 'UTF-8'); ?></small>
                            </div>
                            <div class="gl-review__score">
                                <span aria-label="5 out of 5 stars">★★★★★</span>
                                <small><?= htmlspecialchars($reviewDetails[$reviewIndex][1] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                            </div>
                        </footer>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="gl-slider__dots" data-gl-slider-dots aria-label="Choose review slide"></div>
			</div>
		</div>
	</section>

    <section class="gl-section" id="cities">
        <div class="gl-container">
            <?php /* $$$$$ Match the reference destinations heading and retain the existing destination action. */ ?>
            <div class="gl-section__intro gl-section__intro--row"><div><p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'cities_eyebrow', 'Where we drive'); ?></p><h2><?= grandlane_home_refresh_term($homeContent, 'cities_title', 'Switzerland, end to end.'); ?></h2></div><a class="gl-button gl-button--ghost gl-cities__all" href="<?= htmlspecialchars($defaultLinks['destinations'] ?? '#contact', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'all_destinations', 'All destinations'); ?></a></div>
            <?php /* $$$$$ City spans retain the visual hover treatment while their inner links use localized admin routes. */ ?>
            <div class="gl-city-grid"><?php foreach ($cityItems as $city): ?><span><a href="<?= htmlspecialchars($city['url'], ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($city['title'], ENT_QUOTES, 'UTF-8'); ?></a></span><?php endforeach; ?></div>
        </div>
    </section>
