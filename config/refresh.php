<?php

// $$$$$ REFRESH PRODUCTION CUTOVER FLAG START
// The refreshed production renderers are opt-in. Production may define the
// constant in protected server configuration before this file is loaded, or
// set GRANDLANE_REFRESH_ENABLED in the process environment.
if (!defined('GRANDLANE_REFRESH_ENABLED')) {
	$refreshEnabled = filter_var(
		getenv('GRANDLANE_REFRESH_ENABLED') ?: 'false',
		FILTER_VALIDATE_BOOLEAN
	);
	define('GRANDLANE_REFRESH_ENABLED', $refreshEnabled);
}
// $$$$$ REFRESH PRODUCTION CUTOVER FLAG END

// $$$$$ REFRESH PRODUCTION LEGACY BLUE SHELL START
if (!function_exists('grandlane_refresh_legacy_blue_templates')) {
	function grandlane_refresh_legacy_blue_templates(): array
	{
		return [
			'about', 'contact', 'ourfleet', 'faq', 'blog', 'blogdetail',
			'booknow', 'carselect', 'additionalbookingdetail', 'payment', 'thankyou',
			'signin', 'signup', 'forget', 'dsignin', 'driverregister',
			'myride', 'ridedetail', 'privacypolicy', 'terms', 'cookie', 'page404', '404',
		];
	}
}

if (!function_exists('grandlane_refresh_shell_asset_urls')) {
	// $$$$$ Single source of truth for the shared refresh shell assets so routed pages and isolated previews stay cache-aligned.
	function grandlane_refresh_shell_asset_urls(): array
	{
		$assetBaseUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/');

		return [
			'stylesheet' => $assetBaseUrl . '/css/grandlane-refresh-core.css?v=20261121-mobile-nav-1', // $$$$$ Ship the aligned mobile-nav breakpoints to cached browsers.
			// 'script' => $assetBaseUrl . '/js/grandlane-refresh-shell.js?v=20261121-mobile-nav-1', // $$$$$ Bust caches so the reshaped mobile-nav behaviour is always the one running.
			'script' => $assetBaseUrl . '/js/home-figma-test.js?v=20261121-mobile-nav-1', // $$$$$ Bust caches so the reshaped mobile-nav behaviour is always the one running.
		];
	}
}

if (!function_exists('grandlane_refresh_apply_legacy_blue_shell')) {
	function grandlane_refresh_apply_legacy_blue_shell(string $html): string
	{
		if (!GRANDLANE_REFRESH_ENABLED || $html === '') {
			return $html;
		}

		$assetBaseUrl = rtrim((string) ($GLOBALS['weburl'] ?? '/'), '/');
		$stylesheetUrl = $assetBaseUrl
				. '/css/blue-theme-test.css?v=20260906-refresh-production-5'; // $$$$$ Bust caches for readable payment journey addresses plus refreshed legacy-banner parity.
		// $$$$$ REFRESH LEGACY SHARED SHELL ASSETS START
		// Load refresh components after legacy styles, but scope their page-level
		// rules to the header/footer wrappers rendered by the shared partials.
		$shellAssets = grandlane_refresh_shell_asset_urls();
		$shellStylesheetUrl = $shellAssets['stylesheet'];
		$shellScriptUrl = $shellAssets['script'];

        /*
		$themeAssets = '<link rel="preconnect" href="https://fonts.googleapis.com">'
			. '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
			. '<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet">' // $$$$$ Load the same typography contract used by refreshed page templates.
			. '<link href="'
			. htmlspecialchars($stylesheetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
			. '" rel="stylesheet" type="text/css">'
			. '<link href="'
			. htmlspecialchars($shellStylesheetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
			. '" rel="stylesheet" type="text/css">';
		*/
		$fontHints = '';

        if (strpos($html, 'rel="preconnect" href="https://fonts.googleapis.com"') === false) {
            $fontHints .= '<link rel="preconnect" href="https://fonts.googleapis.com">';
        }
        
        if (strpos($html, 'rel="preconnect" href="https://fonts.gstatic.com"') === false) {
            $fontHints .= '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        }
        
        $themeAssets = $fontHints
            . '<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&amp;family=Inter:wght@300;400;500;600&amp;display=swap" rel="stylesheet">' // $$$$$ Load the same typography contract used by refreshed page templates.
			. '<link href="'
			. htmlspecialchars($stylesheetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
			. '" rel="stylesheet" type="text/css">'
			. '<link href="'
			. htmlspecialchars($shellStylesheetUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
			. '" rel="stylesheet" type="text/css">';
    
		$shellScript = '<script src="'
			. htmlspecialchars($shellScriptUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
			. '"></script>';
		
		// $$$$$ REFRESH LEGACY SHARED SHELL ASSETS END

		$themedHtml = preg_replace('~</head>~i', $themeAssets . '</head>', $html, 1);
		if (!is_string($themedHtml)) {
			return $html;
		}

		$themedHtml = preg_replace_callback('~<body([^>]*)>~i', static function (array $matches): string {
			$attributes = $matches[1];
			if (preg_match('~class=(["\'])(.*?)\1~i', $attributes)) {
				$attributes = preg_replace('~class=(["\'])(.*?)\1~i', 'class=$1$2 gl-blue-theme-preview$1', $attributes, 1);
			} else {
				$attributes .= ' class="gl-blue-theme-preview"';
			}

			return '<body' . $attributes . '>';
		}, $themedHtml, 1);

		// $$$$$ REFRESH LEGACY SHARED SHELL SCRIPT START
		$themedHtml = preg_replace('~</body>~i', $shellScript . '</body>', $themedHtml, 1);
		// $$$$$ REFRESH LEGACY SHARED SHELL SCRIPT END

		return is_string($themedHtml) ? $themedHtml : $html;
	}
}
// $$$$$ REFRESH PRODUCTION LEGACY BLUE SHELL END
