<?php $journeyHighlights = is_array($journeyHighlights ?? null) ? $journeyHighlights : []; ?>
<?php if (!empty($journeyHighlights)): ?>
<section class="gl-section gl-zigzags">
    <div class="gl-container">
        <?php foreach ($journeyHighlights as $highlight): ?>
            <article class="gl-split<?= $highlight['image_side'] === 'right' ? ' gl-split--reverse' : ''; ?>">
                <img src="<?= htmlspecialchars($highlight['image_url'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($highlight['image_alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                <div>
                    <?php if (trim($highlight['eyebrow']) !== ''): ?><p class="gl-eyebrow"><?= htmlspecialchars($highlight['eyebrow'], ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                    <h2><?= htmlspecialchars($highlight['title'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><?= htmlspecialchars($highlight['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php if (!empty($highlight['bullets'])): ?><ul class="gl-checks"><?php foreach ($highlight['bullets'] as $bullet): ?><li><?= htmlspecialchars($bullet, ENT_QUOTES, 'UTF-8'); ?></li><?php endforeach; ?></ul><?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
