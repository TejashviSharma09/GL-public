<?php
	// print_r($user);die;
	global $Db;
	$Elem = array();
	if( $GLOBALS['loginAllow'] && $_SESSION['user']['id'] > 0 ) {
		$Elem = $Db->getone("SELECT * FROM ws_clients WHERE id = '". $_SESSION['user']['id'] ."' LIMIT 1");
	}
	if( $_SESSION['select_car'] > 0 ) {
		$Elem_car = $Db->getone("SELECT capacity,luggage FROM ws_cars WHERE id = '". $_SESSION['select_car'] ."' LIMIT 1 "); 
	}	

	$layout->insert('partials/bookingheader',['Bookingsignup'=>true]);
?>

<?
$country = $Db->getall("SELECT name FROM country ORDER BY id DESC");
$countrylist = '';
foreach($country as $cu){
	$selected = ((isset($user["country"]) && strtolower($user["country"])==strtolower($cu["name"]))?' selected="selected"':"");
	$countrylist.= '<option value="'.$cu['name'].'"'.$selected.'>'.$cu['name'].'</option>';  
}

?>
<!-- FORM SECTION -->
<section class="Contactinformation clearfix">
    <div class="container">
     <div class="row">       
		<div class="SelectVehicle clearfix">			
			<form id="bookingadditional" method="post">
			  	<h2>Booking Information</h2>		 		  		 
			  	<div class="row">
			      <div class="col-lg-6 col-md-6 col-12 mb-5">
			       <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EMAIL']?> <span class="star"> *</span></label>
			          <input class="form-control required" type="text" id="reg-email" name="email" value="<?= (isset($user['email']))?$user['email']:'' ?>" required>
			      </div>			      
			      <div class="col-lg-6 col-md-6 col-12 mb-5">
			       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FIRST_NAME']?><span class="star">*</span></label>
			          	<input class="form-control required" type="text" id="first_name" name="first_name" value="<?= (isset($user['email']))?$user['first_name']:'' ?>" required>
			      	</div>
			  	</div>
			  
			  	<div class="row">
				      	
				      	<div class="col-lg-6 col-md-6 col-12 mb-5">
				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_LAST_NAME']?><span class="star"> *</span></label>
				          	<input class="form-control required" type="text" id="last_name" name="last_name" value="<?= (isset($user['email']))?$user['last_name']:'' ?>" required>
				      	</div>				      			      	
				      	<div class="col-lg-6 col-md-6 col-12 mb-5">
				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PHONE']?></label>
				          	<input id="phone" class="form-control" name="phone" value="<?= (isset($user['phone']))?$user['phone']:'' ?>" type="tel">
				      	</div>				     
			  	</div>

			  	<div class="row">
				      	<div class="col-lg-6 col-md-6 col-12 mb-5">
				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_STREET_38_NR']?></label>
				          	<input class="form-control" type="text" id="street" value="<?= (isset($user['street']))?$user['street']:'' ?>" name="street">
				      	</div>
				      	<div class="col-lg-6 col-md-6 col-12 mb-5">
				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_ZIP']?> <span class="star"> *</span></label>
				          	<input class="form-control required" type="text" value="<?= (isset($user['zip']))?$user['zip']:'' ?>" id="zip" name="zip" required>
				      	</div>
				      	<div class="col-lg-6 col-md-6 col-12 mb-5">
				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CITY']?> <span class="star"> *</span></label>
				          	<input id="city" name="city" value="<?= (isset($user['city']))?$user['city']:'' ?>" class="form-control required" type="text" required>
				      	</div>
				      	<div class="col-lg-6 col-md-6 col-12 mb-5">
				      		<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COUNTRY']?> <span class="star"> *</span></label>
					    	<select class="form-control required" id="country" name="country" required>
								<?= $countrylist ?>
							</select>			       			
			      		</div>				      	
			  	</div>			  			  	

			  	<h2>Additional Information</h2>		

			  	<div class="row">									   
				    <!-- <div class="form-group">
				    	<h3> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_BRAUCHEN_SIE_EIN_KINDERZATS']?> </h3>
						<img src="<?= $GLOBALS['weburl'] ?>images/chair.png" />
				        <ul>
				            <li>
				              <span>
				                 <input checked="" class="form-control" name="child_seat" id="item-1" type="radio" value="N">
				                 <label for="item-1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_NEIN']?></label>
				              </span>
				            </li>
				            <li>
				              <span>
				                 <input checked="" class="form-control" name="child_seat" id="item-2" type="radio" value="Y">
				                 <label for="item-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_JA']?></label>
				              </span>
				            </li>
				        </ul>
				    </div> -->
				    								
				</div> 		  		 
			  	<div class="row">
			  		<div class="col-lg-12 col-md-12 col-12 mb-4">
			       		<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_KOMMENTAR']?></label>
			        	<textarea class="form-control message" id="comment" name="comment"></textarea>
			      	</div>			      					
				    <div class="col-lg-6 col-md-6 col-12 mb-5">
			       	  <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FLUGNUMMER']?> </label>
			          <input class="form-control" type="text" id="run-number" name="run_number" >
			      	</div>			      	
		      		<div class="col-lg-6 col-md-6 col-12 mb-5">
		       			<label class="w-100">Seat:</label>
		       			<select name="seat_amount" id="seat_amount" class="form-control">
							<option hidden selected value="0"></option>
							<?
								if(isset($Elem_car['capacity']) && !empty($Elem_car['capacity'])){
									$seatamount=$Elem_car['capacity'];
								}else{
									$seatamount=9;
								}
								for($i=1;$i<=$seatamount;$i++){
							?>
									<option value="<?=$i?>"><?=$i?></option>
							<? } ?>													
						</select>			        	
		      		</div>
		      		<div class="col-lg-6 col-md-6 col-12 mb-5">
		       			<label class="w-100">Bags:</label>
		       			<select name="bags_amount" id="bags_amount" class="form-control">
								<option hidden selected value="0"></option>
							<?
							if(isset($Elem_car['luggage']) && !empty($Elem_car['luggage'])){
								$amount=$Elem_car['luggage'];
							}else{
								$amount=20;
							}
							for($i=1;$i<=$amount;$i++){?>
								<option value="<?=$i?>"><?=$i?></option>
							<?}?>
						</select>			        	
		      		</div>
		      		<div class="col-lg-6 col-md-6 col-12 mb-5 ">
		      			<label class="w-100">Promo Code:</label>
		      			<input id="promocode" name="promocode" class="form-control" type="text" />						
		      			<button style="margin-top:10px;" type="button" onclick="checkPromocode()" class="btn-orange text-center"> Check Promocode </button>						
					</div>
		      		<div class="col-lg-12 col-md-12 col-12 mb-4">
			        	<button class="btn-orange text-center" type="button" onclick="saveBookingData(event)">Submit</button>
			    	</div>				           
				</div>
			</forms>	  	
		</div>         
     </div>
    </div>
