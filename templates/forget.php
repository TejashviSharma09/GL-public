<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>
<?php $this->push('csshead') ?>
<link rel="shortcut icon" href="images/favicon.png" />
<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>
<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>
<?php $this->end() ?>
<?php $this->insert('partials/header') ?> 

<!--  Sign In  -->
<div class="signnwrap clearfix">
 <div class="container">
     <div class="row justify-content-center">
       <div class="col-lg-5 col-md-6 col-12">
          <div class="formSigns clearfix">
              <form id="forget-form">
                  <h1>Forget Password</h1>                  
                  <div class="form-group">
                      <label for="email"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU83']?></label>                    
                      <input id="email" class="form-control" name="email" type="text"/>
                  </div>                 
                  <div class="form-group">
                    <div class="row">
                      <div class="col-lg-6 col-md-6 col-12">
                        <div class="custom-control custom-radio">
                          <input type="radio" name="type" value="client" id="type" class="custom-control-input" checked="checked" />     
                          <label class="custom-control-label" for="type"> Client </label>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-12">
                        <div class="custom-control custom-radio">     
                          <input type="radio" class="custom-control-input" name="type" value="driver" id="type1" />
                          <label class="custom-control-label" for="type1">Driver</label>
                        </div>
                      </div>
                    </div>                     
                  </div>
                  <div class="form-group">
                      <label for="captcha">Captcha</label>       
                      <input class="form-control" type="text" name="captcha" id="captcha" placeholder="Captcha">
                      <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
                      <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                  </div>
                  <div class="form-group">
                      <button type="button" onclick="forgetUser(event)" class="btn-orange submit" > Forget </button>
                  </div>
              </form>              
           </div>
         </div>
     </div>    
    </div>    
</div>
<?php $this->push('afterscriptsbottom') ?>
<script type="text/javascript">
        function forgetUser(e) {   
          e.preventDefault();
          var fd = new FormData;
          var fields_required = new Array;
          $( '.required_field' ).removeClass( 'required_field' );
          var block_inpt = $( '#forget-form' );          
          var email = $.trim( $( block_inpt ).find('#email').val() );
          var captcha = $.trim($('#captcha').val());

          if (email == '') {
            alert('Email Field is Required');
            return false;
          }

          if ( email.length < 3 || email.length > 150 ) {
            $( block_inpt ).find( '#email' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#email' ) );
          }

          if( !isEmail( email ) ) {
            $( block_inpt ).find( '#email' ).addClass('is-invalid');
            fields_required.push( $( block_inpt ).find( '#email' ) );
          }
           

          if (captcha == '') {
            alert('captcha Field is Required');
            return false;
          }

          if( fields_required.length > 0 ) {
            allotment_required( fields_required , block_inpt );
            return false;
          }
          var type=$('input[name="type"]:checked').val();
          fd.append( 'task' , 'restorePass' );
          fd.append( 'email' , email );          
          fd.append( 'type' , type );
          fd.append( 'captcha' , captcha );
          ajaxSend( fd , function( callback ) {
              try{
                  var data = JSON.parse( callback );
                  

                  if (data['type'] === 'error'){
                    alert(data.text);
                    return;
                  }
                  show( data['text'] );
                  if (data['type'] === 'ok') {
                    setTimeout( function() {
                        location.reload()
                      }, 100);
                  } else {
                      loader_destroy();
                  }
              } catch (e) {
              }
              } , true );
        }

</script>
<?php $this->end() ?>

<?php $this->insert('partials/footer') ?>
<?php $this->push('scriptsbottom') ?>
<script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script> 
<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script> 
<?php $this->end() ?>
