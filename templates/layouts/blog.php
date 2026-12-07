<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

?>

<!doctype html>

<html <?php echo $CCpu->lang_meta; ?>>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    <meta name="robots" content="index, follow">

<?php

    if($CCpu->lang!='' && isset($page_data)){

?>

        <meta name="viewport" content="initial-scale=1, width=device-width, shrink-to-fit=no">

        <title><?= $page_data['page_title'] ?></title>

        <meta name="description" content="<?= $page_data['meta_d'];?>">

        <meta name="keywords" content="<?=$page_data['meta_k']?>">

<?php

    }else{

?>

        <meta name="viewport" content="initial-scale=1, width=device-width, shrink-to-fit=no">

        <title>green land</title>

        <meta name="description" content="green land">

        <meta name="keywords" content="green land">

<?php

    }

?>

    <link rel="canonical" href="<?php echo $GLOBALS['currentURL']; ?>" />

    <?=$this->section('csshead')?>

    <!--<link href="<?php// echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" async="async" as="preload" type="text/css"/>-->

    <?=$this->section('scripthead')?>

</head>

<body>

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

<!--<script type="text/javascript" src="<?php// echo $GLOBALS['weburl']; ?>js/preloader.js" as="script"></script>-->

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>

</body>

</html>