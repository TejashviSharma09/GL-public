<?php
global $CCpu;

// $$$$$ Dedicated refresh layout allows per-page robots and canonical output while live layouts retain their current behavior.
$documentLanguage = preg_replace('/[^A-Za-z0-9-]/', '', (string) ($CCpu->lang ?? 'en')) ?: 'en';
?>
<!doctype html>
<html lang="<?= htmlspecialchars($documentLanguage, ENT_QUOTES, 'UTF-8'); ?>">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= $this->section('meta'); ?>
    <?= $this->section('csshead'); ?>
    <style type="text/css">
        #loaderhome{position:fixed;z-index:9999999;width:100%;height:100%;background:rgba(250,250,250,.6) url(/images/ring.svg) no-repeat 50% 45%}
    </style>
    <?= $this->section('aftercsshead'); ?>
    <?= $this->section('scripthead'); ?>
    <?php $this->insert('partials/trackingcode'); ?>
</head>
<body>
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TGRM9QC" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <?= $this->section('content'); ?>
    <?= $this->section('scriptsbottom'); ?>
    <?php $this->insert('partials/commonjs'); ?>
    <?= $this->section('afterscriptsbottom'); ?>
</body>
</html>
