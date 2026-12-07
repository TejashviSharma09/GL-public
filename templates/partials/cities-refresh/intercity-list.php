<?php
// $$$$$ Intercity records use the same simple directory treatment while retaining their localized named refresh URLs.
$records = is_array($records ?? null) ? $records : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
?>
<section class="gl-section gl-section--soft gl-city-directory" id="intercity-rides">
    <div class="gl-container">
        <div class="gl-section__intro"><p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'intercity_eyebrow', 'City to city'); ?></p><h2><?= grandlane_refresh_term($content, 'intercity_title', 'Intercity rides'); ?></h2><p><?= grandlane_refresh_term($content, 'intercity_description', 'Travel between leading Swiss cities with a private chauffeur.'); ?></p></div>
        <?php if ($records): ?><ul class="gl-city-link-grid"><?php foreach ($records as $record) { $this->insert('partials/cities-refresh/directory-link', ['record' => $record]); } ?></ul><?php else: ?><?php $this->insert('partials/cities-refresh/empty-state', ['content' => $content, 'links' => $links]); ?><?php endif; ?>
    </div>
</section>
