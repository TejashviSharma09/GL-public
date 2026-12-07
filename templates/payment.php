<?php 

global $pageData,$CCpu,$Main,$db,$Db;
$this->layout('layouts/homelayout',['page_data'=>$pageData]) 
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
<?php $this->push('scripthead') ?>
	<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 
<?php 				
	$params = array();
	$params['type_reservation'] 	= $_SESSION['type_reservation'];
	$params['data_reservation'] 	= $_SESSION[$_SESSION['type_reservation']];
	$params['car_id'] 				= $_SESSION['select_car'];
	$params['deadline'] =($_SESSION[$_SESSION['type_reservation']]['deadline'])??'';		
	$userinfo = $_SESSION['reservation_data'];
	$fullname =  $userinfo['first_name'].' '.$userinfo['last_name'];				
	$totalamount= $_SESSION['totalmoney'];

	if(isset($_SESSION['reservation_data']['promocode'])){
		$getPromocode = $Db->getone("SELECT * FROM ws_promocode WHERE active=1 AND code='".$_SESSION['reservation_data']['promocode']."' LIMIT 1");
		if($getPromocode){
			$promo_percents = $getPromocode['percents'];		
			$amountprice=$totalamount*$promo_percents/100;
	        $newamount=$totalamount-$amountprice;
	        $price=price_format($newamount);  
	        $promocode = $_SESSION['reservation_data']['promocode'];	        
		}else{
			$price=price_format($totalamount);
		}		
	}else{
		$price=price_format($totalamount);	
	}	

	//20%
	$amount_percent = number_format(((20 * $price) / 100),2);
	$currency=	$_SESSION['currency'];
   	

   	$pickup =$_SESSION[$_SESSION['type_reservation']]['pickup'];
   	$destination =($_SESSION[$_SESSION['type_reservation']]['destination'])??'';
   	if($destination){
   		$urldestination="%7C".urlencode($destination);	
   	}else{
   		$urldestination="";
   	}
   	
   	$urlpickup=urlencode($pickup);
   	$mapimage ="https://maps.googleapis.com/maps/api/staticmap?size=350x320&maptype=roadmap\
&markers=size:mid%7Ccolor:red%7C".$urlpickup.$urldestination."&key=".$GLOBALS['googleapi'];

