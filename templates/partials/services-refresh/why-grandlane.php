<?php
// $$$$$ Service benefits reuse legacy translated trust copy inside the refresh blue-card treatment.
$content = is_array($content ?? null) ? $content : ['terms' => []];
$serviceName = grandlane_refresh_plain_text($service['title'] ?? '');
$whyTitle = str_replace('{service}', $serviceName, html_entity_decode((string) ($content['terms']['why_title']['value'] ?? 'Why choose Grandlane for {service}?'), ENT_QUOTES, 'UTF-8'));
$whyItems = [
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF4'] ?? 'Professional service', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF10'] ?? 'Experienced chauffeurs and attentive support for every journey.'],
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF2'] ?? 'Secure payments', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF11'] ?? 'Secure online payment and clear, all-inclusive pricing.'],
    ['title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF3'] ?? 'Premium vehicles', 'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF12'] ?? 'A carefully maintained fleet selected around your needs.'],
];
?>
<section class="gl-section gl-airport-why gl-service-why">
    <div class="gl-container">
        <div class="gl-section__intro">
            <p class="gl-eyebrow gl-eyebrow--light"><?= grandlane_refresh_term($content, 'why_eyebrow', 'Why Grandlane'); ?></p>
            <h2><?= htmlspecialchars($whyTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
            <p><?= grandlane_refresh_term($content, 'why_description', 'Professional chauffeurs, premium vehicles and personal support from booking to arrival.'); ?></p>
        </div>
        <div class="gl-airport-why__grid">
            <?php foreach ($whyItems as $item): ?>
                <article>
                    <span class="gl-airport-why__check"><?= grandlane_refresh_icon('check'); ?></span>
                    <h3><?= htmlspecialchars(grandlane_refresh_plain_text($item['title']), ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><?= htmlspecialchars(grandlane_refresh_plain_text($item['body']), ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
