<?php
$content = is_array($content ?? null) ? $content : ['terms' => []];
$priceTables = is_array($priceTables ?? null) ? $priceTables : [];
$airportName = grandlane_refresh_plain_text($airport['title'] ?? 'Airport');
$pricingTitle = str_replace('{airport}', $airportName, grandlane_refresh_term($content, 'pricing_title', '{airport} transfer prices.'));
?>
<section class="gl-section gl-section--tint gl-airport-pricing" id="prices">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'pricing_eyebrow', 'Fixed pricing'); ?></p>
            <h2><?= htmlspecialchars($pricingTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= grandlane_refresh_term($content, 'pricing_description', 'Review popular routes, journey times and fixed fares.'); ?></p>
        </div>

        <?php if (!empty($priceTables)): ?>
            <div class="gl-airport-price-grid">
                <?php foreach ($priceTables as $index => $table): ?>
                    <article class="gl-airport-price-card">
                        <?php if (trim((string) ($table['title'] ?? '')) !== ''): ?><h3><?= htmlspecialchars(grandlane_refresh_plain_text($table['title']), ENT_QUOTES, 'UTF-8'); ?></h3><?php endif; ?>
                        <div class="gl-airport-price-card__scroll" tabindex="0" role="region" aria-label="Price table <?= $index + 1; ?>"><?= $table['html']; ?></div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="gl-airport-pricing__notice">
                <span><?= grandlane_refresh_term($content, 'trust_fares', 'Fixed all-inclusive fares'); ?></span>
                <span><?= grandlane_refresh_term($content, 'trust_tracking', 'Live flight tracking'); ?></span>
                <span><?= grandlane_refresh_term($content, 'trust_support', '24/7 concierge support'); ?></span>
            </div>
        <?php endif; ?>
    </div>
</section>
