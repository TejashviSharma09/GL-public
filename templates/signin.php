<?php $this->layout('layouts/homelayout') ?>

<?php  $this->push('meta'); 

$this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

 $this->end() ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet"async="async" as="preload"  type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 



<?php 
	// unset($_SESSION['reservation_data']['guest_checkout']);

	// if($GLOBALS['loginAllow'] ==false && isset($_SESSION['select_car'])){
	// 	$this->insert('partials/bookingsignup',['layout'=>$this]);
	// } else if(isset($_SESSION['user']) && isset($_SESSION['select_car'])){
		
	// $$$$$ 
	if($GLOBALS['loginAllow'] ==false && isset($_SESSION['select_car']) && (isset($_SESSION['reservation_data']['guest_checkout']) && !empty($_SESSION['reservation_data']['guest_checkout'])) ){
		unset($_SESSION['reservation_data']['guest_checkout']);
		$this->insert('partials/bookingsignup',['layout'=>$this]);
	} else if(isset($_SESSION['user']) && isset($_SESSION['select_car'])){
	// if(isset($_SESSION['user']) && isset($_SESSION['select_car'])){

		$this->insert('partials/bookingsignup',['layout'=>$this,'user'=>$_SESSION['user']]);

	}else{

		$this->insert('partials/login',['layout'=>$this,'type'=>'client','auth'=>$auth]);	

	}

?> 



<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

<script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

<?php $this->end() ?>

