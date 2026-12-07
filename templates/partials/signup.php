<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;



$country = $Db->getall("SELECT name FROM country ORDER BY id DESC");

$countrylist = '';

foreach($country as $cu){

	$countrylist.= '<option value="'.$cu['name'].'">'.$cu['name'].'</option>';  

}



?>

<!-- FORM SECTION -->

<section class="Contactinformation clearfix">

    <div class="container">

     <div class="row">       

		<div class="SelectVehicle clearfix">

			<form method="post" id="user_auth">

			  	<h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU132']?></h2>		 		  		 

			  	<div class="row">

			      <div class="col-lg-6 col-md-6 col-12 mb-5">

			       <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU133']?> <span class="star"> *</span></label>

			          <input class="form-control required" type="text" id="reg-email" name="email" required>

			      </div>

			      <div class="col-lg-6 col-md-6 col-12 mb-5">

			       <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU155']?> </label>

			          <input id="mobile" class="form-control" name="mobile" type="tel">

			      </div>

			  	</div>

			  

			  	<div class="row">

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU135']?><span class="star">*</span></label>

				          	<input class="form-control required" type="text" id="first_name" name="first_name" required>

				      	</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU136']?><span class="star"> *</span></label>

				          	<input class="form-control required" type="text" id="last_name" name="last_name" required>

				      	</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

			       			<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU137']?>:</label>

				        	<select class="form-control" name="gender" id="gender">

				            	<option value="men">Male</option>

				            	<option value="women">Female</option>			            	

				          	</select>  

			      		</div>

			      		<div class="col-lg-6 col-md-6 col-12 mb-5">

			       			<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU138']?>:</label>

			        		<select class="form-control" name="currency" id="currency">

			        		<?php                    

		                        foreach($GLOBALS['currency'] as $key=>$lang){

		                    ?>

		                    	<option value="<?= $key ?>"><?= $lang ?></option>

		                    <? } ?>  			            		

			          		</select>  

			      		</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU139']?></label>

				          	<input id="phone" class="form-control" name="phone" type="tel">

				      	</div>

				      	<!-- <div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label>Flight no. way there:</label>

				          	<input class="form-control" type="text">

			      		</div> -->

			  	</div>



			  	<div class="row">

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU140']?></label>

				          	<input class="form-control" type="text" id="street" name="street">

				      	</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU141']?> <span class="star"> *</span></label>

				          	<input class="form-control required" type="text" id="zip" name="zip" required>

				      	</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

				       		<label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU142']?> <span class="star"> *</span></label>

				          	<input id="city" name="city" class="form-control required" type="text" required>

				      	</div>

				      	<div class="col-lg-6 col-md-6 col-12 mb-5">

					    	<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU143']?> <span class="star"> *</span></label>

					    	<select class="form-control required" id="country" name="country" required>

								<?= $countrylist ?>

							</select>

						</div>				      

			  	</div>



			  	<div class="row">

				      <div class="col-lg-6 col-md-6 col-12 mb-5">

				       <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU144']?> <span class="star"> *</span></label>

				          <input class="form-control required" type="password" id="reg-password" name="password" required>

				      </div>

				      <div class="col-lg-6 col-md-6 col-12 mb-5">

				       <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU145']?> <span class="star"> *</span></label>

				          <input class="form-control required" id="reg-repassword" name="reg-repassword" type="password" required>

				      </div>			     

			  	</div>
			  	<div class="row">
			  		<div class="col-lg-6 col-md-6 col-12 mb-5">
                      <label for="captcha">Captcha</label>       
                      <input class="form-control required" type="text" name="captcha" id="captcha" placeholder="Captcha">
                      <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
                      <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                  	</div>
                 </div>

			  	<div class="row">		      	

			      	<!-- <div class="col-lg-12 col-md-12 col-12 mb-4">

			       		<label class="w-100"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_KOMMENTAR']?></label>

			        	<textarea class="form-control message" id="comment" name="comment"></textarea>

			      	</div> -->

			      

			       <div class="col-lg-12 col-md-12 col-12 mb-4">

			          	<div class="custom-control custom-checkbox">

					        <input type="checkbox" class="custom-control-input" id="customCheck1" name="example2" value="Y">

					        <label class="custom-control-label" for="customCheck1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU177']?> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU180']?></label>

				      	</div>

			      	</div>

			      	<div class="col-lg-12 col-md-12 col-12 mb-4 alert alert-danger collapse alert-dismissible" style="margin-top: 18px; display: none;">
		                 <span class="errorMessage" id="errorMessage"></span>
		            </div>

			       <div class="col-lg-12 col-md-12 col-12 mb-4">

			        	<button class="btn-orange text-center" type="button" onclick="saveUserData(event)">Sign Up</button>

			      </div>		      

			  	</div>

			</form>

		</div>         

     </div>

    </div>

</section>

<?php $layout->push('csshead') ?>

<link rel="stylesheet" type="text/css" href="<?php echo $GLOBALS['weburl']; ?>css/form.css" async="async" as="preload">

<?php $layout->end() ?>

<?php $layout->push('afterscriptsbottom') ?>

	<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script> 

	<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script> 	

	<script type="text/javascript">				

				function saveUserData(e) {	

					e.preventDefault();				

		            let error = false;

		            let form = $('#user_auth');	         	 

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



					if ($.trim($('#reg-password').val()) != $.trim($('#reg-repassword').val())) {

						error = $('#reg-password').addClass('is-invalid');

						error = $('#reg-repassword').addClass('is-invalid');

					}else{

						$('#reg-password').removeClass('is-invalid');

						$('#reg-repassword').removeClass('is-invalid');

					}



					if ($.trim(form.find('#customCheck1').val()) == '' || !isEmail($.trim(form.find('#reg-email').val())))

		                error = form.find('#reg-email').addClass('is-invalid');

		            if ($.trim(form.find('#captcha').val()) == '') {
		            	error = form.find('#captcha').addClass('is-invalid');
			            alert('captcha Field is Required');
			            return false;
			        }
					if (!error) {
	                 	let fd = new FormData(form[0]);
	                 	fd.append('task', 'saveUserData');
						fd.append( 'register', '1' );
						$(this).prop('disabled',true);
						ajaxSend(fd, function (callback) {
	                     try {
	                         let data = JSON.parse(callback);
	                         if (data['type'] === 'error'){
			                    alert(data.text);
			                    return;
			                 }
	                         // show( data['text'] );
	                         if (data['type'] === 'ok'){
	                         	setTimeout(function () {
	                                 window.location.href = data['link']
	                            }, 2500);
	                         }else if(data['type'] == 'error'){
						    	if(data['type']=='error'){
			                        $("#errorMessage").text(data['text']);
			                        $('.alert').alert().show();
		                      	}
		                      	loader_destroy();
						       show( data['text'] ); 
						    }                            
	                     } catch (e) {
	                     };	                         
	                 	}, true );
	             	}
		        }
	</script>

<?php $layout->end() ?>