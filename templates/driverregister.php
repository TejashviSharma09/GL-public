<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;
$this->layout('layouts/signup', ['title' => 'User Profile']) ?>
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
<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/form.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<?

$country = $Db->getall("SELECT name FROM country ORDER BY id DESC");
$countrylist = '';
foreach($country as $cu){
	$countrylist.= '<option value="'.$cu['name'].'">'.$cu['name'].'</option>';  
}

?>
<!-- HEROAREA  -->
<section class="inner-banner clearfix" style="background: url(<?php echo $GLOBALS['weburl'] ?>images/aboutbg.png) center top no-repeat; background-size: cover;">
    <div class="container">
      <h1><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU148']?></h1>
    </div>
</section>


<!-- Registration -->
<section class="driverregister clearfix">
	<form action="#" method="post" id="driver_form" class="fill_form">
		<div class="container">
			<h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU149']?></h2>
			<div class="row usercheck mb-4 radio-form">
			 <div class="col-lg-1 col-md-4 col-6">
				<div class="custom-control custom-radio">
					<input type="radio" name="solutation" value="men" id="solutation-1" class="custom-control-input" />			
					<label class="custom-control-label" for="solutation-1"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU150']?></label>
				  </div>
				</div>
				<div class="col-lg-3 col-md-4 col-6">
				<div class="custom-control custom-radio">			
					<input type="radio" class="custom-control-input" name="solutation" value="women" id="solutation-2" />
					<label class="custom-control-label" for="solutation-2"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU151']?></label>
				  </div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="first-Name"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU152']?> *</label>
				    <input id="first-Name" name="first_name" class="form-control" type="text" />
				</div>
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="last-Name"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU153']?> *</label>
					<input id="last-Name" name="last_name" class="form-control" type="text" />
				</div>
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="phone"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU154']?> *</label>
					<input id="phone" name="phone" class="form-control" type="text" onkeypress='return isNumberKey(event)'/>
				</div>
				
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="mobile-phone"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU155']?> *</label>
					<input id="mobile-phone" name="mobile_phone" class="form-control" type="text" onkeypress='return isNumberKey(event)'/>
				</div>
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="currency"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU156']?> *</label>
					<input id="currency" name="currency" class="form-control" type="text" />
				</div>
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="office-numb"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU157']?> *</label>
					<input id="office-numb" name="office_numb" class="form-control" type="text" onkeypress="return isNumberKey(event)"/>
				</div>
				
				<div class="col-lg-12 col-md-12 col-12 form-group">
				    <label for="email"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU158']?> *</label>
					<input id="email" name="email" class="form-control" type="email" />
				</div>
				
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="street"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU159']?> *</label>
					<input id="street" name="street" class="form-control" type="text" />
				</div>
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="city"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU160']?> *</label>
					<input id="city" name="city" class="form-control" type="text" />
				</div>
				<div class="col-lg-4 col-md-4 col-12 form-group">
				    <label for="country"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU161']?> *</label>
						<select class="form-control" id="country" name="country">
							<?= $countrylist ?>
						</select>
				</div>
			</div>		
			
			<h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU162']?></h3>
			<div class="mb-5">

				 <div class="custom-control custom-checkbox">				 	
				 	<input type="checkbox" id="is_company" class="custom-control-input"/>
						<!-- <input type="checkbox" class="custom-control-input" id="company" name="company" value="Y"> -->
						<label class="custom-control-label" for="is_company"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU163']?></label>
				  </div>
				  <div class="col-lg-4 col-md-4 col-12 form-group hidden">
				    <label for="company"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COMPANY']?></label>
						<input id="company" name="company" class="form-control" type="text" />
					</div>
			</div>
			<h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU164']?></h3>
			<div class="mb-5">
			 <div class="custom-control custom-checkbox">
			 	<input type="checkbox" id="wat_system" name="wat_system" class="hidden custom-control-input">
				<label class="custom-control-label" for="wat_system"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU165']?></label>
			  </div>
			</div>
			
			<div class="row wat-system">
				<div class="col-lg-6 col-md-6 col-12 form-group">
				    <label for="wap"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU166']?></label>
					<input id="wap" name="wap" class="form-control" type="text" />
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group">
				    <label for="bank-acc"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU167']?></label>
					<input id="bank-acc" name="bank_acc" class="form-control" type="text" />
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group">
				    <label for="bank-name"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU168']?></label>
					<input id="bank-name" name="bank_name" class="form-control" type="text" />
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group">
				    <label for="bank-own"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU169']?></label>
					<input id="bank-own" name="bank_own" class="form-control" type="text" />
				</div>
			</div>
			<h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU170']?></h3>
			<div class="row attaching required">
				<div class="col-lg-6 col-md-6 col-12 form-group mb-5">
				    <label for="pass"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU171']?> *</label>
					<input id="pass" name="password" autocomplete="new-password" class="form-control" type="password"  />
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group mb-5">
				    <label for="pass-conf"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU172']?> *</label>
					<input id="pass-conf"  class="form-control" type="password" />
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group mb-4">
				    <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU173']?></label>
					<div class="custom-file attach-item">
						<input type="file" name="driver" id="file_1" class="custom-file-input" />
					  <label class="custom-file-label" for="file_1">Custom file upload</label>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group mb-4">
				    <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU174']?></label>
					<div class="custom-file attach-item">
						<input type="file" name="license" id="file_2" class="custom-file-input" />
					  <label class="custom-file-label" for="file_2">Custom file upload</label>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group mb-4">
				    <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU175']?></label>
					<div class="custom-file attach-item">
						<input type="file" name="driver_id" id="file_3" class="custom-file-input" />
					  <label class="custom-file-label" for="file_3">Custom file upload</label>
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-12 form-group mb-4">
				    <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU176']?></label>
					<div class="custom-file attach-item">
						<input type="file" name="car_registration" id="file_4" class="custom-file-input" />
					  <label class="custom-file-label" for="file_4">Custom file upload</label>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-6 col-md-6 col-12 form-group mb-4">
                  <label for="captcha">Captcha</label>       
                  <input class="form-control required" type="text" name="captcha" id="captcha" placeholder="Captcha">
                  <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
                  <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                </div>
			</div>
			<div class="mb-4">
			 <div class="custom-control custom-checkbox">
			 	<input type="checkbox" id="agree" class="hidden custom-control-input">
				<label class="custom-control-label" for="agree">I accept <a href="#">Terms and Conditions</a> *</label>
			  </div>
			</div>
			<div class="alert alert-danger collapse alert-dismissible" style="margin-top: 18px; display: none;">
                 <span class="errorMessage" id="errorMessage"></span>
            </div>
			<div class="mb-1">
			 <button type="submit" class="btn-orange" onclick="regUser(event)"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU178']?></button>
			</div>
			
		</div>
	</form>
