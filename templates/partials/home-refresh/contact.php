    <section class="gl-section gl-contact-details" id="contact-details">
        <div class="gl-container">
            <div class="gl-section__intro">
                <p class="gl-eyebrow"><?= grandlane_home_refresh_term($homeContent, 'contact_eyebrow', 'Get in touch'); ?></p>
                <h2><?= grandlane_home_refresh_term($homeContent, 'contact_title', 'Visit us or drop a line.'); ?></h2>
                <p><?= grandlane_home_refresh_term($homeContent, 'contact_description', 'Our concierge team replies within the hour, every day of the year.'); ?></p>
            </div>
            <div class="gl-contact-details__grid">
                <article class="gl-map-card">
                    <div class="gl-map-card__map">
                        <iframe title="Grandlane Transfer location map" src="https://www.google.com/maps?q=Ackerstrasse%2023%2C%20Kloten%2C%20Switzerland%208302&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        <a class="gl-map-card__place" href="https://share.google/SW8eGLjACKt4CeaUn" target="_blank" rel="noopener">
                            <strong>Ackerstrasse 23</strong>
                            <span>Ackerstrasse 23, 8302 Kloten, Switzerland</span>
                        </a>
                    </div>
                    <div class="gl-map-card__details">
                        <div><?= grandlane_home_test_icon('globe'); ?><span><?= grandlane_home_refresh_term($homeContent, 'address', 'Address'); ?></span><strong>Ackerstrasse 23, 8302<br>Kloten, Switzerland</strong></div>
                        <div><?= grandlane_home_test_icon('phone'); ?><span><?= grandlane_home_refresh_term($homeContent, 'phone', 'Phone'); ?></span><strong><a href="tel:+41788285835">+41 78 828 58 35</a></strong></div>
                        <div><?= grandlane_home_test_icon('arrow'); ?><span><?= grandlane_home_refresh_term($homeContent, 'email', 'Email'); ?></span><strong><a href="mailto:info@grandlanetransfer.com">info@grandlanetransfer.com</a></strong></div>
                    </div>
                </article>
                <article class="gl-message-card">
                    <h3><?= grandlane_home_refresh_term($homeContent, 'message_title', 'Send us a message'); ?></h3>
                    <p><?= grandlane_home_refresh_term($homeContent, 'message_description', "We'll get back within the hour."); ?></p>
                    <form method="post" data-gl-contact-form
                        data-name-required="<?= grandlane_home_refresh_term($homeContent, 'contact_name_required', 'Name field is required.'); ?>"
                        data-email-required="<?= grandlane_home_refresh_term($homeContent, 'contact_email_required', 'A valid email address is required.'); ?>"
                        data-phone-required="<?= grandlane_home_refresh_term($homeContent, 'contact_phone_required', 'Phone field is required.'); ?>"
                        data-captcha-required="<?= grandlane_home_refresh_term($homeContent, 'contact_captcha_required', 'Captcha field is required.'); ?>"
                        data-sending="<?= grandlane_home_refresh_term($homeContent, 'contact_sending', 'Sending...'); ?>"
                        data-unavailable="<?= grandlane_home_refresh_term($homeContent, 'contact_unavailable', 'Contact form is unavailable right now.'); ?>"
                        data-success="<?= grandlane_home_refresh_term($homeContent, 'contact_success', 'Thank you for contacting us.'); ?>"
                        data-error="<?= grandlane_home_refresh_term($homeContent, 'contact_error', 'Unable to send message right now.'); ?>"><!-- $$$$$ JavaScript feedback follows the active language. -->
                        <label><span><?= grandlane_home_refresh_term($homeContent, 'full_name', 'Full name'); ?></span><input type="text" name="name" id="gl-contact-name" placeholder="<?= grandlane_home_refresh_term($homeContent, 'name_placeholder', 'Jane Doe'); ?>" autocomplete="name"></label>
                        <label><span><?= grandlane_home_refresh_term($homeContent, 'email', 'Email'); ?></span><input type="email" name="email" id="gl-contact-email" placeholder="you@example.com" autocomplete="email"></label>
                        <label class="gl-message-card__phone"><span><?= grandlane_home_refresh_term($homeContent, 'phone', 'Phone'); ?></span><input type="tel" name="phone" id="gl-contact-phone" placeholder="+41 ..." autocomplete="tel"></label><!-- $$$$$ Fill the row cleanly after removing the unused Service field. -->
                        <?php // $$$$$ Service removed because the contact-us endpoint neither stores nor emails this field. ?>
                        <label class="gl-message-card__message"><span><?= grandlane_home_refresh_term($homeContent, 'message', 'Message'); ?></span><textarea name="message" id="gl-contact-message" placeholder="<?= grandlane_home_refresh_term($homeContent, 'message_placeholder', 'Tell us about your journey...'); ?>"></textarea></label>
                        <label class="gl-message-card__captcha"><span><?= grandlane_home_refresh_term($homeContent, 'captcha', 'Image captcha'); ?></span><input type="text" name="captcha" id="gl-contact-captcha" placeholder="<?= grandlane_home_refresh_term($homeContent, 'captcha_placeholder', 'Enter captcha'); ?>"><img id="gl-contact-captcha-img" src="<?= $GLOBALS['weburl']; ?>captcha.php" alt="<?= grandlane_home_refresh_term($homeContent, 'captcha', 'Image captcha'); ?>" data-gl-no-image-fallback><!-- $$$$$ A security challenge must remain reloadable and must never be replaced by decorative fallback artwork. --><button type="button" data-gl-refresh-captcha><?= grandlane_home_refresh_term($homeContent, 'captcha_reload', 'Reload'); ?></button></label>
                        <button class="gl-button" type="submit"><?= grandlane_home_refresh_term($homeContent, 'send_message', 'Send message'); ?> <?= grandlane_home_test_icon('arrow'); ?></button>
                    </form>
                </article>
            </div>
        </div>
    </section>
