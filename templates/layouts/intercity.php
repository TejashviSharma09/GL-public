<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

?>

<!doctype html>

<html <?php echo $CCpu->lang_meta; ?>>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <meta name="robots" content="index, follow">

<?php /*

    if($CCpu->lang=='en'){

?>

        <meta name="viewport" content="initial-scale=1, width=device-width, shrink-to-fit=no">

        <title><?= $page_data['page_title'] ?></title>

        <meta name="description" content="<?= $page_data['meta_d'];?>">

        <meta name="keywords" content="<?=$page_data['meta_k']?>">

<?php

    }else{

?>

        <meta name="viewport" content="initial-scale=1, width=device-width, shrink-to-fit=no">

        <title><?= trim_text($page_data['page_title'],65,false,false); ?></title>

        <meta name="description" content="<?= trim_text($page_data['meta_d'],160,false,false);?>">

        <meta name="keywords" content="<?=$page_data['meta_k']?>">

<?php

    }

    */

?>

    <?=$this->section('meta')?>     

    <?=$this->section('csshead')?>

<!-- <link href="<?php // echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" async="async" as="preload" type="text/css"/> -->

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
    
<!-- PRELOADER  <div class="preloader">

        <div class="preloader__content">

            <div class="preloader__first"></div>

            <div class="preloader__second"></div>

            <div class="preloader__third"></div>

        </div>

    </div>

HEADER START -->

<?=$this->section('content')?>



<?=$this->section('scriptsbottom')?>

<!-- <script type="text/javascript" src="<?php //echo $GLOBALS['weburl']; ?>js/preloader.js" as="script"></script>-->

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>

</body>

</html>