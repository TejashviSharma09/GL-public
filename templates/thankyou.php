<?php 

global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout',['page_data'=>$pageData]);

?>



<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header'); 

// $booking=base64_decode($_GET['booking']);

// echo $url=rtrim($GLOBALS['weburl'],'/').$GLOBALS['defaultLinks']['ridedetail'].'?id='.$booking;die; 

?> 



<div id="content" >			

	<div id="page">

		<div class="container">

	        <section class="thankfull-form" style="padding-top: 57px;">

	             <h2 style="text-align: center;"> Your Payment was Successful. </h2>

	                <div class="submit-form" style="text-align: center;">

	                    <a href="<?php echo $GLOBALS['weburl']; ?>" class="blue-button">GO to home page</a>

					</div>

			</section>

		</div>

	</div>

</div>

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>

    <script type="text/javascript">

		<?php 



			if(isset($_GET['booking']) && !empty($_GET['booking'])){

				$booking=base64_decode($_GET['booking']);			

				$url=rtrim($GLOBALS['weburl'],'/').$GLOBALS['defaultLinks']['ridedetail'].'?id='.$booking;				

		?>

				window.setTimeout(function() {

				    window.location.href = '<?php echo $url; ?>';

				}, 10000);

		<?php

			}else{

		?>

				window.setTimeout(function() {

				    window.location.href = '<?php echo $GLOBALS['weburl'] ?>';

				}, 10000);

		<?php

			}

		?>

	</script>

<?php $this->end() ?>





