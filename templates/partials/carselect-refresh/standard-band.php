<?php
// $$$$$ Carselect refresh standard band: the approved proof-point block under the vehicle grid.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$trust = is_array($content['trust'] ?? null) ? $content['trust'] : [];
?>
<section class="gl-carselect-standard">
    <div class="gl-carselect-standard__icon"><?= grandlane_carselect_icon('wifi', 20); ?></div>
    <div class="gl-carselect-standard__copy">
        <h2><?= grandlane_carselect_term($content, 'standard_title', 'The Grandlane standard.'); ?></h2>
        <p><?= grandlane_carselect_term($content, 'standard_text', ''); ?></p>
        <?php 
        /*
        if (!empty($trust)): ?>
        <div class="gl-carselect-standard__trust">
            <?php foreach ($trust as $trustItem): ?>
                <?php $trustValue = grandlane_carselect_term_value($content, (string) ($trustItem['term'] ?? ''), ''); ?>
                <?php if ($trustValue !== ''): ?><span class="gl-carselect-standard__trust-item"><?= grandlane_carselect_icon((string) ($trustItem['icon'] ?? 'check'), 15); ?> <span><?= htmlspecialchars($trustValue, ENT_QUOTES, 'UTF-8'); ?></span></span><?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php endif; 
        */
        ?>
    </div>
</section>
