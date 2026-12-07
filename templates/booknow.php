<?php 
global $CCpu , $Main , $Db, $templates,$pageData;
$this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php  
    $this->push('meta'); 
    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);
    $this->end() 
 ?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>
<link async="async" rel="stylesheet" href="css/intlTelInput.css">
<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<div class="signnwrap clearfix">
 <div class="container">
     <div class="row justify-content-center">
        <div class="col-lg-6 col-md-6 col-12">
            <div class="formSigns clearfix">
                <?php $this->insert('partials/heroarea',["layout"=>$this]) ?>      
            </div>
        </div>        
     </div>
 </div>
</div>

<section class="WhyGrandlane clearfix">

    <div class="container">

      <h2>Why Choose Us</h2>

      

    <div class="row">

      <div class="col-lg-3 col-md-3 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/partnership-icon.svg" alt="Hand Icon - Grandlane"/>

          </center>

        <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF201']?></h3>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF208']?></p>

        </div>

        <div class="col-lg-3 col-md-4 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/value-icon.svg" alt="Support- Grandlane"/>

          </center>

        <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF202']?></h3>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF209']?></p>

        </div>

        <div class="col-lg-3 col-md-3 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/affordability-icon.svg" alt="Affordable Private Transfer - Grandlane"/>

          </center>

        <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF203']?></h3>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU179']?></p>

        </div>

        <div class="col-lg-3 col-md-3 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/fleet-icon.svg" alt="Our Premium Fleet - Grandlane"/>

          </center>

        <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF204']?></h3>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF210']?></p>

        </div>

    </div>    

        

        

    </div>

</section>  

<?php $this->insert('partials/contact',['layout'=>$this]) ?>


<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
    <script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 
    <script src="<?php echo $GLOBALS['weburl']; ?>js/intlTelInput.js" as="script"></script>
    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>
<?php $this->end() ?>