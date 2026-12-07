<?php

global $CCpu, $defaultLinks;

// $$$$$ New home refresh header: reuses old header data/logo while rendering the new blue style.
// $$$$$ Dropdown labels/icons use the old header controls with the refreshed visual treatment.
$headerLinks = is_array($link ?? null) ? $link : $defaultLinks;
// $$$$$ REFRESH PRODUCTION HEADER LINKS START
// Refreshed preview links stay isolated; flagged production renders retain the
// CPU-generated URLs supplied by the normal request lifecycle.
$headerProductionMode = !empty($GLOBALS['grandlaneRefreshProductionMode']);
$headerBaseUrl = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/');
$headerLanguagePrefix = ($CCpu->lang ?? '') !== ($CCpu->mainLang ?? '') ? rawurlencode((string) $CCpu->lang) . '/' : '';
$headerBluePreviewUrl = static function ($productionUrl) use ($headerBaseUrl, $headerProductionMode): string {
    if ($headerProductionMode) {
        return (string) $productionUrl;
    }
    $path = (string) parse_url((string) $productionUrl, PHP_URL_PATH);
    $query = (string) parse_url((string) $productionUrl, PHP_URL_QUERY);
    return $path !== '' ? $headerBaseUrl . '/blue-theme-test.php/' . ltrim($path, '/') . ($query !== '' ? '?' . $query : '') : '#';
};
if (!$headerProductionMode) {
    $headerLinks['destinations'] = $headerBaseUrl . '/' . $headerLanguagePrefix . 'destinations-refresh-test/';
    foreach (['faq', 'contact'] as $headerPreviewKey) {
        $headerProductionUrl = $defaultLinks[$headerPreviewKey] ?? ($headerLinks[$headerPreviewKey] ?? '');
        if ($headerProductionUrl !== '' && strpos((string) $headerProductionUrl, '/blue-theme-test.php/') === false) {
            $headerLinks[$headerPreviewKey] = $headerBluePreviewUrl($headerProductionUrl);
        }
    }
}
// $$$$$ REFRESH PRODUCTION HEADER LINKS END
$homeUrl = $headerLinks['home'] ?? $defaultLinks['home'] ?? $GLOBALS['weburl'];
$fleetUrl = $headerLinks['ourfleet'] ?? $defaultLinks['ourfleet'] ?? '#fleet';
$faqUrl = $headerLinks['faq'] ?? $defaultLinks['faq'] ?? '#faq';
$destinationsUrl = $headerLinks['destinations'] ?? $defaultLinks['destinations'] ?? '#cities';
$signinUrl = $headerLinks['signin'] ?? $defaultLinks['signin'] ?? '#booking';
$myRideUrl = $headerLinks['myride'] ?? $defaultLinks['myride'] ?? $signinUrl;
$currencyLabel = $_SESSION['currency'] ?? '';
// $$$$$ The refresh test route is intentionally outside ws_cpu, so build equivalent
// language-prefixed links rather than asking get_list_lang_public() for a missing page ID.
$headerRequestPath = trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH), '/');
$headerRequestParts = $headerRequestPath === '' ? [] : explode('/', $headerRequestPath);
$headerRefreshRouteNames = ['home-figma-test', 'home-figma-test.php'];
$headerAirportRefreshRouteNames = ['airport-refresh-test', 'airport-refresh-test.php']; // $$$$$ Airport refresh test language links are generated like home refresh links.
$headerServiceRefreshRouteNames = ['services-refresh-test', 'services-refresh-test.php']; // $$$$$ Staged service detail pages use the same localized named-route language contract.
$headerDestinationsRefreshRouteNames = ['destinations-refresh-test', 'destinations-refresh-test.php']; // $$$$$ The staged destinations listing has localized named routes but no detail identifier.
$headerCitiesRefreshRouteNames = ['cities-refresh-test', 'cities-refresh-test.php']; // $$$$$ The staged city listing uses localized named routes without a detail identifier.
$headerCityRefreshRouteNames = ['city-refresh-test', 'city-refresh-test.php']; // $$$$$ Staged city details translate page-ID-23 slugs inside their isolated namespace.
$headerIntercityRefreshRouteNames = ['intercity-refresh-test', 'intercity-refresh-test.php']; // $$$$$ Staged intercity details translate page-ID-39 slugs inside their isolated namespace.
$headerImpressumRouteNames = ['impressum', 'impressum.php']; // $$$$$ Static Impressum page needs localized language links without a ws_cpu record.
$headerRefreshSeo = is_array($refreshSeo ?? null) ? $refreshSeo : []; // $$$$$ Refresh detail pages provide production alternates so translated slugs remain valid.
$isHeaderRefreshRoute = (count($headerRequestParts) === 1 && in_array($headerRequestParts[0], $headerRefreshRouteNames, true))
    || (count($headerRequestParts) === 2 && in_array($headerRequestParts[0], $CCpu->langkeys ?? [], true) && in_array($headerRequestParts[1], $headerRefreshRouteNames, true));
