<?php
// $$$$$ Fleet refresh assurance cards: four config-driven proof points reusing the shared icon set.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$cards = is_array($content['assurance'] ?? null) ? $content['assurance'] : [];
?>
<?php if (!empty($cards)): ?>
<section class="gl-fleet-assurance">
    <div class="gl-container">
        <div class="gl-fleet-assurance__grid">
            <?php foreach ($cards as $card): ?>
            <article class="gl-fleet-assurance__card">
                <span class="gl-fleet-assurance__icon"><?= grandlane_fleet_icon((string) ($card['icon'] ?? 'check'), 22); ?></span>
                <h3><?= grandlane_fleet_term($content, (string) ($card['title'] ?? ''), ''); ?></h3>
                <p><?= grandlane_fleet_term($content, (string) ($card['text'] ?? ''), ''); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
