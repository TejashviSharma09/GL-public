<?php

global $CCpu, $defaultLinks;

// $$$$$ Refreshed footer presentation backed by the same services, routes, legal pages, and social profiles as the legacy footer.
$footerContent = is_array($homeContent ?? null) ? $homeContent : ['terms' => []];
$footerFallbackServices = is_array($services ?? null) ? $services : [];
$footerLinks = is_array($link ?? null) ? $link : (is_array($defaultLinks ?? null) ? $defaultLinks : []); // $$$$$ Accept page-supplied staged links while retaining backwards compatibility for every refresh caller.

// $$$$$ REFRESH PRODUCTION FOOTER LINKS START
// Keep preview navigation isolated while flagged production renders retain the
// localized URLs supplied by the CPU router.
$footerProductionMode = !empty($GLOBALS['grandlaneRefreshProductionMode']);
$footerBaseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
$footerLanguagePrefix = ($CCpu->lang ?? '') !== ($CCpu->mainLang ?? '') ? rawurlencode((string) $CCpu->lang) . '/' : '';
$footerImpressumUrl = $footerLinks['impressum'] ?? ($footerBaseUrl . '/' . $footerLanguagePrefix . 'impressum/'); // $$$$$ Static legal page served outside ws_cpu.
$footerBluePreviewUrl = static function ($productionUrl) use ($footerBaseUrl, $footerProductionMode): string {
    if ($footerProductionMode) {
        return (string) $productionUrl;
    }
    $path = (string) parse_url((string) $productionUrl, PHP_URL_PATH);
    $query = (string) parse_url((string) $productionUrl, PHP_URL_QUERY);
    return $path !== '' ? $footerBaseUrl . '/blue-theme-test.php/' . ltrim($path, '/') . ($query !== '' ? '?' . $query : '') : '#';
};
if (!$footerProductionMode) {
    $footerLinks['destinations'] = $footerBaseUrl . '/' . $footerLanguagePrefix . 'destinations-refresh-test/';
    $footerLinks['morecity'] = $footerBaseUrl . '/' . $footerLanguagePrefix . 'cities-refresh-test/';
    foreach (['faq', 'booknow', 'contact', 'blog'] as $footerPreviewKey) {
        $footerProductionUrl = $defaultLinks[$footerPreviewKey] ?? ($footerLinks[$footerPreviewKey] ?? '');
        if ($footerProductionUrl !== '' && strpos((string) $footerProductionUrl, '/blue-theme-test.php/') === false) {
            $footerLinks[$footerPreviewKey] = $footerBluePreviewUrl($footerProductionUrl);
        }
    }
}
// $$$$$ REFRESH PRODUCTION FOOTER LINKS END

$footerTerm = static function (string $code, string $fallback): string {
    $value = $GLOBALS['ar_define_langterms'][$code] ?? $fallback;
    return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
};
$footerRefreshTerm = static function (string $key, string $fallback) use ($footerContent): string {
    $value = $footerContent['terms'][$key]['value'] ?? $fallback;
    return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
};
$footerUrl = static function ($url, string $fallback = '#'): string {
    return htmlspecialchars((string) ($url ?: $fallback), ENT_QUOTES, 'UTF-8');
};

$footerServices = is_array($GLOBALS['refreshFooterServices'] ?? null) ? $GLOBALS['refreshFooterServices'] : []; // $$$$$ Controller-preloaded localized production service links keep SQL out of the footer.
if (!$footerServices) {
    $footerServices = array_slice($footerFallbackServices, 0, 6);
}

$socialLinks = [
    ['Facebook', 'https://www.facebook.com/GrandLane-Transfer-101879605700872', 'f-icon.png'],
    ['Instagram', 'https://www.instagram.com/grandlanetransfers/', 'instagram.png'],
    ['X', 'https://x.com/SwissGrandlane', 't-icon.png'],
    ['LinkedIn', 'https://www.linkedin.com/company/grandlanetransfer/', 'ln-icon.png'],
    ['VK', 'https://vk.com/grandlanetransfer', 'vk-ic.png'],
];
?>

