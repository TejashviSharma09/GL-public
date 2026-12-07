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

   <link href="<?php echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" type="text/css" async="async" as="preload"/>

    <?=$this->section('aftercsshead')?>

    <?=$this->section('scripthead')?>
    <link rel="canonical" href="<?= $GLOBALS['currentURL']; ?>" />
     <?php $this->insert('partials/trackingcode'); ?> 

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TGRM9QC');</script>
<!-- End Google Tag Manager -->
</head>

<body>
    
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TGRM9QC"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- PRELOADER -->
    
<!-- PRELOADER -->
    <div class="preloader">

        <div class="preloader__content">

            <div class="preloader__first"></div>

            <div class="preloader__second"></div>

            <div class="preloader__third"></div>

        </div>

    </div>

 <!--HEADER START -->

<?=$this->section('content')?>

<?=$this->section('scriptsbottom')?>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/preloader.js" deferred="deferred"></script>

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>

</body>

</html>