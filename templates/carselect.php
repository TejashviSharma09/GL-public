<?php 
global $pageData,$CCpu,$Main,$db,$Db;
$this->layout('layouts/homelayout',['page_data'=>$pageData]);
?>

<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="<?= $GLOBALS['weburl'] ?>images/favicon.png" />
<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" type="text/css" />
<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" type="text/css" />
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?php									  
	$this->insert('partials/bookingheader');
?>


<div class="chooseList clearfix">
    <div class="container">
        <?php 
        	foreach($cars as $key=>$car){
        ?>
        	<div class="vehiclelist clearfix">
		        	<div class="listhead clearfix">
		            	<h2><?php echo $car['title_class'] ?></h2>
		            	<h5><?php echo $car['title'] ?></h5><br>
		          		<div class="user-data"><span><img src="<?= $GLOBALS['weburl'] ?>images/user-group1.svg" alt="Users- Grandlane"/><?php echo  $car['capacity'] ?></span> <span><img src="<?= $GLOBALS['weburl'] ?>images/Briefcase.svg" alt="Luggage Count- Grandlane Booking"/> <?php echo  $car['luggage'] ?></span> <?php echo $car['title_category'] ?></div>  
		          	</div>  
		         
		          	<div class="row">
		              <div class="col-lg-4 col-md-4 col-12 pt-2"><center><img src="<?= $GLOBALS['carurl'].$car['image'] ?>" class="img-fluid" alt="Reliable Private Transfer"/></center></div>
		              <div class="col-lg-5 col-md-4 col-12">
		                <div class="chooseData clearfix">
			                <ul>
			                  <?php  echo $car['text']; ?>    
			                </ul>
		                </div>      
		              </div>
		              <div class="col-lg-3 col-md-4 col-12">
		                <div class="vehicleCost clearfix text-center">
		                    <h3><?php echo price_format($car['price']).' '.$_SESSION['currency']; ?></h3>
		                    <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU72']?></p>
		                    <button type="button" class="btn-orange" data-id='<?= $car["id"]; ?>' onclick="select_car(<?= $car["id"]; ?>)" ><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU73']?></button>
		                </div>
		              </div>
		          	</div>
		      </div>
        <?php
        	/*
        		if($key==2){
		?>
				<div class="tripcomfortable clearfix">
			         <div class="tripleft"><img src="<?= $GLOBALS['weburl'] ?>images/trip.png" class="img-fluid" alt=""/></div>
			         <div class="tripRight clearfix">
			             <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU74']?></h4>
			             <div class="row">
			                 <div class="col-lg-4 col-md-4 col-6 mb-3">
			                     <center><img src="<?= $GLOBALS['weburl'] ?>images/limousine.svg" alt=""/></center>
			                     <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU75']?>
			                 </div>
			                 <div class="col-lg-4 col-md-4 col-6 mb-3">
			                     <center><img src="<?= $GLOBALS['weburl'] ?>images/customer-support.svg" alt=""/></center>
			                    <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU76']?>
			                 </div>
			                 <div class="col-lg-4 col-md-4 col-6 mb-3">
			                     <center><img src="<?= $GLOBALS['weburl'] ?>images/car-service.svg" alt=""/></center>
			                     <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU77']?>
			                 </div>
			                 <div class="col-lg-4 col-md-4 col-6 mb-3">
			                     <center><img src="<?= $GLOBALS['weburl'] ?>images/seat.svg" alt=""/></center>
			                     <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU78']?>
			                 </div>
			                 <div class="col-lg-4 col-md-4 col-6 mb-3">
			                     <center><img src="images/price-bonus.svg" alt=""/></center>
			                     <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU79']?>
			                 </div>
			                 <div class="col-lg-4 col-md-4 col-6 mb-3">
			                     <center><img src="<?= $GLOBALS['weburl'] ?>images/driver.svg" alt=""/></center>
			                    <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU80']?>
			                 </div>
			             </div>
			         </div>
			    </div>
		<?php
        		}
        		*/
        	} 
        ?>
        
        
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
    <script>
		function select_car( id ) {
			var fd = new FormData;
            	fd.append( 'task' , 'select_car');
            	fd.append( 'id' , id );
            	loader();
            	ajaxSend( fd , function (callback) {
	            	try{
	            		var data = JSON.parse( callback );
                        // show( data['text'] );        

                        if (data['type'] === 'ok') {                            
                             window.location.href = data['link'];                            
	                    } else {
	                    	loader_destroy();
	                    }
	             	} catch (e) {
	             		console.log( e );
	             	};
	        	}, true );
		}
	</script>
<?php $this->end() ?>