?>
<!-- FORM SECTION -->
<section class="Contactinformation clearfix">
    <div class="container">
     	<div class="row">
	        <div class="col-lg-4 col-md-4 col-12">
	           <div class="mapView">
	           	<img src="<?= $mapimage?>"/>
	           </div>
	           <div class="mapAddresss clearfix">
	               <div class="form-group">
	                <h4>FROM:</h4>
	                <p><?php echo $pickup ?></p>
	               </div>
	               <?php  
	               if($destination){
	               	?>
	               		<div class="form-group">
		                <h4>TO:</h4>
		                <p><?php echo $destination ?></p>
		               </div>
	               	<?
	               }
	               ?>
	               <!-- <div class="form-group">
	                <h4>ON:</h4>
	                <p>25-08-2022 18:57<br>Distance: 22.2 km<br>Probable duration: 27 mins</p>
	               </div>
	               <a href="#" class="w-100 btn-edit">Edit Details</a> -->
	            </div>    
	        </div> 
	    	<div class="col-lg-8 col-md-8 col-12">
	          	<div class="SelectVehicle vehicleMode clearfix">
	              	<h2>Payment</h2>              
					<div class="paymentTotal" id="paymentTotal">
						Total Price: <span><?php echo $price.' '.$_SESSION['currency']; ?></span>
					</div>              
		            <div class="accordion" id="accordionExample">
				        <div class="card">        	
				            <div class="card-header" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true">     
				                <span class="title">Credit Card </span>
				                <span class="float-right"><img src="<?= $GLOBALS['weburl']; ?>images/card.png" alt=""/></span>
				            </div>
				            <div id="collapseOne" class="collapse show" data-parent="#accordionExample">
				            	<div class="card-body">
				            		<div class="row usercheck mb-4 radio-form">
										<div class="col-lg-3 col-md-4 col-6">
											<div class="custom-control custom-radio">
												<input type="radio" name="percent" data-value="100" value="100" id="percent" class="custom-control-input" checked="checked" autocomplete="off" />			
												<label class="custom-control-label" for="percent"> 100 %</label>
											  </div>
										</div>
										<div class="col-lg-3 col-md-4 col-6">
											<div class="custom-control custom-radio">			
												<input type="radio" class="custom-control-input" data-value='20' name="percent" value="20" id="percent1" autocomplete="off" />
												<label class="custom-control-label" for="percent1">20 %</label>
										  	</div>
										</div>
									</div>
									<form action="<?php echo PAYPAL_URL; ?>" method="post" id="form100">
						                <input type="hidden" name="business" value="<?= PAYPAL_ID; ?>">
						                <input type="hidden" name="cmd" value="_xclick">										
						                <input type="hidden" name="item_name" value="car book">
						                <input type="hidden" name="item_number" value="1">
						                <input type="hidden" name="notify_url" value="<?= PAYPAL_NOTIFY_URL ?>">
						                <input type="hidden" name="amount" value="<?= $price; ?>">
						                <input type="hidden" class="custom" id="form100custom" name="custom" value="">
						                <input type="hidden" name="currency_code" value="<?= $_SESSION['currency']; ?>">
										<input type="hidden" name="rm" value="2" />
						                <input type="hidden" name="return" value="<?= PAYPAL_RETURN_URL.'?payment=100' ?>">
						                <input type="hidden" name="cancel_return" value="<?= PAYPAL_CANCEL_URL.'?payment=100' ?>">
						            </form>                
						                
						            <form action="<?php echo PAYPAL_URL; ?>" method="post" id="form20" style="display:none">
						                <input type="hidden" name="business" value="<?= PAYPAL_ID; ?>">
						                <input type="hidden" name="cmd" value="_xclick">					
						                <input type="hidden" name="item_name" value="car book">
						                <input type="hidden" name="item_number" value="1">                    
						                <input type="hidden" name="notify_url" value="<?= PAYPAL_NOTIFY_URL ?>">
						                <input type="hidden" name="amount" value="<?= $amount_percent; ?>">
						                <input type="hidden" class="custom" id="form20custom"  name="custom" value="">
						                <input type="hidden" name="currency_code" value="<?=  $_SESSION['currency']; ?>">
										<input type="hidden" name="rm" value="2" />
						                <input type="hidden" name="return" value="<?=  PAYPAL_RETURN_URL.'?payment=20' ?>">
						                <input type="hidden" name="cancel_return" value="<?=  PAYPAL_CANCEL_URL.'?payment=20'?>">
						            </form>

				            		<div class="row">
				            			<div class="col-lg-6 col-md-6 col-12">
				                            <button type="submit" id="paypalbutton" class="btn-orange" >Pay With Paypal</button>
				                        </div>				            			
				                    	<div class="col-lg-6 col-md-6 col-12">
				                            <button type="button" id="checkout-button" class="btn-orange"><span >Pay with Card</span></button>	
				                        </div>
				                    </div>				                    
				                </div>			            	
				                <!-- <div class="card-body">
				                    <div class="row">
				                        <div class="col-lg-12 col-md-12 col-12 mb-4">
				                          <label>Card number</label>
				                            <input type="text" placeholder="1234 5678 9012 3456" class="form-control">
				                        </div>
				                        <div class="col-lg-6 col-md-6 col-12 mb-4">
				                          <label>Month/Year</label>
				                            <input type="text" placeholder="dd / mm" class="form-control">
				                        </div>
				                        <div class="col-lg-6 col-md-6 col-12 mb-4">
				                          <label>CVC / CVV</label>
				                            <input type="text" placeholder="3 digits" class="form-control">
				                        </div>
				                        <div class="col-lg-12 col-md-12 col-12 mb-4">
				                          <label>Name on card</label>
				                            <input type="text" placeholder="John Doe" class="form-control">
				                        </div>
				                        <div class="col-lg-12 col-md-12 col-12 mb-4">
				                           <div class="custom-control custom-checkbox">
				                                <input type="checkbox" class="custom-control-input" id="customCheck" name="example1">
				                                <label class="custom-control-label" for="customCheck">Save for my next payment</label>
				                          </div>
				                      	</div>
				                      <div class="col-lg-12 col-md-12 col-12">
				                            <button type="submit" class="btn-orange">Pay $80.00</button>
				                        </div>
				                    </div>				                    
				                </div> -->
				            </div>
				        </div>
				       <!--  <div class="card">        	
				            <div class="card-header collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">     
				                <span class="title">PayPal</span>
				                <span class="float-right"><img src="images/paypal.png" width="50" height="33" alt=""/></span>
				            </div>
				            <div id="collapseTwo" class="collapse" data-parent="#accordionExample">
				                <div class="card-body">
				                	<form action="<?php // echo PAYPAL_URL; ?>" method="post" id="form1">			            
							            <input type="hidden" name="business" value="<?php // echo PAYPAL_ID; ?>">
							            <input type="hidden" name="cmd" value="_xclick">
							            <input type="hidden" name="item_name" value="car book">
							            <input type="hidden" name="item_number" value="1">
							            <input type="hidden" name="notify_url" value="https://www.grandlanetransfer.com/paypal/ipn.php">
							            <input type="hidden" name="amount" value="<?php echo $price; ?>">
							            <input type="hidden" class="custom" name="custom" value="">
							            <input type="hidden" name="currency_code" value="<?php echo $_SESSION['currency']; ?>">
										<input type="hidden" name="rm" value="2" />			            
							            <input type="hidden" name="return" value="https://www.grandlanetransfer.com/paypal/success.php?payment=100">
							            <input type="hidden" name="cancel_return" value="https://www.grandlanetransfer.com/paypal/cancel.php">
							            <button type="submit" name="btnsubmit" id="form1submit" class="btn-orange" style="margin-top: 20px;">Pay With Paypal</button>
							        </form>                     
				                </div>
				            </div>
				        </div> -->
		            </div>
	         	</div> 	         
	     	</div>
        </div>
    </div>
