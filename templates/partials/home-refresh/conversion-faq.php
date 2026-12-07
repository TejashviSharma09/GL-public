    <section class="gl-section">
        <div class="gl-container">
            <div class="gl-dark-cta">
                <div><p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_home_refresh_term($homeContent, 'corporate_eyebrow', 'Grandlane for business'); ?></p><h2><?= grandlane_home_refresh_term($homeContent, 'corporate_title', 'Move your team with the same care as your guests.'); ?></h2><p><?= grandlane_home_refresh_term($homeContent, 'corporate_description', 'Account bookings, VIP coordination, airport transfers and dedicated event dispatch.'); ?></p><a class="gl-button" href="<?= htmlspecialchars($defaultLinks['contact'] ?? '#contact-details', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'talk_to_team', 'Talk to our team'); ?></a></div><!-- $$$$$ Corporate contact CTA opens the localized blue contact page. -->
                <!-- $$$$$ Six translated corporate cards replace the four generic legacy labels. -->
                <div class="gl-dark-cta__stats"><span><?= grandlane_home_refresh_term($homeContent, 'corporate_account_manager', 'Personal account manager'); ?></span><span><?= grandlane_home_refresh_term($homeContent, 'corporate_chauffeur_coordination', 'Chauffeur coordination'); ?></span><span><?= grandlane_home_refresh_term($homeContent, 'corporate_flexible_scheduling', 'Flexible scheduling'); ?></span><span><?= grandlane_home_refresh_term($homeContent, 'corporate_priority_support', 'Priority support'); ?></span><span><?= grandlane_home_refresh_term($homeContent, 'corporate_luxury_fleet', 'Luxury fleet'); ?></span><span><?= grandlane_home_refresh_term($homeContent, 'corporate_punctual_transfers', 'Punctual transfers'); ?></span></div>
            </div>
        </div>
    </section>

    <section class="gl-section gl-faq-section" id="faq">
        <div class="gl-container gl-faq-layout">
            <div><p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'faq_eyebrow', 'FAQ'); ?></p><h2><?= grandlane_home_refresh_term($homeContent, 'faq_title', 'Questions, answered.'); ?></h2><p><?= grandlane_home_refresh_term($homeContent, 'faq_description', 'Everything you need to know about booking, pricing and travelling with Grandlane. Still curious? Our concierge team is one call away.'); ?></p><a class="gl-button gl-faq__concierge" href="tel:+41788285835"><?= grandlane_home_test_icon('phone'); ?> <?= grandlane_home_refresh_term($homeContent, 'talk_to_concierge', 'Talk to concierge'); ?></a></div>
            <?php /* $$$$$ Keep the FAQ rows together and place the new View All action after the accordion. */ ?>
            <div class="gl-faq-column">
                <div class="gl-faq-list">
                    <?php foreach ($faqs as $index => $faq): ?>
                        <?php $faqIsOpen = $index === 0; // $$$$$ Initial cross/plus state matches the initial accordion state. ?>
                        <article class="gl-faq <?= $faqIsOpen ? 'is-open' : ''; ?>">
                            <button type="button" aria-expanded="<?= $faqIsOpen ? 'true' : 'false'; ?>">
                                <?= htmlspecialchars($faq[0], ENT_QUOTES, 'UTF-8'); ?>
                                <span class="gl-faq__toggle" aria-hidden="true"><?= $faqIsOpen ? '×' : '+'; ?></span>
                            </button>
                            <p><?= htmlspecialchars($faq[1], ENT_QUOTES, 'UTF-8'); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="gl-faq__actions"><a class="gl-button gl-button--ghost" href="<?= htmlspecialchars($defaultLinks['faq'] ?? '#faq', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'view_all', 'View All'); ?></a></div>
            </div>
        </div>
    </section>

    <section class="gl-section" id="contact">
        <div class="gl-container">
            <div class="gl-ready"><h2><?= grandlane_home_refresh_term($homeContent, 'ready_title', 'Ready when you are.'); ?></h2><p><?= grandlane_home_refresh_term($homeContent, 'ready_description', 'Reserve your chauffeur in under a minute, or speak with our concierge team.'); ?></p><a class="gl-button" href="<?= htmlspecialchars($defaultLinks['booknow'] ?? '#booking', ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_home_refresh_term($homeContent, 'book_ride', 'Book a ride'); ?></a><a class="gl-link" href="tel:+41788285835">+41 78 828 58 35</a></div><!-- $$$$$ Main conversion CTA opens the localized blue booking page. -->
        </div>
    </section>
