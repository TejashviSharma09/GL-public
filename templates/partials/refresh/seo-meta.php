<?php
// $$$$$ Escaped refresh-only metadata for canonical, hreflang, Open Graph, Twitter, and test-page robots directives.
$seo = is_array($seo ?? null) ? $seo : [];
$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$escapeText = static function ($value): string {
    // $$$$$ Decode database entities before the final output escape so refreshed page titles never display entity source text.
    return htmlspecialchars(grandlane_refresh_plain_text($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$title = trim((string) ($seo['title'] ?? 'Grandlane Transfer'));
$description = trim((string) ($seo['description'] ?? ''));
$keywords = trim((string) ($seo['keywords'] ?? '')); // $$$$$ Allow database-backed keyword metadata when a refresh detail record provides it.
$canonical = trim((string) ($seo['canonical'] ?? ''));
$image = trim((string) ($seo['image'] ?? ''));
$robots = trim((string) ($seo['robots'] ?? 'noindex, follow'));
$siteName = trim((string) ($seo['site_name'] ?? 'Grandlane Transfer'));
$alternates = is_array($seo['alternates'] ?? null) ? $seo['alternates'] : [];
?>
<link rel="icon" href="<?= $escape($GLOBALS['imageurl'] . 'favicon.svg'); ?>" sizes="48x48" type="image/svg+xml">
<link rel="shortcut icon" href="<?= $escape($GLOBALS['imageurl'] . 'favicon.ico'); ?>" sizes="48x48" type="image/x-icon">
<link rel="apple-touch-icon" href="<?= $escape($GLOBALS['weburl'] . 'upload/apple-touch-icon.png'); ?>">
<link rel="manifest" href="<?= $escape($GLOBALS['weburl'] . 'manifest.json'); ?>">
<title><?= $escapeText($title); ?></title>
<?php if ($description !== ''): ?><meta name="description" content="<?= $escapeText($description); ?>"><?php endif; ?>
<?php if ($keywords !== ''): ?><meta name="keywords" content="<?= $escapeText($keywords); ?>"><?php endif; ?><!-- $$$$$ Preserve localized service keywords without affecting callers that omit them. -->
<meta name="robots" content="<?= $escape($robots); ?>">
<?php if ($canonical !== ''): ?><link rel="canonical" href="<?= $escape($canonical); ?>"><?php endif; ?>
<?php foreach ($alternates as $languageCode => $alternateUrl): ?>
    <?php if (preg_match('/^[A-Za-z]{2,3}(?:-[A-Za-z0-9]{2,8})?$/', (string) $languageCode) && trim((string) $alternateUrl) !== ''): ?>
<link rel="alternate" hreflang="<?= $escape(strtolower((string) $languageCode)); ?>" href="<?= $escape($alternateUrl); ?>">
    <?php endif; ?>
<?php endforeach; ?>
<?php if (!empty($seo['x_default'])): ?><link rel="alternate" hreflang="x-default" href="<?= $escape($seo['x_default']); ?>"><?php endif; ?>
<meta property="og:type" content="<?= $escape($seo['og_type'] ?? 'website'); ?>">
<meta property="og:locale" content="<?= $escape($seo['og_locale'] ?? 'en_US'); ?>">
<meta property="og:title" content="<?= $escapeText($title); ?>">
<?php if ($description !== ''): ?><meta property="og:description" content="<?= $escapeText($description); ?>"><?php endif; ?>
<?php if ($canonical !== ''): ?><meta property="og:url" content="<?= $escape($canonical); ?>"><?php endif; ?>
<?php if ($siteName !== ''): ?><meta property="og:site_name" content="<?= $escapeText($siteName); ?>"><?php endif; ?>
<?php if ($image !== ''): ?>
<meta property="og:image" content="<?= $escape($image); ?>">
<meta property="og:image:alt" content="<?= $escapeText($seo['image_alt'] ?? ($seo['airport_name'] ?? $title)); ?>"><!-- $$$$$ Accept a page-neutral social image alt while retaining airport compatibility. -->
<?php endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $escapeText($title); ?>">
<?php if ($description !== ''): ?><meta name="twitter:description" content="<?= $escapeText($description); ?>"><?php endif; ?>
<?php if ($image !== ''): ?><meta name="twitter:image" content="<?= $escape($image); ?>"><?php endif; ?>
<meta name="twitter:site" content="@SwissGrandlane">
<meta name="twitter:creator" content="@SwissGrandlane">
