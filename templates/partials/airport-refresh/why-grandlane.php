<?php
$content = is_array($content ?? null) ? $content : ['terms' => []];
// $$$$$ Preserve the original airport section's active-language heading and three translated benefits.
$legacyWhyTitle = trim(grandlane_refresh_plain_text(
    ($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF9'] ?? '') . ' ' .
    ($GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF8'] ?? '')
));
$whyItems = [
    [
        'title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF4'] ?? 'Safe and convenient travel',
        'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF10'] ?? 'Trusted chauffeurs provide safe and comfortable door-to-door travel.',
    ],
    [
        'title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF2'] ?? 'No hidden charges',
        'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF11'] ?? 'Secure online payment and clear, all-inclusive pricing.',
    ],
    [
        'title' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF3'] ?? 'Reach on time',
        'body' => $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF12'] ?? 'Punctual chauffeurs keep every journey running to schedule.',
    ],
];
?>
<?php // $$$$$ The refreshed markup below changes presentation only; all visible copy mirrors the live translated component. ?>
<section class="gl-section gl-airport-why">
    <div class="gl-container">
        <div class="gl-section__intro">
            <h2><?= htmlspecialchars($legacyWhyTitle !== '' ? $legacyWhyTitle : 'A safe and convenient way of travelling.', ENT_QUOTES, 'UTF-8'); ?></h2>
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