</section>
	
	
	

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>

<script type="text/javascript">
		var close__btn = '<?=$GLOBALS['ar_define_langterms']['MSG_ALL_CLOSE']?>';
			$(document).ready(function(){
				$('#is_company').click(function () {
					if ($(this).is(':checked')) {
						$('#company').parents('.hidden').addClass('required show');
						$('#company').parents('.hidden').removeClass('hidden');
					} else {
						$('#company').parents('.show').addClass('hidden');
						$('#company').parents('.show').removeClass('required show');
					}
				});
				$('#wat_system').click(function () {
					if ($(this).is(':checked')) {
						$('.wat-system > div').addClass('required');
					} else {
						$('.wat-system > div').removeClass('required');
					}
				});
				$('input[type=file]').on('change', function () {
					if ($(this)[0].files.length > 0) {
						$('.file-label[for='+$(this).attr('id')+']').css('color', 'black');
						uploadPhoto($(this));
						$('.custom-file-label[for='+$(this).attr('id')+']').parents('.attach-item').find('[data-delete=true]').hide(500, function () {
							$('.custom-file-label[for='+$(this).attr('id')+']').parents('.attach-item').find('[data-delete=true]').remove();
						});
					}
				});
			});

			function regUser(event) {
				event.preventDefault();
				let error = false;
				$('#driver_form').find('.required input:not([type=radio])').not('[type=file]').not('[type=checkbox]').each(function () {
					if ($.trim($(this).val()) == ''){
						error = accent($(this));
                         alert('Please Fill All Required Fields');
                         return false;
					}
				});
				$('.attaching').find('input[type=file]').each(function () {
					if ($(this)[0].files.length == 0) {
						error = accent($(this));
						$('.custom-file-label[for='+$(this).attr('id')+']').css('color', '#FF0000');
					}
				});
				if ($.trim($('#email').val()) == '') {
					error = accent($('email'));
                    alert('Email Field is Required');
                    return false;
				}
				if(!isEmail($('#email').val()))
				{
				    alert('This is Not a Valid Email Id');
				    return false;
				}
				if ($.trim($('#pass').val()) == '') {
				    alert('Password Field Required');
                    return false;
				}
				    if($.trim($('#pass-conf').val()) == '')
				    {
				      alert('Confirm Password Field Required');
                    return false;
				    }
					if ($.trim($('#pass').val()) != $.trim($('#pass-conf').val())) {
						error = accent($('#pass, #pass-conf'));
                        alert('Password And Confirm Password Does Not Match');
                        return false;
					}
				if (!$('.radio-form').find('input[type=radio]').is(':checked')) {
					// show('<?=$GLOBALS['ar_define_langterms']['MSG_ALL_SOLUTATION']?> ');
					error = true;
                    alert('Please Fill Gender');
                    return false;
				}
				if (!$('#agree').is(':checked')) {
	            	error = accent($('#agree'));
	            	// show('<?=$GLOBALS['ar_define_langterms']['MSG_ALL_AGREE_WITH_CONDITIONS']?>');
                    alert('Please agree our Terms and Conditions');
                    return false;
	            }

	            if ($.trim($('#captcha').val()) == '') {
	            	error = accent($('captcha'));
		            alert('captcha Field is Required');
		            return false;
		        }
				if (!error) {
					let fd = new FormData($('#driver_form')[0]);
					fd.append('task', 'regUser');
					fd.append('type', 'driver');
					ajaxSend(fd, function (callback) {
						try{
						    let data = JSON.parse(callback);
						    if (data['type'] == 'ok'){
						        setTimeout(function () {
						        	location.href = data['link']
						        }, 500);
						    }else if(data['type'] == 'error'){
						    	if(data['type']=='error'){
			                        $("#errorMessage").text(data['text']);
			                        $('.alert').alert().show();
		                      	}
		                      	loader_destroy();
						       show( data['text'] ); 
						    }
                        } catch (e) {
                        }
					}, true);
				}
			}

			function uploadPhoto(elem, callback) {
				var files = elem[0].files;
		        for (var i = 0, f; i< files.length; i++) {
		        	var f = files[i];
		        	var attachment =false;
		            if (f.type.match('image.*')){
		            	attachment= true;
		            	var reader = new FileReader();
			            reader.onload = function (e) {
			                $('.custom-file-label[for='+elem.attr('id')+']').parents('.attach-item').append('<img src="'+e.target.result+'" class="img-uploaded" data-delete=true >');
			            }
			            reader.readAsDataURL(f);
		            }
		            if (f.type.match('application/pdf')){
		            	attachment= false;
		            	var reader = new FileReader();
		            	reader.onload = function (e){
		            		console.log(e);
			                $('.custom-file-label[for='+elem.attr('id')+']').parents('.attach-item').append(f.name);
			            }
			            reader.readAsDataURL(f);
		            }
		            if(!attachment){
		            	continue;
		            }
		        }
			}

</script>
<?php $this->end() ?>
