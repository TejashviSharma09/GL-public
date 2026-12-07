    <section class="gl-section gl-journal-section" id="journal">
        <div class="gl-container">
            <div class="gl-section__intro gl-section__intro--row"><div><p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'journal_eyebrow', 'Journal'); ?></p><h2><?= grandlane_home_refresh_term($homeContent, 'journal_title', 'Featured stories.'); ?></h2></div><a class="gl-button gl-button--ghost" href="<?= htmlspecialchars($defaultLinks['blog'] ?? '#', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'all_articles', 'All articles'); ?></a></div>
            <div class="gl-journal-grid">
                <?php foreach ($journalStories as $story): ?>
                    <?php
                    // $$$$$ Normalize admin-stored entities before the single final HTML escape.
                    $storyUrl = html_entity_decode((string) ($story['url'] ?? '#'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $storyImage = html_entity_decode((string) ($story['image'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $storyTitle = grandlane_home_refresh_plain_text((string) ($story['title'] ?? ''));
                    $storyCategory = grandlane_home_refresh_plain_text((string) ($story['category'] ?? ''));
                    $storyDate = grandlane_home_refresh_plain_text((string) ($story['date'] ?? ''));
                    $storyDescription = grandlane_home_refresh_plain_text((string) ($story['description'] ?? ''));
                    ?>
                    <article class="gl-journal-card">
                        <a href="<?= htmlspecialchars($storyUrl, ENT_QUOTES, 'UTF-8'); ?>" class="gl-journal-card__image"><img src="<?= htmlspecialchars($storyImage, ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($storyTitle, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"></a>
                        <div class="gl-journal-card__body">
                            <div class="gl-journal-card__meta"><span><?= htmlspecialchars($storyCategory, ENT_QUOTES, 'UTF-8'); ?></span><time><?= htmlspecialchars($storyDate, ENT_QUOTES, 'UTF-8'); ?></time></div>
                            <h3><a href="<?= htmlspecialchars($storyUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($storyTitle, ENT_QUOTES, 'UTF-8'); ?></a></h3>
                            <p><?= htmlspecialchars($storyDescription, ENT_QUOTES, 'UTF-8'); ?></p>
                            <a class="gl-journal-card__link" href="<?= htmlspecialchars($storyUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'read_more', 'Read more'); ?> <?= grandlane_home_test_icon('arrow'); ?></a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php
    // Build the gallery from local optimized assets so adding a file to the folder adds it to the grid.
    $galleryDirectory = dirname(__DIR__, 3) . '/images/gl-gallery/';
    $galleryFiles = is_dir($galleryDirectory) ? scandir($galleryDirectory) : [];
    $galleryFiles = array_values(array_filter($galleryFiles ?: [], static function ($filename) use ($galleryDirectory): bool {
        return is_file($galleryDirectory . $filename)
            && preg_match('/\.(?:avif|gif|jpe?g|png|webp)$/i', $filename) === 1;
    }));
    natcasesort($galleryFiles);
    $galleryFiles = array_values($galleryFiles);
    ?>
    <section class="gl-section gl-gallery-section" id="gallery">
        <div class="gl-container">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'gallery_eyebrow', 'Gallery'); ?></p>
                <h2><?= grandlane_home_refresh_term($homeContent, 'gallery_title', 'Grandlane moments.'); ?></h2>
                <p><?= grandlane_home_refresh_term($homeContent, 'gallery_description', 'A look at our vehicles, journeys and chauffeur service across Switzerland.'); ?></p>
            </div>
            <div class="gl-gallery-grid" role="list" aria-label="Grandlane Transfer gallery">
                <?php foreach ($galleryFiles as $index => $galleryFilename): ?>
                    <?php
                    $galleryImagePath = $galleryDirectory . $galleryFilename;
                    $galleryImageSize = getimagesize($galleryImagePath);
                    $galleryWidth = (int) ($galleryImageSize[0] ?? 385);
                    $galleryHeight = (int) ($galleryImageSize[1] ?? 300);
                    $galleryImageUrl = rtrim((string) $GLOBALS['weburl'], '/') . '/images/gl-gallery/' . rawurlencode($galleryFilename);
                    ?>
                    <figure class="gl-gallery-grid__item" role="listitem">
                        <img src="<?= htmlspecialchars($galleryImageUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Grandlane Transfer gallery image <?= htmlspecialchars((string) ($index + 1), ENT_QUOTES, 'UTF-8'); ?>" width="<?= $galleryWidth; ?>" height="<?= $galleryHeight; ?>" loading="lazy" decoding="async">
                    </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
