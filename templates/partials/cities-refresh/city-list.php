<?php
// $$$$$ City source stays visually and semantically separate using a clean text-first directory.
$records = is_array($records ?? null) ? $records : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
?>
<section class="gl-section gl-city-directory" id="cities">
    <div class="gl-container">
        <div class="gl-section__intro"><p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'cities_eyebrow', 'Where we drive'); ?></p><h2><?= grandlane_refresh_term($content, 'cities_title', 'Our Top Cities'); ?></h2><p><?= grandlane_refresh_term($content, 'cities_description', 'Choose a city to explore private chauffeur transfers and booking options.'); ?></p></div>
        <?php if ($records): ?><ul class="gl-city-link-grid"><?php foreach ($records as $record) { $this->insert('partials/cities-refresh/directory-link', ['record' => $record]); } ?></ul><?php else: ?><?php $this->insert('partials/cities-refresh/empty-state', ['content' => $content, 'links' => $links]); ?><?php endif; ?>
    </div>
</section>
