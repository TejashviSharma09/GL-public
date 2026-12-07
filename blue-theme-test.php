<?php

// $$$$$ Standalone blue-theme preview bootstraps existing routes without changing index.php, production controllers, templates, layouts, or assets.
include __DIR__ . '/vendor/autoload.php';
$templates = new League\Plates\Engine(__DIR__ . '/templates');
include __DIR__ . '/ws/include.php'; // $$$$$ Resolve the application bootstrap relative to this isolated entry point in both vhost and subdirectory environments.
$writelink = ['airport' => 24, 'intercity' => 39, 'city' => 23, 'service' => 32];

// $$$$$ Accept a production path through PATH_INFO or an encoded query fallback while rejecting external, traversal, and SQL-significant input.
$previewPath = (string) ($_SERVER['PATH_INFO'] ?? ($_GET['path'] ?? ''));
$previewPath = (string) parse_url($previewPath, PHP_URL_PATH);
$previewPath = '/' . ltrim($previewPath, '/');
$previewPath = preg_replace('~/+~', '/', $previewPath);
$previewPathIsSafe = $previewPath !== '/' && strpos($previewPath, '..') === false && strpos($previewPath, "'") === false && strpos($previewPath, '"') === false && strpos($previewPath, '\\') === false && !preg_match('~[^A-Za-z0-9%._~!$&()*+,;=:@/\-]~', $previewPath);

// $$$$$ The root preview is a practical directory of remaining routed page groups; dynamic article and account-detail paths can use the same URL pattern directly.
if ($previewPath === '/' || !$previewPathIsSafe) {
    $CCpu->lang = $CCpu->mainLang;
    $Db->setlang($CCpu->lang);
    $Main->lang = $CCpu->lang;
    $defaultLinks = $CCpu->getPagesURLs();
    $previewPages = [
        'about' => 'About Us', 'contact' => 'Contact Us', 'ourfleet' => 'Our Fleet', 'faq' => 'FAQ',
        'blog' => 'Blog', 'booknow' => 'Book Now', 'carselect' => 'Vehicle Selection', 'payment' => 'Payment', 'thankyou' => 'Thank You',
        'signin' => 'Customer Sign In', 'signup' => 'Customer Sign Up', 'forget' => 'Forgot Password', 'dsignin' => 'Driver Sign In', 'driverregister' => 'Driver Registration',
        'myride' => 'My Rides', 'privacypolicy' => 'Privacy Policy', 'terms' => 'Terms and Conditions', 'cookie' => 'Cookie Policy',
    ];
    $scriptPath = (string) ($_SERVER['SCRIPT_NAME'] ?? '/blue-theme-test.php');
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    ?>
    <!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Blue theme page previews</title><link href="<?= htmlspecialchars((string) ($GLOBALS['weburl'] ?? '/'), ENT_QUOTES, 'UTF-8'); ?>css/blue-theme-test.css?v=20260906-refresh-production-2" rel="stylesheet"></head><!-- $$$$$ Preview the corrected production palette without a stale cached stylesheet. -->
    <!-- $$$$$ Preview directory is isolated, noindexed, and links only to production paths known by the current URL map. -->
    <body class="gl-blue-theme-preview gl-blue-theme-directory"><main><p class="gl-blue-kicker">Grandlane refresh</p><h1>Remaining page previews</h1><p>Open any existing page with its current content and functionality under the isolated blue theme.</p><div class="gl-blue-directory-grid"><?php foreach ($previewPages as $key => $label): if (empty($defaultLinks[$key])) { continue; } ?><a href="<?= htmlspecialchars(rtrim($scriptPath, '/') . '/' . ltrim((string) $defaultLinks[$key], '/'), ENT_QUOTES, 'UTF-8'); ?>"><strong><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></strong><span><?= htmlspecialchars((string) $defaultLinks[$key], ENT_QUOTES, 'UTF-8'); ?></span></a><?php endforeach; ?><a href="<?= htmlspecialchars(rtrim($scriptPath, '/') . '/404/', ENT_QUOTES, 'UTF-8'); ?>"><strong>General 404</strong><span>/404/</span></a></div></main></body></html>
    <?php
    exit;
}

// $$$$$ Normalize the target using the production trailing-slash convention before asking the existing CPU router for its real template and record ID.
if (($GLOBALS['last_slash'] ?? true) && substr($previewPath, -1) !== '/') {
    $previewPath .= '/';
}
$previewScriptPath = (string) ($_SERVER['SCRIPT_NAME'] ?? '/blue-theme-test.php');
$originalRequestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$_SERVER['REQUEST_URI'] = $previewPath;
$isPreview404 = $previewPath === '/404/';
$pageData = $isPreview404 ? ['status' => 'ok', 'template' => 'page404', 'lang' => $CCpu->mainLang, 'page_title' => 'Page not found'] : $CCpu->GetCPU();

