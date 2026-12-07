<?php
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;
 $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>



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



<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"  />





<?php $this->end() ?>



<?php $this->insert('partials/header') ?> 







    



<!-- HEROAREA  -->



<section class="inner-banner newformupdate clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/aboutbg.png) center top no-repeat; background-size: cover;">

    <div class="container">

		

		 

			  <h1>All Cities</h1>

	  <p>Your ground transportation is just a call Away! </p>

			 

			  <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>

			 

     

      

    </div>

</section>

   

<!--  Why Grandlane  -->

<!-- <section class="all-destinations clearfix">
	<div class="container">
        <ul>
            <?php // $topcities; ?>                        
            <li><a href="javascript:void(0)" data-toggle="modal" data-target="#morecity"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_MORE-CITY']?></a></li>
        </ul>
	</div>
</section>
 -->

<section class="all-destinations citespage clearfix">
    <div class="container">
        <div class="row">
            <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_OUR_TOP_CITIES']?></h2>
            <?php                
                $getCities = $Db->getall("SELECT title__ as title ,id,top_city FROM ws_footer_cities WHERE active=1 ORDER BY sort DESC");              
            ?>
            <?php
                foreach($getCities as $city){
            ?>
                    <div class="col-lg-3 col-md-3 col-12">            
                        <ul>
                            <?php
                                $clink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['city']][$city['id']];
                                $allcities = '<li><a href="'.$clink.'">'.$city['title'].'</a></li>';
                                echo $allcities;
                            ?>                        
                        </ul>
                    </div>
            <?php
                }
            ?>            
        </div>  
    </div>              
</section>


<section class="all-destinations citespage clearfix">
    <div class="container">
        <div class="row">
            <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU10']?></h2>
            <?php                
                $getIntercities = $Db->getall("SELECT title__ as title ,id,top_intercity FROM ws_inridecities WHERE active=1 ORDER BY sort DESC");
            ?>
            <?php
                foreach($getIntercities as $inter){
            ?>
                    <div class="col-lg-3 col-md-3 col-12">            
                        <ul>
                            <?php
                                $inlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['intercity']][$inter['id']];
                                $allintercities = '<li><a href="'.$inlink.'">'.$inter['title'].'</a></li>';
                                echo $allintercities;
                            ?>                        
                        </ul>
                    </div>
            <?php
                }
            ?>            
        </div>  
    </div>              
</section>

<section class="all-destinations citespage clearfix">
    <div class="container">
        <div class="row">
            <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ALLFOOTERSERVICES']?></h2>
            <?php                
                $getServices = $Db->getall("SELECT title__ as title ,id,top_service FROM ws_services WHERE active=1 ORDER BY sort DESC");
            ?>
            <?php
                foreach($getServices as $inter){
            ?>
                    <div class="col-lg-3 col-md-3 col-12">            
                        <ul>
                            <?php
                                $inlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['service']][$inter['id']];
                                $allservices = '<li><a href="'.$inlink.'">'.$inter['title'].'</a></li>';
                                echo $allservices;
                            ?>                        
                        </ul>
                    </div>
            <?php
                }
            ?>            
        </div>  
    </div>              
</section>

 <?php $this->insert('partials/whygrandlandairport') ?> 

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



