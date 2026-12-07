<?php $content = is_array($content ?? null) ? $content : ['terms' => []]; ?>
<?php if (!empty($faqs)): ?>
<section class="gl-section gl-faq-section" id="faq">
    <div class="gl-container gl-faq-layout">
        <div>
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'faq_eyebrow', 'FAQ'); ?></p>
            <h2><?= grandlane_refresh_term($content, 'faq_title', 'Questions, answered.'); ?></h2>
            <a class="gl-button gl-faq__concierge" href="tel:+41788285835"><?= grandlane_refresh_icon('phone'); ?> <?= grandlane_refresh_term($content, 'talk_to_concierge', 'Talk to concierge'); ?></a>
        </div>
        <div class="gl-faq-column">
            <div class="gl-faq-list">
                <?php foreach ($faqs as $index => $faq): ?>
                    <?php $faqIsOpen = $index === 0; ?>
                    <article class="gl-faq <?= $faqIsOpen ? 'is-open' : ''; ?>">
                        <button type="button" aria-expanded="<?= $faqIsOpen ? 'true' : 'false'; ?>">
                            <?= htmlspecialchars(grandlane_refresh_plain_text($faq['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                            <span class="gl-faq__toggle" aria-hidden="true"><?= $faqIsOpen ? '&times;' : '+'; ?></span>
                        </button>
                        <p><?= htmlspecialchars(grandlane_refresh_excerpt((string) ($faq['text'] ?? ''), 420), ENT_QUOTES, 'UTF-8'); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($viewAllUrl)): ?>
                <!-- $$$$$ Match the homepage FAQ action placement and understated secondary-button treatment. -->
                <div class="gl-faq__actions">
                    <a class="gl-button gl-button--ghost gl-faq__view-all" href="<?= htmlspecialchars((string) $viewAllUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars((string) ($viewAllLabel ?? 'View All'), ENT_QUOTES, 'UTF-8'); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
