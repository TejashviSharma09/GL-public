<?php global $pageData,$page_data,$CCpu,$Main; ?>

<!doctype html>

<html>

<head>

<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, minimum-scale=1.0, initial-scale=1, shrink-to-fit=no">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0"/>
    
<meta name="robots" content="index, follow">

    <?=$this->section('meta')?>   

    <?=$this->section('title')?>    

    <?=$this->section('csshead')?>

    <!--<link href="<?php // echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" async="async" as="preload" type="text/css"/>-->
    <style type="text/css">
        #loaderhome{z-index:1000000000000}
        #loaderhome{position:fixed;z-index:9999999;width:100%;height:100%;background:rgba(250,250,250,.6) url(/images/ring.svg) no-repeat 50% 45%}
    </style>
    <?=$this->section('aftercsshead')?>

    <?=$this->section('scripthead')?>

     <link rel="canonical" href="<?= $GLOBALS['currentURL']; ?>" />
     <?php $this->insert('partials/trackingcode'); ?> 
</head>

<body>
    
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TGRM9QC"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
<!-- PRELOADER 

    <div class="preloader">

        <div class="preloader__content">

            <div class="preloader__first"></div>

            <div class="preloader__second"></div>

            <div class="preloader__third"></div>

        </div>

    </div>

 HEADER START -->

<?=$this->section('content')?>



<?=$this->section('scriptsbottom')?>

<!--<script type="text/javascript" src="<?php // echo $GLOBALS['weburl']; ?>js/preloader.js" as="script"></script>-->

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>

</body>

</html>