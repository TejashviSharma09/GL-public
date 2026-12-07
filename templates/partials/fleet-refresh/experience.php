<?php
// $$$$$ Fleet refresh experience zigzag: config-driven rows reusing the shared translated copy keys.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$rows = is_array($content['experience'] ?? null) ? $content['experience'] : [];
$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/');
?>
<?php if (!empty($rows)): ?>
<section class="gl-fleet-experience">
    <div class="gl-container gl-fleet-experience__rows">
        <?php foreach ($rows as $index => $row): ?>
        <?php
        $imagePath = trim((string) ($row['image'] ?? ''));
        $imageAlt = grandlane_fleet_term_value($content, (string) ($row['alt'] ?? ''), '');
        $bullets = is_array($row['bullets'] ?? null) ? $row['bullets'] : [];
        ?>
        <article class="gl-fleet-experience__row<?= ((int) $index % 2 === 1) ? ' gl-fleet-experience__row--reverse' : ''; ?>">
            <div class="gl-fleet-experience__media">
                <?php if ($imagePath !== ''): ?><img src="<?= htmlspecialchars($baseUrl . '/' . ltrim($imagePath, '/'), ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><?php endif; ?>
            </div>
            <div class="gl-fleet-experience__copy">
                <p class="gl-fleet-experience__kicker"><?= grandlane_fleet_term($content, (string) ($row['kicker'] ?? ''), ''); ?></p>
                <h3><?= grandlane_fleet_term($content, (string) ($row['title'] ?? ''), ''); ?></h3>
                <p class="gl-fleet-experience__text"><?= grandlane_fleet_term($content, (string) ($row['text'] ?? ''), ''); ?></p>
                <?php if (!empty($bullets)): ?>
                <ul class="gl-fleet-experience__bullets">
                    <?php foreach ($bullets as $bulletKey): ?><li><?= grandlane_fleet_icon('check'); ?> <span><?= grandlane_fleet_term($content, (string) $bulletKey, ''); ?></span></li><?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