</section>
    
    
	
<?php $this->insert('partials/footer') ?>    
<?php $this->push('scriptsbottom') ?>
    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>
    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>

    <script type="text/javascript">		   

	    var stripe = Stripe("<?=$GLOBALS['stripepublic'];?>");
	    var url ="<?= $GLOBALS['weburl'].'stripe/StripeRequest.php';?>";
	    $("input[name='percent']").change(function(){
	   		var percent = $(this).val();
	   		if(percent=='20'){
	   			$("#form20").show();
	   			$("#form100").hide();
	   			$("#paymentTotal").html('Total Price: <span><?php echo $amount_percent.' '.$_SESSION['currency']; ?></span>');
	   		}else{
	   			$("#form100").show();
	   			$("#form20").hide();
	   			$("#paymentTotal").html('Total Price: <span><?php echo $price.' '.$_SESSION['currency']; ?></span>');	
	   		}		    
		});	    

	    // Handle any errors returned from Checkout
		var handleResult = function(result) {
			loader_destroy();
			if (result.error) {
			    alert(result.message);
			}		  
		};

	    $("#paypalbutton").on('click',function(e){
	    	e.preventDefault();
	    	var value = $('input[name="percent"]:checked').val();
	    	var fd = new FormData;
            fd.append( 'type' , value);
            fd.append( 'paymenttype' , 'paypal' );
           loader();
	        $.ajax({
	            url: url,
	            type: 'POST',
	            data: fd,
	            cache: false,
	            contentType: false,
	            processData: false,
	        })
	        .done( function(data){	
	        	var error =false;            	            
	            try {                    
                    var data = JSON.parse( data );
                    if( data['type'] == 'ok' ) {
                    	$("#form"+value+'custom').val(data['orderid']+'_'+data['reservation_id'])
                        // $("#form"+value).submit();
                    }else{
                    	error =true;
                    	alert('Error While Payment.');
                    }
                } catch (e) {
                	error = true;
                    console.log( e );
                }; 
                if(error){
                	loader_destroy();
                }
	        });                	 	
	    });
	    		

	    $("#checkout-button").on('click',function(){
	    	loader();	    	
	    	var value = $('input[name="percent"]:checked').val();
	    	// $(this).prop('disabled', true);		    	
	    	fetch(url, {
		        method: "POST",
		        body: JSON.stringify({"type":value,'paymenttype':'stripe'})
	      	})
	        .then(function (response) {	  
	        	return response.json();	        	
	        })
	        .then(function (session) {
	        	if (session.id) {
			      return stripe.redirectToCheckout({
			        sessionId: session.id,
			      });
			    } else {
			      handleResult(session);
			    }	
	        });	        	        
	    });
	</script>

<?php $this->end() ?>


