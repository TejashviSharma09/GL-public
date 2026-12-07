<?php $content = is_array($content ?? null) ? $content : ['terms' => []]; ?>
<section class="gl-section gl-section--blue">
    <div class="gl-container">
        <div class="gl-slider__header">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'reviews_eyebrow', 'Reviews'); ?></p>
                <h2><?= grandlane_refresh_term($content, 'reviews_title', 'Loved on Google.'); ?></h2>
            </div>
            <div class="gl-slider__controls" aria-label="Review slider controls">
                <button type="button" data-gl-slider-previous aria-label="Previous reviews">&larr;</button>
                <span class="gl-slider__status" data-gl-slider-status aria-live="polite"></span>
                <button type="button" data-gl-slider-next aria-label="Next reviews">&rarr;</button>
            </div>
        </div>
        <div class="gl-slider gl-slider--reviews" data-gl-slider data-gl-slider-delay="3500" aria-label="Google reviews" aria-roledescription="carousel">
            <div class="gl-slider__viewport" data-gl-slider-viewport>
                <div class="gl-card-grid gl-card-grid--four gl-slider__track" data-gl-slider-track>
                    <?php foreach (($reviews ?? []) as $review): ?>
                        <article class="gl-review" data-gl-slider-slide>
                            <div class="gl-review__quote" aria-hidden="true">&ldquo;</div>
                            <p class="gl-review__text"><?= htmlspecialchars(grandlane_refresh_plain_text($review['text'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                            <footer class="gl-review__footer">
                                <div class="gl-review__person">
                                    <strong><?= htmlspecialchars(grandlane_refresh_plain_text($review['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></strong>
                                    <small><?= htmlspecialchars(grandlane_refresh_plain_text($review['context'] ?? 'Google review'), ENT_QUOTES, 'UTF-8'); ?></small>
                                </div>
                                <div class="gl-review__score"><span aria-label="5 out of 5 stars">★★★★★</span></div>
                            </footer>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="gl-slider__dots" data-gl-slider-dots aria-label="Choose review slide"></div>
        </div>
    </div>
</section>
