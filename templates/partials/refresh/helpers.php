<?php
// $$$$$ Shared refresh helpers for home/airport test templates.
if (!function_exists('grandlane_refresh_icon')) {
    function grandlane_refresh_icon(string $name): string
    {
        $svgPaths = [
            'badge-check' => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
            'radar' => '<path d="M19.07 4.93A10 10 0 0 0 6.99 3.34"/><path d="M4 6h.01"/><path d="M2.29 9.62A10 10 0 1 0 21.31 8.35"/><path d="M16.24 7.76A6 6 0 1 0 8.23 16.67"/><path d="M12 18h.01"/><path d="M17.99 11.66A6 6 0 0 1 15.77 16.67"/><circle cx="12" cy="12" r="2"/><path d="m13.41 10.59 5.66-5.66"/>',
            'clock-outline' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
            'star-outline' => '<path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z"/>',
            'users' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><path d="M16 3.128a4 4 0 0 1 0 7.744"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><circle cx="9" cy="7" r="4"/>',
            'languages' => '<path d="m5 8 6 6"/><path d="m4 14 6-6 2-3"/><path d="M2 5h12"/><path d="M7 2h1"/><path d="m22 22-5-10-5 10"/><path d="M14 18h6"/>',
            'wifi' => '<path d="M12 20h.01"/><path d="M2 8.82a15 15 0 0 1 20 0"/><path d="M5 12.859a10 10 0 0 1 14 0"/><path d="M8.5 16.429a5 5 0 0 1 7 0"/>',
            'baby' => '<path d="M10 16c.5.3 1.2.5 2 .5s1.5-.2 2-.5"/><path d="M15 12h.01"/><path d="M19.38 6.813A9 9 0 0 1 20.8 10.2a2 2 0 0 1 0 3.6 9 9 0 0 1-17.6 0 2 2 0 0 1 0-3.6A9 9 0 0 1 12 3c2 0 3.5 1.1 3.5 2.5s-.9 2.5-2 2.5c-.8 0-1.5-.4-1.5-1"/><path d="M9 12h.01"/>',
            'credit-card' => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
            'mail-check' => '<path d="M22 13V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h8"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/><path d="m16 19 2 2 4-4"/>',
            'shield-check' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        ];
        if (isset($svgPaths[$name])) {
            return '<span class="gl-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" focusable="false">' . $svgPaths[$name] . '</svg></span>';
        }

        $icons = [
            'plane' => '&#9992;',
            'clock' => '&#9687;',
            'globe' => '&#9678;',
            'shield' => '&#10003;',
            'check' => '&#10003;',
            'star' => '&#9733;',
            'arrow' => '&rarr;',
            'instagram' => '&#9676;',
            'phone' => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone h-4 w-4" aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>',
        ];

        $icon = (string) ($icons[$name] ?? '&#8226;');
        return '<span class="gl-icon" aria-hidden="true">' . $icon . '</span>';
    }
}

if (!function_exists('grandlane_refresh_term')) {
    function grandlane_refresh_term(array $content, string $key, string $fallback = ''): string
    {
        $value = $content['terms'][$key]['value'] ?? $fallback;
        return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('grandlane_refresh_langterm')) {
    function grandlane_refresh_langterm(string $key, string $fallback): string
    {
        return htmlspecialchars(html_entity_decode((string) ($GLOBALS['ar_define_langterms'][$key] ?? $fallback), ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('grandlane_refresh_excerpt')) {
    function grandlane_refresh_excerpt(string $value, int $limit = 180): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($value), ENT_QUOTES, 'UTF-8')));
        if (function_exists('mb_strlen') && mb_strlen($text, 'UTF-8') > $limit) {
            return rtrim(mb_substr($text, 0, $limit - 3, 'UTF-8')) . '...';
        }
        return strlen($text) > $limit ? rtrim(substr($text, 0, $limit - 3)) . '...' : $text;
    }
}

if (!function_exists('grandlane_refresh_plain_text')) {
    function grandlane_refresh_plain_text($value): string
    {
        $text = (string) $value;
        for ($pass = 0; $pass < 3; $pass++) {
            $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decoded === $text) {
                break;
            }
            $text = $decoded;
        }

        return trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
    }
}

// $$$$$ Every refreshed inner page shares the approved 1455x650 chauffeur banner; the homepage keeps its independent video hero.
if (!function_exists('grandlane_refresh_inner_banner_url')) {
    function grandlane_refresh_inner_banner_url(): string
    {
        return rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/') . '/images/grandlane-transfer-chauffeur-service-common-banner.png'; // $$$$$ Use the finalized common-banner asset name.
    }
}

// $$$$$ Convert a localized production page URL into its isolated blue-theme preview URL without double-wrapping an existing preview link.
if (!function_exists('grandlane_refresh_blue_preview_url')) {
    function grandlane_refresh_blue_preview_url($productionUrl, string $fallback = '#'): string
    {
        $productionUrl = trim((string) $productionUrl);
        if ($productionUrl === '') {
            return $fallback;
        }
        // $$$$$ REFRESH PRODUCTION SHARED URL START
        if (!empty($GLOBALS['grandlaneRefreshProductionMode'])) {
            return $productionUrl;
        }
        // $$$$$ REFRESH PRODUCTION SHARED URL END
        if (strpos($productionUrl, '/blue-theme-test.php/') !== false) {
            return $productionUrl;
        }
        $path = (string) parse_url($productionUrl, PHP_URL_PATH);
        $query = (string) parse_url($productionUrl, PHP_URL_QUERY);
        if ($path === '') {
            return $fallback;
        }

        return rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . '/blue-theme-test.php/' . ltrim($path, '/') . ($query !== '' ? '?' . $query : '');
    }
}
