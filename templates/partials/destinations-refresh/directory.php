<?php
// $$$$$ Initial directory partial consumes only escaped controller-grouped records; detailed card styling remains in the next page phase.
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
                    <section class="gl-destinations-country" aria-labelledby="destination-country-<?= (int) ($group['id'] ?? 0); ?>">
                        <h3 id="destination-country-<?= (int) ($group['id'] ?? 0); ?>"><?= htmlspecialchars((string) ($group['name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                        <ul class="gl-destinations-country__list">
                            <?php foreach (($group['airports'] ?? []) as $airport): ?>
                                <li>
                                    <a href="<?= htmlspecialchars((string) ($airport['url'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                                        <span><?= htmlspecialchars(grandlane_refresh_plain_text($airport['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="gl-section__intro" role="status">
                <h3><?= grandlane_refresh_term($content, 'empty_title', 'No destinations are available.'); ?></h3>
                <p><?= grandlane_refresh_term($content, 'empty_description', 'Please contact our concierge team to arrange your journey.'); ?></p>
            </div>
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
