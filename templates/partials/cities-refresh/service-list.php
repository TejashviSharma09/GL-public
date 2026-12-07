<?php
// $$$$$ Service records use the same simple directory treatment and localized named refresh URLs.
$records = is_array($records ?? null) ? $records : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
?>
<section class="gl-section gl-city-directory" id="services">
    <div class="gl-container">
        <div class="gl-section__intro"><p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'services_eyebrow', 'Ways to travel'); ?></p><h2><?= grandlane_refresh_term($content, 'services_title', 'Services'); ?></h2><p><?= grandlane_refresh_term($content, 'services_description', 'Explore airport transfers, hourly hire and specialist chauffeur services.'); ?></p></div>
        <?php if ($records): ?><ul class="gl-city-link-grid"><?php foreach ($records as $record) { $this->insert('partials/cities-refresh/directory-link', ['record' => $record]); } ?></ul><?php else: ?><?php $this->insert('partials/cities-refresh/empty-state', ['content' => $content, 'links' => $links]); ?><?php endif; ?>
    </div>
</section>
