<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 



    

<!-- HEROAREA  -->

<section class="inner-banner clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/grandlanetransfer-ourfleet.webp) center top no-repeat; background-size: cover;">

    <div class="container">

      <h1>Our Fleet</h1>

    </div>

</section>

 

   

<!--  Why Grandlane  -->

<section class="WhyGrandlane clearfix">

    <div class="container">

      <h3>Our Features</h3>

      

    <div class="row">

      <div class="col-lg-3 col-md-3 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/partnership-icon.svg" alt="Partnership-icon- Grandlane"/>

          </center>

        <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF201']?></h4>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF208']?></p>

        </div>

        <div class="col-lg-3 col-md-4 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/value-icon.svg" alt="User Icon - Grandlane"/>

          </center>

        <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF202']?></h4>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF209']?></p>

        </div>

        <div class="col-lg-3 col-md-3 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/affordability-icon.svg" alt="Grandlane Affordable Transfer"/>

          </center>

        <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF203']?></h4>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU179']?></p>

        </div>

        <div class="col-lg-3 col-md-3 col-6 mb-4">

            <center>

              <img src="<?= $GLOBALS['weburl']; ?>images/fleet-icon.svg" alt="Fleet - Grandlane"/>

          </center>

        <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF204']?></h4>

            <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF210']?></p>

        </div>

    </div>    

        

        

    </div>

</section>       

    

    

<!--  View Our Fleet  -->

<section class="viewFleet clearfix">

    <div class="container">

        <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF205']?></h2>

        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF206']?></p>

        <div class="row">

            <?php 

                foreach($cars as $key=>$car){

            ?>

            

                <div class="col-lg-ss col-md-3 col-6"> 

                    <div class="fleetbx clearfix">

                      <h3><?php echo $car['title_class'] ?> </h3>

                      <h5><?php echo $car['title'] ?></h5>

                      <div class="fleet-car">

                      <img src="<?= $GLOBALS['carurl'].$car['image']; ?>" class="img-fluid" alt="Grandlane Transfer Switzerland"/> </div>

                      <a class="btn-orange" href="<?= $GLOBALS['defaultLinks']['booknow']; ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?> </a>


                    </div> 

                </div>         

            <?php } ?>

        </div>     

         <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF207']?></p>

    </div>

</section>







<?php $this->insert('partials/footer') ?>



<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

<?php $this->end() ?>