$isHeaderAirportRefreshRoute = (count($headerRequestParts) >= 1 && count($headerRequestParts) <= 2 && in_array($headerRequestParts[0], $headerAirportRefreshRouteNames, true))
    || (count($headerRequestParts) >= 2 && count($headerRequestParts) <= 3 && in_array($headerRequestParts[0], $CCpu->langkeys ?? [], true) && in_array($headerRequestParts[1], $headerAirportRefreshRouteNames, true));
$isHeaderServiceRefreshRoute = (count($headerRequestParts) >= 1 && count($headerRequestParts) <= 2 && in_array($headerRequestParts[0], $headerServiceRefreshRouteNames, true))
    || (count($headerRequestParts) >= 2 && count($headerRequestParts) <= 3 && in_array($headerRequestParts[0], $CCpu->langkeys ?? [], true) && in_array($headerRequestParts[1], $headerServiceRefreshRouteNames, true)); // $$$$$ Detect localized service staging routes without consulting ws_cpu for the test namespace.
$isHeaderDestinationsRefreshRoute = in_array($headerRequestParts[0] ?? '', $headerDestinationsRefreshRouteNames, true)
    || in_array($headerRequestParts[1] ?? '', $headerDestinationsRefreshRouteNames, true); // $$$$$ Keep malformed namespace 404s on the staged directory language-navigation contract.
$isHeaderCitiesRefreshRoute = in_array($headerRequestParts[0] ?? '', $headerCitiesRefreshRouteNames, true)
    || in_array($headerRequestParts[1] ?? '', $headerCitiesRefreshRouteNames, true); // $$$$$ Keep listing aliases and staged 404s on localized city-directory links.
$isHeaderCityRefreshRoute = in_array($headerRequestParts[0] ?? '', $headerCityRefreshRouteNames, true)
    || in_array($headerRequestParts[1] ?? '', $headerCityRefreshRouteNames, true); // $$$$$ Recognize valid and malformed staged city-detail namespace requests.
$isHeaderIntercityRefreshRoute = in_array($headerRequestParts[0] ?? '', $headerIntercityRefreshRouteNames, true)
    || in_array($headerRequestParts[1] ?? '', $headerIntercityRefreshRouteNames, true); // $$$$$ Recognize valid and malformed staged intercity-detail namespace requests.
$isHeaderImpressumRoute = in_array($headerRequestParts[0] ?? '', $headerImpressumRouteNames, true)
    || in_array($headerRequestParts[1] ?? '', $headerImpressumRouteNames, true); // $$$$$ Keep the static legal page inside the localized refresh namespace.

