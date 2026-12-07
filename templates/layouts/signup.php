<?php global $pageData,$page_data,$CCpu,$Main; ?>

<!doctype html>

<html>

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

<meta name="robots" content="index, follow">

    <?=$this->section('meta')?>   

    <?=$this->section('title')?>    

    <?=$this->section('csshead')?>

   <link href="<?php echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

    <?=$this->section('scripthead')?>
    <link rel="canonical" href="<?= $GLOBALS['currentURL']; ?>" />
     <?php $this->insert('partials/trackingcode'); ?> 

</head>

<body>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TGRM9QC"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

<!-- PRELOADER -->

    <div class="preloader">

        <div class="preloader__content">

            <div class="preloader__first"></div>

            <div class="preloader__second"></div>

            <div class="preloader__third"></div>

        </div>

    </div>

<!-- HEADER START -->

<?=$this->section('content')?>



<?=$this->section('scriptsbottom')?>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/preloader.js" as="script"></script>

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>



</body>

</html>