</section>

<?php $layout->push('csshead') ?>
<link rel="stylesheet" type="text/css" href="<?php echo $GLOBALS['weburl']; ?>css/form.css" rel="stylesheet preload" async="async" as="preload">
<?php $layout->end() ?>
<?php $layout->push('afterscriptsbottom') ?>
	<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script> 
	<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script> 	
	<script type="text/javascript">				
				function saveBookingData(e) {	
					e.preventDefault();				
		            let error = false;
		            let form = $('#bookingadditional');	         	 
		            form.find('input.required:not([type=checkbox])').each(function () {
		            	console.log($(this));		            	
		                if ($.trim($(this).val()) === '' || $.trim($(this).val()).length < 3)
		                    error = $(this).addClass('is-invalid');
		                else
		                	$(this).removeClass('is-invalid');
		            });

		            if ($.trim(form.find('#reg-email').val()) == '' || !isEmail($.trim(form.find('#reg-email').val())))
		                error = form.find('#reg-email').addClass('is-invalid');
		            else
		            	form.find('#reg-email').removeClass('is-invalid');

					if (!error) {
	                 	let fd = new FormData(form[0]);
	                 	fd.append('task', 'Bookingsignup');						
						$(this).prop('disabled',true);
						ajaxSend(fd, function (callback) {
	                     try {
	                         let data = JSON.parse(callback);
	                         show( data['text'] );
	                         if (data['type'] === 'ok'){
	                         	setTimeout(function () {
	                                 window.location.href = data['link']
	                            }, 2500);
	                         }else{

	                         }	                            
	                     } catch (e) {
	                     };	                         
	                 	}, true );
	             	}
		        }
		        function checkPromocode(){	            
		         	var code = $('#promocode').val();
		         	if(code==''){
		         	    alert('promocode required');
		         	    return false;
		         	}
		            var data = new FormData();
		            data.append('task','checkPromocode');
		            data.append('code',code);
		            ajaxSend(data,function(callback){
		            	show(callback);
		            },true)
		        }
	</script>
<?php $layout->end() ?>