<?php
// $$$$$ One country group renders controller-resolved airports without querying or rebuilding URLs in the view.
$group = is_array($group ?? null) ? $group : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
$airports = is_array($group['airports'] ?? null) ? $group['airports'] : [];
$countryId = (int) ($group['id'] ?? 0);
$countrySlug = $countryId > 0 ? (string) $countryId : 'other';
?>
<?php if ($airports): ?>
<section class="gl-destinations-country" aria-labelledby="destination-country-<?= htmlspecialchars($countrySlug, ENT_QUOTES, 'UTF-8'); ?>">
    <header class="gl-destinations-country__header">
        <h3 id="destination-country-<?= htmlspecialchars($countrySlug, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars((string) ($group['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
    </header>
    <ul class="gl-destinations-country__list">
        <?php foreach ($airports as $airport): ?>
            <?php
            $airportTitle = grandlane_refresh_plain_text($airport['title'] ?? '');
            $airportUrl = trim((string) ($airport['url'] ?? ''));
            if ($airportTitle === '' || $airportUrl === '') {
                continue; // $$$$$ Defensively suppress incomplete records even though the controller already validates named URLs.
            }
            ?>
            <li>
                <a href="<?= htmlspecialchars($airportUrl, ENT_QUOTES, 'UTF-8'); ?>">
                    <span><?= htmlspecialchars($airportTitle, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
<?php endif; ?>
