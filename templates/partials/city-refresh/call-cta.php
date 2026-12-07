<?php
// $$$$$ City phone CTA remains page-specific after the Why Grandlane component is centralized.
$content = is_array($content ?? null) ? $content : ['terms' => []];
?>
<section class="gl-city-call">
    <div class="gl-container gl-city-call__inner">
        <div class="gl-city-call__copy">
            <p class="gl-city-call__eyebrow"><?= grandlane_refresh_term($content, 'call_eyebrow', 'Your airport journey partner'); ?></p><!-- $$$$$ Preserve MSG_ALL_GTSCU23 as the original supporting line. -->
            <h2><?= grandlane_refresh_term($content, 'call_title', 'Eliminating hassles from your airport transfers'); ?></h2><!-- $$$$$ Render MSG_ALL_GTSCU24 independently without manufactured punctuation. -->
            <p class="gl-city-call__description"><?= grandlane_refresh_term($content, 'call_description', 'Our concierge team is available to help plan your city transfer.'); ?></p>
        </div>
        <a class="gl-button gl-city-call__action" href="tel:+41788285835"><?= grandlane_refresh_icon('phone'); ?><span><?= grandlane_refresh_term($content, 'call_action', 'Book on call'); ?></span></a>
    </div>
</section>
