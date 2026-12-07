<?php 

global $pageData,$CCpu,$Main,$db;

$this->layout('layouts/intercity', ['page_data' => $page_data]) ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadcityurl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);

 $this->end() ?>

<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css" async="async"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 







    

<!-- HEROAREA  -->

<section class="heroarea newformupdate clearfix innerbanner" style="background: url(<?= $GLOBALS['weburl']; ?>images/airport-banner.png) center top no-repeat; background-size: cover;">

    <div class="container">

    

            <h1><?php echo $page_data['banner_text']; ?></h1>
 

            <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>
 

    </div>

</section>









<?php $this->insert('partials/airportcitypage',['page_data'=>$page_data,'imageurl'=>$GLOBALS['uploadcityurl'],'pagename'=>'city']) ?>

<?php $this->insert('partials/videohome') ?> 
<!-- 


<section class="videohome clearfix">

  <div class="container">

     <h2><span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU47']?></span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU48']?></h2>

        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU49']?></p>
        <p><a href="#" class="btn-orange"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU26']?></a></p>

      <div class="play"><a href="#"><img src="<?= $GLOBALS['weburl']; ?>images/play.svg" alt=""/></a></div>

    </div>

</section>   -->

<?php $this->insert('partials/whygrandlandcity') ?> 
        


<?php $this->insert('partials/faq',['faq_type'=>'city','page_data'=>$page_data]) ?>    

  

<?php $this->insert('partials/contact',['layout'=>$this]) ?>    



<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <?php /* $$$$$ Keep jQuery synchronous on footer-city routes so booking scripts cannot run first. */ ?>
    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js?v=20260805-footercity-booking-1"></script> 

    <?php /* $$$$$ Recover synchronously only when the primary jQuery asset genuinely failed to define its global. */ ?>
    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer>
      if (typeof window.jQuery === 'undefined') {
        document.write('<script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer src=' + JSON.stringify(<?= json_encode($GLOBALS['weburl'] . 'js/jquery-1.11.1.min.js?v=20260805-footercity-booking-fallback-1', JSON_UNESCAPED_SLASHES); ?>) + '><\/script>');
      }
    </script>

    <?php /* $$$$$ Load datetimepicker after the protected jQuery dependency on footer-city pages. */ ?>
    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js?v=20260805-footercity-booking-1"></script> 

    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js"></script> 

    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js"></script> 

    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js"></script> 

    <script data-cfasync="false" data-no-optimize="1" data-pagespeed-no-defer type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js"></script>
    
    <script> console.log('footercity') </script>

<?php $this->end() ?>