<footer class="gl-footer">
    <div class="gl-container gl-footer__grid">
        <div class="gl-footer__brand">
            <a class="gl-footer__logo" href="<?= $footerUrl($footerLinks['home'] ?? $GLOBALS['weburl']); ?>">
                <img src="<?= $footerUrl(($GLOBALS['weburl'] ?? '/').'images/glt_logo-black.png'); ?>" width="196" height="50" loading="lazy" alt="Grandlane Transfer Switzerland">
            </a>
            <p><?= $footerRefreshTerm('footer_tagline', 'Swiss chauffeur service for airport transfers, hourly hire and intercity travel.'); ?></p>
            <a class="gl-footer__address" href="https://share.google/XRmqJgLOc4ZweDG5e" target="_blank" rel="noopener">Ackerstrasse 23, Kloten, Switzerland 8302</a>
            <div class="gl-footer__social" aria-label="<?= $footerTerm('MSG_ALL_SOCIAL', 'Social'); ?>">
                <?php foreach ($socialLinks as $socialLink): ?>
                    <a href="<?= $footerUrl($socialLink[1]); ?>" target="_blank" rel="noopener" aria-label="<?= htmlspecialchars($socialLink[0], ENT_QUOTES, 'UTF-8'); ?>">
                        <img src="<?= $footerUrl(($GLOBALS['weburl'] ?? '/').'images/'.$socialLink[2]); ?>" width="28" height="28" loading="lazy" alt="">
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <h3><?= $footerTerm('MSG_ALL_GTSCU40', 'Company'); ?></h3>
            <a href="<?= $footerUrl($footerLinks['about'] ?? null); ?>"><?= $footerTerm('MSG_ALL_GTSCU98', 'About'); ?></a>
            <a href="<?= $footerUrl($footerLinks['blog'] ?? null); ?>"><?= $footerTerm('MSG_ALL_BLOG', 'Blog'); ?></a>
            <a href="<?= $footerUrl($footerLinks['booknow'] ?? null); ?>"><?= $footerTerm('MSG_ALL_BOOK-NOW', 'Book now'); ?></a>
            <a href="<?= $footerUrl($footerLinks['morecity'] ?? null); ?>"><?= $footerTerm('MSG_ALL_OUR_TOP_CITIES', 'Cities'); ?></a>
            <a href="<?= $footerUrl($footerLinks['destinations'] ?? null); ?>"><?= $footerTerm('MSG_ALL_GTSCU92', 'Destinations'); ?></a>
        </div>

        <div>
            <h3><?= $footerTerm('MSG_ALL_GTSCU41', 'Services'); ?></h3>
            <?php foreach ($footerServices as $footerService): ?>
                <a href="<?= $footerUrl($footerService['url'] ?? null); ?>"><?= htmlspecialchars(html_entity_decode((string) ($footerService['title'] ?? ''), ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8'); ?></a>
            <?php endforeach; ?>
        </div>

        <div>
            <h3><?= $footerRefreshTerm('footer_support', 'Support'); ?></h3>
            <a href="<?= $footerUrl($footerLinks['faq'] ?? null); ?>"><?= $footerTerm('MSG_ALL_GTSCU95', 'FAQ'); ?></a>
            <a href="<?= $footerUrl($footerLinks['contact'] ?? null); ?>"><?= $footerTerm('MSG_ALL_GTSCU116', 'Contact'); ?></a>
            <a href="<?= $footerUrl($footerLinks['cookie'] ?? null); ?>"><?= $footerTerm('MSG_ALL_COOKIE-POLICY', 'Cookie policy'); ?></a>
            <a href="<?= $footerUrl($footerLinks['privacypolicy'] ?? null); ?>"><?= $footerTerm('MSG_ALL_PRIVACY-POLICY', 'Privacy policy'); ?></a>
            <a href="<?= $footerUrl($footerLinks['terms'] ?? null); ?>"><?= $footerTerm('MSG_ALL_TERMS', 'Terms'); ?></a>
            <?php /*
            <a href="<?= $footerUrl($footerImpressumUrl); ?>"><?= $footerTerm('MSG_ALL_IMPRESSUM', 'Impressum'); ?></a>
            */  ?>
        </div>
    </div>

    <?php if (false): // $$$$$ Preserve the earlier refreshed copyright row for reference while restoring the legacy structure below. ?>
        <div class="gl-container gl-footer__bottom">
            <p>&copy; <?= htmlspecialchars(gmdate('Y'), ENT_QUOTES, 'UTF-8'); ?> <?= htmlspecialchars((string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'), ENT_QUOTES, 'UTF-8'); ?>. <?= $footerRefreshTerm('footer_rights', 'All rights reserved.'); ?></p>
            <p><?= $footerRefreshTerm('footer_made', 'Made in Switzerland'); ?></p>
        </div>
    <?php endif; ?>

    <?php /* $$$$$ Restore the legacy copyright clearfix, payment badge, address, and admin-managed legal links. */ ?>
    <div class="copyright clearfix">
        <div class="gl-container">
            <div class="row">
                <div class="col-lg-12 col-md-12 text-center col-12 copy-txt">
                    <img src="<?= $footerUrl(($GLOBALS['weburl'] ?? '/').'images/stripe-online-badge-transparent.webp'); ?>" width="399" height="130" loading="lazy" alt="Grandlane - Stripe Payments" class="img-fluid mx-auto"><!-- $$$$$ Render the single payment/security badge centrally in the lower footer instead of beneath Support. -->
                    <p class="gl-footer__copyright-address">
                        <a href="https://share.google/XRmqJgLOc4ZweDG5e" target="_blank" rel="noopener">Ackerstrasse 23, Kloten, Switzerland 8302</a>
                    </p>
                </div>
                <div class="col-lg-12 col-md-12 text-center col-12 copy-txt">
                    &copy; <?= htmlspecialchars(gmdate('Y'), ENT_QUOTES, 'UTF-8'); ?> <?= htmlspecialchars((string) ($GLOBALS['ar_define_settings']['SITE_NAME_1'] ?? 'Grandlane Transfer'), ENT_QUOTES, 'UTF-8'); ?> |
                    <a href="<?= $footerUrl($footerLinks['cookie'] ?? null); ?>"><?= $footerTerm('MSG_ALL_COOKIE-POLICY', 'Cookie policy'); ?></a>
                    <a href="<?= $footerUrl($footerLinks['privacypolicy'] ?? null); ?>"><?= $footerTerm('MSG_ALL_PRIVACY-POLICY', 'Privacy policy'); ?></a>
                    <a href="<?= $footerUrl($footerLinks['terms'] ?? null); ?>"><?= $footerTerm('MSG_ALL_TERMS', 'Terms'); ?></a>
                    <a href="<?= $footerUrl($footerImpressumUrl); ?>"><?= $footerTerm('MSG_ALL_IMPRESSUM', 'Impressum'); ?></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php /* $$$$$ Restore the legacy standalone WhatsApp shortcut after the refreshed footer. */ ?>
<div class="whatsappdesk">
    <a href="https://wa.me/41788285835" target="_blank" rel="noopener" class="whatsapp-color" aria-label="WhatsApp Grandlane Transfer">
        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="#fff" aria-hidden="true">
            <path d="M256.064,0h-.128C114.784,0,0,114.816,0,256c0,56,18.048,107.904,48.736,150.048l-31.904,95.104,98.4-31.456C155.712,496.512,204,512,256.064,512,397.216,512,512,397.152,512,256S397.216,0,256.064,0ZM405.024,361.504c-6.176,17.44-30.688,31.904-50.24,36.128-13.376,2.848-30.848,5.12-89.664-19.264C189.888,347.2,141.44,270.752,137.664,265.792c-3.616-4.96-30.4-40.48-30.4-77.216s18.656-54.624,26.176-62.304c6.176-6.304,16.384-9.184,26.176-9.184,3.168,0,6.016.16,8.576.288,7.52.32,11.296.768,16.256,12.64,6.176,14.88,21.216,51.616,23.008,55.392,1.824,3.776,3.648,8.896,1.088,13.856-2.4,5.12-4.512,7.392-8.288,11.744-3.776,4.352-7.36,7.68-11.136,12.352-3.456,4.064-7.36,8.416-3.008,15.936,4.352,7.36,19.392,31.904,41.536,51.616,28.576,25.44,51.744,33.568,60.032,37.024,6.176,2.56,13.536,1.952,18.048-2.848,5.728-6.176,12.8-16.416,20-26.496,5.12-7.232,11.584-8.128,18.368-5.568,6.912,2.4,43.488,20.48,51.008,24.224,7.52,3.776,12.48,5.568,14.304,8.736C411.2,329.152,411.2,344.032,405.024,361.504Z"></path>
        </svg>
    </a>
</div>

<?php /* $$$$$ Restore the legacy expandable phone and email contact control. */ ?>
<div id="main-div">
    <button id="main-button" class="wave" type="button" aria-label="Open contact shortcuts" aria-expanded="false">
        <svg enable-background="new 0 0 512.012 512.012" width="20" height="20" viewBox="0 0 512.012 512.012" xmlns="http://www.w3.org/2000/svg" fill="#fff" aria-hidden="true"><path d="M333.201,115.038C304.296,56.017,243.831,16.996,176.008,16.996c-97.047,0-176,78.505-176,175,0,26.224,5.63,51.359,16.742,74.794L.299,349.055c-2.094,10.472,7.144,19.728,17.618,17.656l83.279-16.465c11.213,5.319,22.813,9.364,34.732,12.151-26.717-126.541,69.199-245.321,197.273-247.359Z"></path><path d="M495.266,394.79c2.874-6.061,5.373-12.237,7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148,75.486-183.148,174.804,0,96.414,78.361,174.857,174.743,174.997,26.143-.035,51.201-5.663,74.568-16.747,91.207,18.032,84.094,16.75,86.189,16.75,9.479,0,16.56-8.686,14.709-17.941Z"></path></svg>
    </button>
    <a href="tel:+41788285835" class="telegram-color" aria-label="Call Grandlane Transfer">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 384" width="16" height="20" fill="#fff" aria-hidden="true"><path d="M353.188,252.052c-23.51,0-46.594-3.677-68.469-10.906-10.719-3.656-23.896-.302-30.438,6.417l-43.177,32.594c-50.073-26.729-80.917-57.563-107.281-107.26l31.635-42.052c8.219-8.208,11.167-20.198,7.635-31.448-7.26-21.99-10.948-45.063-10.948-68.583C132.146,13.823,118.323,0,101.333,0H30.813C13.823,0,0,13.823,0,30.813,0,225.563,158.438,384,353.188,384c16.99,0,30.813-13.823,30.813-30.813v-70.323C384,265.875,370.177,252.052,353.188,252.052Z"></path></svg>
    </a>
    <a href="mailto:info@grandlanetransfer.com" class="messenger-color" aria-label="Email Grandlane Transfer">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20" fill="#fff" aria-hidden="true"><path d="M62.843,98.364l138.32,138.38c30.168,30.11,79.482,30.136,109.675,0l138.32-138.38c1.393-1.393,1.19-3.687-.426-4.814-14.108-9.839-31.273-15.672-49.763-15.672H113.033c-18.491,0-35.656,5.834-49.764,15.672-1.616,1.127-1.819,3.421-.426,4.814ZM25.879,165.031c0-14.54,3.605-28.278,9.955-40.353.993-1.889,3.51-2.271,5.019-.762l136.569,136.569c43.247,43.31,113.885,43.335,157.158,0l136.569-136.569c1.509-1.509,4.026-1.127,5.019.762,6.349,12.075,9.955,25.814,9.955,40.353v181.937c0,48.093-39.121,87.154-87.154,87.154H113.033c-48.032,0-87.154-39.061-87.154-87.154Z"></path></svg>
    </a>
</div>
