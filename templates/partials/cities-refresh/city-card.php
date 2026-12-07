<?php
// $$$$$ Shared directory card consumes normalized records and never derives a route from a numeric ID.
$record = is_array($record ?? null) ? $record : [];
$title = grandlane_refresh_plain_text($record['title'] ?? '');
$summary = grandlane_refresh_excerpt((string) (($record['preview'] ?? '') ?: ($record['text'] ?? '')), 150);
$url = trim((string) ($record['url'] ?? ''));
$image = trim((string) ($record['image_url'] ?? ''));
$alt = grandlane_refresh_plain_text(($record['image_alt'] ?? '') ?: $title);
?>
<?php if ($title !== '' && $url !== ''): ?>
<article class="gl-city-card">
    <?php if ($image !== ''): ?><a class="gl-city-card__media" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><img src="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($alt, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"></a><?php endif; ?>
    <div class="gl-city-card__body">
        <h3><a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></h3>
        <?php if ($summary !== ''): ?><p><?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
        <a class="gl-city-card__link" href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars((string) ($action ?? 'View details'), ENT_QUOTES, 'UTF-8'); ?> <?= grandlane_refresh_icon('arrow'); ?></a>
    </div>
</article>
<?php endif; ?>
