<?php
// $$$$$ Directory orchestration delegates country cards and the empty state to isolated page-specific partials.
$groups = is_array($groups ?? null) ? $groups : [];
$content = is_array($content ?? null) ? $content : ['terms' => []];
?>
<section class="gl-section gl-destinations-directory" aria-labelledby="destinations-directory-title">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'directory_eyebrow', 'Where we drive'); ?></p>
            <h2 id="destinations-directory-title"><?= grandlane_refresh_term($content, 'directory_title', 'Airports across Europe.'); ?></h2>
            <p><?= grandlane_refresh_term($content, 'directory_description', 'Choose an airport to view its private transfer service, local information and booking options.'); ?></p>
        </div>

        <?php if ($groups): ?>
            <div class="gl-destinations-directory__groups">
                <?php foreach ($groups as $group): ?>
                    <?php $this->insert('partials/destinations-refresh/country-group', ['group' => $group, 'content' => $content]); // $$$$$ Each country owns a semantic heading and localized named airport cards. ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <?php $this->insert('partials/destinations-refresh/empty-state', ['content' => $content, 'links' => $links]); // $$$$$ Missing valid localized airport URLs produce an actionable, accessible empty state. ?>
        <?php endif; ?>

        <?php if ($groups): ?>
            <?php /* $$$$$ Restore MSG_ALL_DEST1 and MSG_ALL_DEST2 directly after the destination listings, matching the live content order. */ ?>
            <div class="gl-destinations-directory__body">
                <p><?= grandlane_refresh_term($content, 'directory_body_one', 'Explore Grandlane Transfer’s wide network of chauffeurs and transfer destinations designed to make travel effortless, reliable, and comfortable.'); ?></p>
                <p><?= grandlane_refresh_term($content, 'directory_body_two', 'Choose the destination that fits your itinerary and enjoy a relaxed, hassle-free ride from start to finish.'); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>