if ($isHeaderRefreshRoute || $isHeaderAirportRefreshRoute || $isHeaderServiceRefreshRoute || $isHeaderDestinationsRefreshRoute || $isHeaderCitiesRefreshRoute || $isHeaderCityRefreshRoute || $isHeaderIntercityRefreshRoute || $isHeaderImpressumRoute) { // $$$$$ Keep every isolated refresh group inside its own language-switcher namespace.
    $mobileAvailableLangs = ['lang' => []];
    $headerQuery = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?'.$_SERVER['QUERY_STRING'] : '';
    // $$$$$ Select a stable named namespace for listing and detail routes without inheriting a .php alias.
    $headerRouteName = 'home-figma-test';
    if ($isHeaderAirportRefreshRoute) { $headerRouteName = 'airport-refresh-test'; }
    if ($isHeaderServiceRefreshRoute) { $headerRouteName = 'services-refresh-test'; }
    if ($isHeaderDestinationsRefreshRoute) { $headerRouteName = 'destinations-refresh-test'; }
    if ($isHeaderCitiesRefreshRoute) { $headerRouteName = 'cities-refresh-test'; }
    if ($isHeaderCityRefreshRoute) { $headerRouteName = 'city-refresh-test'; }
	if ($isHeaderIntercityRefreshRoute) { $headerRouteName = 'intercity-refresh-test'; } // $$$$$ Normalize every intercity alias to the stable staged namespace.
	if ($isHeaderImpressumRoute) { $headerRouteName = 'impressum'; } // $$$$$ Keep the legal page's language switcher on the clean Impressum route.
    $headerRouteOffset = in_array($headerRequestParts[0] ?? '', $CCpu->langkeys ?? [], true) ? 1 : 0;
    $isHeaderDetailRefreshRoute = $isHeaderAirportRefreshRoute || $isHeaderServiceRefreshRoute || $isHeaderCityRefreshRoute || $isHeaderIntercityRefreshRoute; // $$$$$ Every staged detail group requires its translated production slug.
    if (($isHeaderCityRefreshRoute || $isHeaderIntercityRefreshRoute) && empty($headerRefreshSeo['alternates'])) {
        $headerRouteName = 'cities-refresh-test';
        $isHeaderDetailRefreshRoute = false; // $$$$$ City and intercity 404 language controls return to valid localized directories instead of repeating an invalid slug.
    }
    $headerRouteIdentifier = $isHeaderDetailRefreshRoute ? ($headerRequestParts[$headerRouteOffset + 1] ?? '') : '';
    foreach (($CCpu->langList ?? []) as $languageCode => $languageTitle) {
		$languageIdentifier = $headerRouteIdentifier;
		if ($isHeaderDetailRefreshRoute && !empty($headerRefreshSeo['alternates'][$languageCode])) {
			$alternatePath = (string) parse_url($headerRefreshSeo['alternates'][$languageCode], PHP_URL_PATH);
			$languageIdentifier = basename(trim($alternatePath, '/'));
		}
		if ($isHeaderDetailRefreshRoute && !empty($headerRefreshSeo['alternates']) && $languageIdentifier === $headerRouteIdentifier && empty($headerRefreshSeo['alternates'][$languageCode])) {
			continue; // $$$$$ Do not advertise a detail translation that has no production ws_cpu URL.
		}
        $languageSuffix = $languageIdentifier !== '' ? '/'.rawurlencode(rawurldecode($languageIdentifier)) : '';
        $languagePath = $languageCode === ($CCpu->mainLang ?? '')
            ? '/'.$headerRouteName.$languageSuffix
            : '/'.$languageCode.'/'.$headerRouteName.$languageSuffix;
        $mobileAvailableLangs['lang'][$languageCode] = [
            'title' => $languageTitle,
            'code' => $languageCode,
            'href' => $languagePath.'/'.ltrim($headerQuery, '/'), // $$$$$ Match the normalized trailing-slash contract for refresh routes.
            'cur_lang' => $languageCode === ($CCpu->lang ?? '') ? 1 : 0,
        ];
    }
} else {
    $mobileAvailableLangs = function_exists('get_list_lang_public') ? get_list_lang_public() : ['lang' => []];
}
$airportGroups = is_array($GLOBALS['refreshAirportGroups'] ?? null) ? $GLOBALS['refreshAirportGroups'] : []; // $$$$$ Controller-preloaded localized groups keep SQL and route construction out of the shared header.
$airportChunks = !empty($airportGroups) ? array_chunk($airportGroups, max(1, (int) ceil(count($airportGroups) / 5))) : [];
$refreshContent = is_array($refreshContent ?? null)
    ? $refreshContent
    : (is_array($homeContent ?? null) ? $homeContent : ['terms' => []]); // $$$$$ Page-neutral contract with backwards compatibility for existing refresh callers.
// $$$$$ Header refresh labels resolve from the same active-language content contract on every redesigned page.
$headerRefreshTerm = static function (string $key, string $fallback) use ($refreshContent): string {
    $value = $refreshContent['terms'][$key]['value'] ?? $fallback;
    return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
};
// $$$$$ Existing header dictionary codes remain authoritative so labels follow the same admin language terms as the legacy header.
$legacyHeaderTerm = static function (string $code, string $fallback): string {
    $value = $GLOBALS['ar_define_langterms'][$code] ?? $fallback;
    return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
};
$headerRefreshIcon = static function (string $name): string {
    // $$$$$ Header can now be reused by home and airport refresh pages without depending on a home-only helper.
    if (function_exists('grandlane_home_test_icon')) {
        return grandlane_home_test_icon($name);
    }
    if (function_exists('grandlane_refresh_icon')) {
        return grandlane_refresh_icon($name);
    }
    return '<span class="gl-icon" aria-hidden="true">&#8226;</span>';
};
?>

