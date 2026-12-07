<?php
// $$$$$ Fleet refresh closing call to action: rounded brand-gradient card matching the Lovable reference.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$links = is_array($links ?? null) ? $links : [];
$bookingUrl = (string) ($links['booknow'] ?? '#booking');
?>
<?php /* $$$$$ Previous full-width banner CTA retained for rollback and visual comparison.
$baseUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/');
$ctaImagePath = trim((string) ($content['hero_image'] ?? ''));
$ctaImageUrl = $ctaImagePath !== '' ? $baseUrl . '/' . ltrim($ctaImagePath, '/') : grandlane_refresh_inner_banner_url();
<section class="gl-fleet-cta" style="background-image: url('<?= htmlspecialchars($ctaImageUrl, ENT_QUOTES, 'UTF-8'); ?>');">
    <div class="gl-container gl-fleet-cta__inner">
        <h2><?= grandlane_fleet_term($content, 'cta_title', 'Ready when you are.'); ?></h2>
        <p><?= grandlane_fleet_term($content, 'cta_description', ''); ?></p>
        <div class="gl-fleet-cta__actions">
            <a class="gl-fleet-detail__book" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_fleet_term($content, 'cta_button', 'Book your ride'); ?> <?= grandlane_fleet_icon('arrow'); ?></a>
            <a class="gl-fleet-cta__phone" href="tel:+41788285835"><?= grandlane_fleet_icon('phone'); ?> +41 78 828 58 35</a>
        </div>
    </div>
</section>
*/ ?>
<section class="gl-fleet-cta">
    <div class="gl-container">
        <div class="gl-fleet-cta__card">
            <h2><?= grandlane_fleet_term($content, 'cta_title', 'Ready when you are.'); ?></h2>
            <p><?= grandlane_fleet_term($content, 'cta_description', ''); ?></p>
            <div class="gl-fleet-cta__actions">
                <a class="gl-fleet-detail__book" href="<?= htmlspecialchars($bookingUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= grandlane_fleet_term($content, 'cta_button', 'Book your ride'); ?> <?= grandlane_fleet_icon('arrow'); ?></a>
                <a class="gl-fleet-cta__phone" href="tel:+41788285835"><?= grandlane_fleet_icon('phone'); ?> +41 78 828 58 35</a>
            </div>
        </div>
    </div>
</section>
