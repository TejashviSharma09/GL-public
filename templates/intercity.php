<?php $this->layout('layouts/intercity', ['page_data' => $page_data]) ?>
<?php  $this->push('meta'); 
$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadintercityurl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);
 $this->end() ?>
<?php $this->push('csshead') ?>
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css" />
<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"  />
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 


<!-- HEROAREA  -->
<section class="heroarea newformupdate clearfix innerbanner" style="background: url(<?= $GLOBALS['weburl']; ?>images/intercity-ride-banner.png) center top no-repeat; background-size: cover;">
    <div class="container">
    
            <h1><?php echo $page_data['banner_text']; ?></h1>
         
            <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>
          
    </div>
</section>
    
    
<?php $this->insert('partials/intercity/whygrandlandintercity') ?> 
    

<?php $this->insert('partials/topAirport',['topairport'=>$topairport]) ?>


<?php // $this->insert('partials/intercity/Toproutes') ?>
    
    
<?php // $this->insert('partials/intercity/airportwrap',['page_data' => $page_data]) ?>    


<?php $this->insert('partials/airportcitypage',['page_data'=>$page_data,'imageurl'=>$GLOBALS['uploadintercityurl'],'pagename'=>'intercity']) ?>
   
  
<?php 
$this->insert('partials/faq',['faq_type'=>'intercity','page_data'=>$page_data]) ?>    

<?php $this->insert('partials/contact',['layout'=>$this]) ?>    

<?php $this->insert('partials/footer') ?>    
<?php $this->push('scriptsbottom') ?>
    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"  ></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"  ></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"  ></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"  ></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"  ></script>
<?php $this->end() ?>