<!-- $$$$$ Coupon bar carried over from old header offer data for the refreshed header. -->
<div class="gl-offer-bar">
    <div class="gl-offer-bar__inner">
        <?= htmlspecialchars($GLOBALS['ar_define_langterms']['MSG_ALL_OFFERCODE'] ?? 'Get 5% OFF On First Ride | Use Code:', ENT_QUOTES, 'UTF-8'); ?>
        <strong>GRANDLANE</strong>
    </div>
</div>

<header class="gl-header gl-header--new">
    <a class="gl-header-new__logo" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8'); ?>" aria-label="Grandlane Transfer home">
        <img src="<?= $GLOBALS['weburl']; ?>images/glt_logo-black.png" width="226" height="58" loading="eager" alt="Grandlane Transfer Switzerland Logo Black">
    </a>

    <button class="gl-menu-toggle" type="button" aria-expanded="false" aria-controls="grandlane-nav"><?= $headerRefreshTerm('header_menu', 'Menu'); ?></button><!-- $$$$$ Localized without changing the hamburger control contract. -->

    <nav class="gl-nav gl-nav--new" id="grandlane-nav" aria-label="Primary navigation">
        <div class="gl-nav__item gl-nav__item--dropdown dropdown">
            <a href="javascript:void(0)" class="gl-nav__link gl-nav__link--dropdown dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><?= $legacyHeaderTerm('MSG_ALL_GTSCU92', 'Destinations'); ?><span class="gl-caret" aria-hidden="true"></span></a>
            <div class="gl-dropdown gl-dropdown--mega dropdown-menu">
                <?php foreach ($airportChunks as $airportChunk): ?>
                    <div class="gl-dropdown__column">
                        <?php foreach ($airportChunk as $airportGroup): ?>
                            <?php if (!empty($airportGroup['name'])): ?>
                                <span class="gl-dropdown__heading"><?= htmlspecialchars((string) $airportGroup['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php endif; ?>
                            <?php foreach (($airportGroup['airports'] ?? []) as $airport): // $$$$$ Render only controller-validated named airport staging links. ?>
                                <a class="gl-dropdown__link dropdown-item" href="<?= htmlspecialchars((string) ($airport['url'] ?? '#'), ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars((string) ($airport['title'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></a>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- <a href="#services" class="gl-nav__link">Services</a> -->
        <a href="<?= htmlspecialchars($fleetUrl, ENT_QUOTES, 'UTF-8'); ?>" class="gl-nav__link"><?= $legacyHeaderTerm('MSG_ALL_GTSCU94', 'Fleet'); ?></a>
        <?php /* <a href="<?= htmlspecialchars($destinationsUrl, ENT_QUOTES, 'UTF-8'); ?>" class="gl-nav__link">Destinations</a> */ ?> 
        <?php /* <a href="#business" class="gl-nav__link">Business</a> */ ?> 
        <a href="<?= htmlspecialchars($faqUrl, ENT_QUOTES, 'UTF-8'); ?>" class="gl-nav__link"><?= $legacyHeaderTerm('MSG_ALL_GTSCU95', 'FAQ'); ?></a>
        <a href="<?= htmlspecialchars($headerLinks['contact'] ?? '#contact-details', ENT_QUOTES, 'UTF-8'); ?>" class="gl-nav__link"><?= $headerRefreshTerm('header_contact', 'Contact'); ?></a><!-- $$$$$ Reapply the translated Contact label. -->
        <?php /* $$$$$ Mobile hamburger actions mirror the desktop header actions without removing the desktop block. */ ?>
        <div class="gl-mobile-menu-actions">
            <?php /* $$$$$ Functional mobile currency dropdown uses the same changeCurrency handler and data as desktop. */ ?>
            <div class="gl-header-new__selector gl-mobile-menu-selector dropdown">
                <a href="javascript:void(0)" class="gl-header-new__selector-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="gl-header-new__symbol" aria-hidden="true">$</span><?= htmlspecialchars($currencyLabel, ENT_QUOTES, 'UTF-8'); ?><span class="gl-caret" aria-hidden="true"></span></a>
                <div class="gl-dropdown dropdown-menu">
                    <?php foreach (($GLOBALS['currency'] ?? []) as $currencyKey => $currencyName): ?>
                        <a onclick="changeCurrency('<?= htmlspecialchars((string) $currencyKey, ENT_QUOTES, 'UTF-8'); ?>')" class="gl-dropdown__link dropdown-item" href="javascript:void(0)"><?= htmlspecialchars((string) $currencyName, ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php /* $$$$$ Functional mobile language dropdown uses the same generated language URLs as desktop. */ ?>
            <div class="gl-header-new__selector gl-mobile-menu-selector dropdown">
                <a href="javascript:void(0)" class="gl-header-new__selector-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="gl-header-new__symbol gl-header-new__symbol--language" aria-hidden="true">A</span><?= htmlspecialchars($CCpu->lang ?? '', ENT_QUOTES, 'UTF-8'); ?><span class="gl-caret" aria-hidden="true"></span></a>
                <div class="gl-dropdown dropdown-menu">
                    <?php foreach (($mobileAvailableLangs['lang'] ?? []) as $langCode => $langData): ?>
                        <?php if (($langData['cur_lang'] ?? 0) == 1) { continue; } ?>
                        <a class="gl-dropdown__link dropdown-item" href="<?= htmlspecialchars($langData['href'] ?? 'javascript:void(0)', ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars((string) $langCode, ENT_QUOTES, 'UTF-8'); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="tel:+41788285835" class="gl-phone"><?= $headerRefreshIcon('phone'); ?> +41 78 828 58 35</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a class="gl-button gl-button--small" href="<?= htmlspecialchars($myRideUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= $headerRefreshTerm('header_my_ride', 'My Ride'); ?></a>
            <?php else: ?>
                <a class="gl-button gl-button--small" href="<?= htmlspecialchars($signinUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= $legacyHeaderTerm('MSG_ALL_GTSCU97', 'Sign in'); ?></a>
            <?php endif; ?>
        </div>
    </nav>

    <div class="gl-header__actions gl-header-new__actions">
        <div class="gl-nav__item gl-nav__item--dropdown gl-header-new__selector dropdown">
            <a href="javascript:void(0)" class="gl-header-new__selector-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="gl-header-new__symbol" aria-hidden="true">$</span><?= htmlspecialchars($currencyLabel, ENT_QUOTES, 'UTF-8'); ?><span class="gl-caret" aria-hidden="true"></span></a>
            <div class="gl-dropdown dropdown-menu">
                <?php foreach (($GLOBALS['currency'] ?? []) as $currencyKey => $currencyName): ?>
                    <a onclick="changeCurrency('<?= htmlspecialchars((string) $currencyKey, ENT_QUOTES, 'UTF-8'); ?>')" class="gl-dropdown__link dropdown-item" href="javascript:void(0)"><?= htmlspecialchars((string) $currencyName, ENT_QUOTES, 'UTF-8'); ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="gl-nav__item gl-nav__item--dropdown gl-header-new__selector dropdown">
            <a href="javascript:void(0)" class="gl-header-new__selector-link dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="gl-header-new__symbol gl-header-new__symbol--language" aria-hidden="true">A</span><?= htmlspecialchars($CCpu->lang ?? '', ENT_QUOTES, 'UTF-8'); ?><span class="gl-caret" aria-hidden="true"></span></a>
            <div class="gl-dropdown dropdown-menu">
                <?php
                $availableLangs = $mobileAvailableLangs; // $$$$$ Desktop and mobile use the same route-aware language URLs.
                foreach (($availableLangs['lang'] ?? []) as $langCode => $langData):
                    if (($langData['cur_lang'] ?? 0) == 1) {
                        continue;
                    }
                ?>
                    <a class="gl-dropdown__link dropdown-item" href="<?= htmlspecialchars($langData['href'] ?? 'javascript:void(0)', ENT_QUOTES, 'UTF-8'); ?>">
                        <?= htmlspecialchars((string) $langCode, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <a href="tel:+41788285835" class="gl-phone"><?= $headerRefreshIcon('phone'); ?> +41 78 828 58 35</a>

        <?php if (isset($_SESSION['user'])): ?>
            <a class="gl-button gl-button--small" href="<?= htmlspecialchars($myRideUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= $headerRefreshTerm('header_my_ride', 'My Ride'); ?></a>
        <?php else: ?>
            <a class="gl-button gl-button--small" href="<?= htmlspecialchars($signinUrl, ENT_QUOTES, 'UTF-8'); ?>"><?= $legacyHeaderTerm('MSG_ALL_GTSCU97', 'Sign in'); ?></a>
        <?php endif; ?>
    </div>
</header>
