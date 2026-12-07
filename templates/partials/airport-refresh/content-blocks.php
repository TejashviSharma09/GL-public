<?php $content = is_array($content ?? null) ? $content : ['terms' => []]; ?>
<?php if (!empty($blocks)): ?>
<section class="gl-section gl-airport-content">
    <div class="gl-container">
        <!--<div class="gl-section__intro">-->
        <!--    <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'content_eyebrow', 'Airport transfer service'); ?></p>-->
        <!--    <h2><?= htmlspecialchars(grandlane_refresh_plain_text($airport['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>-->
        <!--</div>-->
        <div class="gl-airport-blocks">
            <?php foreach ($blocks as $index => $block): ?>
                <article class="gl-airport-block <?= $index % 2 === 1 ? 'gl-airport-block--reverse' : ''; ?> <?= empty($block['image']) ? 'gl-airport-block--copy-only' : ''; ?>"><!-- $$$$$ Image-free record blocks, including text4, retain the original full-width presentation. -->
                    <?php if (!empty($block['image'])): ?>
                        <div class="gl-airport-block__image"><img src="<?= htmlspecialchars($block['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars($block['alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"></div>
                    <?php endif; ?>
                    <div class="gl-airport-block__copy">
                        <?php if (!empty($block['title'])): ?><h2 style="margin: 0 0 16px !important; color: #172033 !important; font-size: clamp(1.6rem, 2.5vw, 2.35rem) !important; line-height: 1.1 !important;"><?= htmlspecialchars(grandlane_refresh_plain_text($block['title']), ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
                        <div class="gl-airport-rich-text"><?= $block['body']; // $$$$$ Shared responsive rich-text boundary covers headings, paragraphs, media, lists, and record tables. ?></div>
                        <?php if ($index === 0): ?>
                            <div class="gl-airport-block__actions">
                                <a class="gl-button" href="<?= htmlspecialchars(grandlane_refresh_blue_preview_url($links['booknow'] ?? '', '#booking'), ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_refresh_term($content, 'book_transfer', 'Book your transfer'); ?> <?= grandlane_refresh_icon('arrow'); ?></a><!-- $$$$$ Airport content CTA uses the same localized blue booking destination as fleet cards. -->
                                <a class="gl-button gl-button--ghost" href="tel:+41788285835"><?= grandlane_refresh_icon('phone'); ?> <?= grandlane_refresh_term($content, 'book_on_call', 'Book on call'); ?></a>
                            </div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
