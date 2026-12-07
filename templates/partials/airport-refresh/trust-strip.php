<?php
$content = is_array($content ?? null) ? $content : ['terms' => []];
$trustPoints = [
    ['icon' => 'badge-check', 'term' => 'trust_fares', 'fallback' => 'Fixed price guaranteed'],
    ['icon' => 'radar', 'term' => 'trust_tracking', 'fallback' => 'Real-time flight tracking'],
    ['icon' => 'clock-outline', 'term' => 'trust_waiting', 'fallback' => '40 min free waiting'],
    ['icon' => 'star-outline', 'term' => 'trust_rating', 'fallback' => '4.9 stars on Google'],
    ['icon' => 'users', 'term' => 'trust_meet_greet', 'fallback' => 'Airport meet & greet'],
    ['icon' => 'phone', 'term' => 'trust_support', 'fallback' => '24 / 7 availability'],
    ['icon' => 'languages', 'term' => 'trust_chauffeurs', 'fallback' => 'English-speaking chauffeurs'],
    ['icon' => 'wifi', 'term' => 'trust_wifi', 'fallback' => 'Free Wi-Fi onboard'],
    ['icon' => 'baby', 'term' => 'trust_child_seat', 'fallback' => 'Free baby & booster seat'],
    ['icon' => 'credit-card', 'term' => 'trust_card_charges', 'fallback' => 'No extra card charges'],
    ['icon' => 'mail-check', 'term' => 'trust_confirmation', 'fallback' => 'Instant confirmation'],
    ['icon' => 'shield-check', 'term' => 'trust_private', 'fallback' => 'Private, never shared'],
];
?>
<section class="gl-trust-strip" aria-label="Airport transfer inclusions">
    <div class="gl-container">
        <ul class="gl-trust-strip__grid">
            <?php foreach ($trustPoints as $point): ?>
                <li>
                    <span class="gl-trust-strip__icon"><?= grandlane_refresh_icon($point['icon']); ?></span>
                    <span class="gl-trust-strip__label"><?= grandlane_refresh_term($content, $point['term'], $point['fallback']); ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
