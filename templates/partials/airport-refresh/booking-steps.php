<?php
$content = is_array($content ?? null) ? $content : ['terms' => [], 'booking_steps' => []];
$airportName = grandlane_refresh_plain_text($airport['title'] ?? 'airport');
$steps = is_array($content['booking_steps'] ?? null) ? $content['booking_steps'] : [];
$stepsTitle = str_replace('{airport}', $airportName, grandlane_refresh_term($content, 'steps_title', 'How to book a {airport} transfer.'));
?>
<?php if (!empty($steps)): ?>
<section class="gl-section gl-airport-steps">
    <div class="gl-container gl-airport-steps__layout">
        <div class="gl-section__intro">
            <p class="gl-eyebrow"><?= grandlane_refresh_term($content, 'steps_eyebrow', 'Step by step'); ?></p>
            <h2><?= htmlspecialchars($stepsTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= grandlane_refresh_term($content, 'steps_description', 'Booking takes under a minute.'); ?></p>
            <a class="gl-button gl-button--ghost" href="tel:+41788285835"><?= grandlane_refresh_icon('phone'); ?> <?= grandlane_refresh_term($content, 'talk_to_concierge', 'Talk to concierge'); ?></a>
        </div>
        <ol class="gl-airport-steps__list">
            <?php foreach ($steps as $index => $step): ?>
                <li><span><?= $index + 1; ?></span><p><?= htmlspecialchars((string) $step, ENT_QUOTES, 'UTF-8'); ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>
