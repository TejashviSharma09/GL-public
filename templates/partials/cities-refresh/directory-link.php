<?php
// $$$$$ All Cities uses a text-first directory item: one localized title and one named destination URL.
$record = is_array($record ?? null) ? $record : [];
$title = grandlane_refresh_plain_text($record['title'] ?? '');
$url = trim((string) ($record['url'] ?? ''));
?>
<?php if ($title !== '' && $url !== ''): ?>
<li class="gl-city-link-item"><a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></a></li>
<?php endif; ?>