// $$$$$ Limit the preview to remaining public-facing templates and exclude completed refresh groups, AJAX, logout, and mutation-only actions.
$allowedTemplates = [
    'about', 'contact', 'ourfleet', 'faq', 'blog', 'blogdetail', 'booknow', 'carselect', 'payment', 'thankyou',
    'signin', 'signup', 'forget', 'dsignin', 'driverregister', 'myride', 'ridedetail',
    'privacypolicy', 'terms', 'cookie', 'page404',
];
if (($pageData['status'] ?? '') !== 'ok' || !in_array((string) ($pageData['template'] ?? ''), $allowedTemplates, true)) {
    $_SERVER['REQUEST_URI'] = $originalRequestUri;
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    echo '<!doctype html><html><head><meta charset="utf-8"><meta name="robots" content="noindex,nofollow"><link href="' . htmlspecialchars((string) ($GLOBALS['weburl'] ?? '/'), ENT_QUOTES, 'UTF-8') . 'css/blue-theme-test.css?v=20260829-common-inner-banner-1" rel="stylesheet"><title>Preview unavailable</title></head><body class="gl-blue-theme-preview gl-blue-theme-directory"><main><p class="gl-blue-kicker">404</p><h1>Blue-theme preview unavailable</h1><p>This path is not one of the remaining frontend pages.</p><a class="btn-orange" href="' . htmlspecialchars($previewScriptPath, ENT_QUOTES, 'UTF-8') . '">Return to previews</a></main></body></html>'; // $$$$$ Invalid and already-refreshed targets receive a contained preview-only 404.
    exit;
}

// $$$$$ Reproduce the production multilingual lifecycle so existing content, forms, sessions, and controller behavior remain authoritative.
$CCpu->lang = (string) ($pageData['lang'] ?? $CCpu->mainLang);
$Pagelinks = $CCpu->alterlinks($writelink);
$_SESSION['last_lang'] = $CCpu->lang;
$Db->setlang($CCpu->lang);
$Main->lang = $CCpu->lang;
$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
$defaultLinks = $CCpu->getPagesURLs();
$GLOBALS['currentURL'] = rtrim((string) ($GLOBALS['weburl'] ?? ''), '/') . $previewPath;

if ($isPreview404) {
    require_once __DIR__ . '/controllers/controllerother.php';
    $controllerobj = new controllerother();
    $return = $controllerobj->page404(); // $$$$$ Reuse the real general-error presentation without changing its live template or controller.
} else {
    require_once __DIR__ . '/controllers/controller.php';
    $controllerobj = new controller();
    $return = $controllerobj->{(string) $pageData['template']}(); // $$$$$ Existing page actions remain the sole owners of page data and session behavior.
}

// $$$$$ Keep state-dependent booking/account redirects inside the isolated preview when they point to another same-site production path.
foreach (headers_list() as $responseHeader) {
    if (stripos($responseHeader, 'Location:') !== 0) { continue; }
    $location = trim(substr($responseHeader, strlen('Location:')));
    $locationPath = (string) parse_url($location, PHP_URL_PATH);
    $locationHost = (string) parse_url($location, PHP_URL_HOST);
    if ($locationPath !== '' && ($locationHost === '' || strcasecmp($locationHost, (string) ($_SERVER['HTTP_HOST'] ?? '')) === 0)) {
        $locationQuery = (string) parse_url($location, PHP_URL_QUERY);
        header_remove('Location');
        header('Location: ' . rtrim($previewScriptPath, '/') . '/' . ltrim($locationPath, '/') . ($locationQuery !== '' ? '?' . $locationQuery : ''), true, 302);
        exit;
    }
}

// $$$$$ Inject the isolated stylesheet and body scope into returned legacy HTML; production templates and CSS files remain byte-for-byte untouched.
$html = is_string($return) ? $return : '';
$themeLink = '<link href="' . htmlspecialchars((string) ($GLOBALS['weburl'] ?? '/'), ENT_QUOTES, 'UTF-8') . 'css/blue-theme-test.css?v=20260906-refresh-production-2" rel="stylesheet" type="text/css"><meta name="robots" content="noindex,nofollow">'; // $$$$$ Preview the corrected production palette without a stale cached stylesheet.
// $$$$$ Preview paths bypass index.php, so load the same shared shell assets the production routes inject through config/refresh.php.
$shellPreviewAssets = (strpos($html, 'grandlane-refresh-shell') !== false && function_exists('grandlane_refresh_shell_asset_urls'))
    ? grandlane_refresh_shell_asset_urls()
    : [];
$shellPreviewStylesheetLink = isset($shellPreviewAssets['stylesheet'])
    ? '<link href="' . htmlspecialchars((string) $shellPreviewAssets['stylesheet'], ENT_QUOTES, 'UTF-8') . '" rel="stylesheet" type="text/css">'
    : '';
$shellPreviewScriptTag = isset($shellPreviewAssets['script'])
    ? '<script src="' . htmlspecialchars((string) $shellPreviewAssets['script'], ENT_QUOTES, 'UTF-8') . '"></script>'
    : '';
$html = preg_replace('~<meta\s+name=["\']robots["\'][^>]*>~i', '', $html);
$html = preg_replace('~</head>~i', $themeLink . $shellPreviewStylesheetLink . '</head>', $html, 1);
$html = preg_replace_callback('~<body([^>]*)>~i', static function (array $matches): string {
    $attributes = $matches[1];
    if (preg_match('~class=(["\'])(.*?)\1~i', $attributes)) {
        $attributes = preg_replace('~class=(["\'])(.*?)\1~i', 'class=$1$2 gl-blue-theme-preview$1', $attributes, 1);
    } else {
        $attributes .= ' class="gl-blue-theme-preview"';
    }
    return '<body' . $attributes . '>';
}, $html, 1);
// $$$$$ Load the shared shell behaviour before the closing body tag, matching the production injection point.
if ($shellPreviewScriptTag !== '' && is_string($html)) {
    $bodyScriptHtml = preg_replace('~</body>~i', $shellPreviewScriptTag . '</body>', $html, 1);
    if (is_string($bodyScriptHtml)) {
        $html = $bodyScriptHtml;
    }
}
$_SERVER['REQUEST_URI'] = $originalRequestUri;
mb_internal_encoding('UTF-8');
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow');
echo $html;

