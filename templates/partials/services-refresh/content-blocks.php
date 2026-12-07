<?php
// $$$$$ Isolated service content renderer maps existing rich-text records onto the blue alternating layout.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$service = is_array($service ?? null) ? $service : [];
$blocks = is_array($blocks ?? null) ? $blocks : [];
?>
<?php if (!empty($blocks)): ?>
<section class="gl-section gl-airport-content gl-service-content">
    <div class="gl-container">
        <!--<div class="gl-section__intro">-->
        <!--    <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'content_eyebrow', 'Chauffeur service'); ?></p>-->
        <!--    <h2><?= htmlspecialchars(grandlane_refresh_plain_text($service['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h2>-->
        <!--</div>-->
        <div class="gl-airport-blocks">
            <?php foreach ($blocks as $index => $block): ?>
                <article class="gl-airport-block <?= $index % 2 === 1 ? 'gl-airport-block--reverse' : ''; ?> <?= empty($block['image']) ? 'gl-airport-block--copy-only' : ''; ?>"><!-- $$$$$ Image-free service records use the full content width instead of reserving a blank media column. -->
                    <?php if (!empty($block['image'])): ?>
                        <div class="gl-airport-block__image"><img src="<?= htmlspecialchars((string) $block['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?= htmlspecialchars(grandlane_refresh_plain_text($block['alt'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"></div>
                    <?php endif; ?>
                    <div class="gl-airport-block__copy">
                        <?php if (!empty($block['title'])): ?><h2 style="margin: 0 0 16px !important; color: #172033 !important; font-size: clamp(1.6rem, 2.5vw, 2.35rem) !important; line-height: 1.1 !important;"><?= htmlspecialchars(grandlane_refresh_plain_text($block['title']), ENT_QUOTES, 'UTF-8'); ?></h2><?php endif; ?>
                        <div class="gl-airport-rich-text gl-service-content__body"><?= $block['body']; // $$$$$ Preserve trusted dashboard rich text inside the shared responsive and service-scoped typography boundary. ?></div>
                        <?php if ($index === 0): ?>
                            <div class="gl-airport-block__actions">
                                <a class="gl-button" href="#booking-form"><?= grandlane_refresh_term($content, 'book_service', 'Book this service'); ?> <?= grandlane_refresh_icon('arrow'); ?></a>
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
