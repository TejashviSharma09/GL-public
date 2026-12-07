<!--  Sign In  -->

<div class="signnwrap clearfix">

 <div class="container">

     <div class="row justify-content-center">

       <div class="col-lg-5 col-md-6 col-12">

          <div class="formSigns clearfix">
              <?php 
              if($type != 'driver'){ ?>
                
                <?php 
                // continue as guest $$$$$ 
                if( $GLOBALS['loginAllow'] == false && isset($_SESSION['select_car']) ){ 
                  ?> 
                  
                  <div class="guest-checkout-form-wrap">
                    <form id="guest-checkout-form" >
  
                      <div class="">
                          <button type="button" onclick="guestUserHandler(event)" class="btn-orange submit" >
                            <?php
                            // echo $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU87']; 
                            echo 'Continue as a Guest';
                            ?>
                          </button>
                      </div>
                    </form>
                  </div>

                  <?php // ajax call with guestUserHandler to update $_SESSION['reservation_data']['guest_checkout'] $$$$$ ?>
                  
                  <div class="orview text-center">
                    <span>or</span>
                  </div>

                  <?php 
                } ?>

                
                <div class="signgmail text-center" style="margin: 5px 0px">
                  <a href="<?= filter_var($auth, FILTER_SANITIZE_URL) ?>" style="display: block;padding: 12px;">
                    <svg version="1.1" id="fi_300221" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;margin-right: 10px;width: 23px;vertical-align: -5px;text-align: center;" xml:space="preserve" >
                        <path style="fill:#167EE6;" d="M492.668,211.489l-208.84-0.01c-9.222,0-16.697,7.474-16.697,16.696v66.715
                          c0,9.22,7.475,16.696,16.696,16.696h117.606c-12.878,33.421-36.914,61.41-67.58,79.194L384,477.589
                          c80.442-46.523,128-128.152,128-219.53c0-13.011-0.959-22.312-2.877-32.785C507.665,217.317,500.757,211.489,492.668,211.489z"></path>
                        <path style="fill:#12B347;" d="M256,411.826c-57.554,0-107.798-31.446-134.783-77.979l-86.806,50.034
                          C78.586,460.443,161.34,512,256,512c46.437,0,90.254-12.503,128-34.292v-0.119l-50.147-86.81
                          C310.915,404.083,284.371,411.826,256,411.826z"></path>
                        <path style="fill:#0F993E;" d="M384,477.708v-0.119l-50.147-86.81c-22.938,13.303-49.48,21.047-77.853,21.047V512
                          C302.437,512,346.256,499.497,384,477.708z"></path>
                        <path style="fill:#FFD500;" d="M100.174,256c0-28.369,7.742-54.91,21.043-77.847l-86.806-50.034C12.502,165.746,0,209.444,0,256
                          s12.502,90.254,34.411,127.881l86.806-50.034C107.916,310.91,100.174,284.369,100.174,256z"></path>
                        <path style="fill:#FF4B26;" d="M256,100.174c37.531,0,72.005,13.336,98.932,35.519c6.643,5.472,16.298,5.077,22.383-1.008
                          l47.27-47.27c6.904-6.904,6.412-18.205-0.963-24.603C378.507,23.673,319.807,0,256,0C161.34,0,78.586,51.557,34.411,128.119
                          l86.806,50.034C148.202,131.62,198.446,100.174,256,100.174z"></path>
                        <path style="fill:#D93F21;" d="M354.932,135.693c6.643,5.472,16.299,5.077,22.383-1.008l47.27-47.27
                          c6.903-6.904,6.411-18.205-0.963-24.603C378.507,23.672,319.807,0,256,0v100.174C293.53,100.174,328.005,113.51,354.932,135.693z"></path>
                    </svg> 
                    Continue with Google
                  </a>
                </div>

                <div class="orview text-center">
                  <span>or</span>
                </div>

                <?php 
              } ?>

              <form id="auth-form">
                  <div class="alert alert-danger collapse alert-dismissible" style="margin-top: 18px; display: none;">
                      <!-- <a href="#" class="close" data-dismiss="alert" aria-label="close" title="close">×</a> -->
                       <span class="errorMessage" id="errorMessage"></span>
                  </div>

                  <input type="radio" name="type" value="<?= $type ?>" id="type" class="custom-control-input" checked="checked" /> 

                  <h1><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU81']?></h1>

                  <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU82']?></p>

                  <div class="form-group">

                      <label for="email"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU83']?></label>                    

                      <input id="email" class="form-control" name="email" type="text"/>

                  </div>

                  <div class="form-group">

                      <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU84']?></label>                    

                      <input id="password" name="password" type="password" class="form-control" />

                  </div>                  

                  
                  <div class="form-group">
                      <label for="captcha">Captcha</label>       
                      <input class="form-control" type="text" name="captcha" id="captcha" placeholder="Captcha">
                      <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
                      <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                 </div>
                  <!-- <div class="form-group">

                    <div class="row">

                      <div class="col-lg-6 col-md-6 col-12">

                        <div class="custom-control custom-radio">

                          <input type="radio" name="type" value="client" id="type" class="custom-control-input" checked="checked" />     

                          <label class="custom-control-label" for="type"> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU85']?></label>

                        </div>

                      </div>

                      <div class="col-lg-6 col-md-6 col-12">

                        <div class="custom-control custom-radio">     

                          <input type="radio" class="custom-control-input" name="type" value="driver" id="type1" />

                          <label class="custom-control-label" for="type1"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU86']?></label>

                        </div>

                      </div>

                    </div>                     

                  </div> -->

                  <div class="form-group">

                      <button type="button" onclick="authUser(event)" class="btn-orange submit" > <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU87']?> </button>                      

                  </div>

              </form>

              <div class="forget mb-3">

                <a href="<?= $GLOBALS['defaultLinks']['forget'] ?>">Forget password.</a>

              </div>



              <div class="forget mb-3">

                <?= $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU88'].' -' ?>

              <!-- </div> -->

			  

      			  <!-- <div class="row"> -->

      				 

                <?php 

                  if($type == 'driver'){ 

                ?>

      				  <!-- <div class="col-lg-6 col-md-6 col-12">  -->

                  <a style="cursor: pointer" href="<?= $GLOBALS['defaultLinks']['driverregister'] ?>" ><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU90']?></a> 

                <!-- </div> -->

                <?php }else{ ?>

                   <!-- <div class="col-lg-6 col-md-6 col-12"> -->

                      <a style="cursor: pointer" href="<?= $GLOBALS['defaultLinks']['signup'] ?>" ><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU89']?></a>

                    <!-- </div> -->

                <?php } ?>

      			  </div>			  

              </br>              

              <!-- <span class="forget"> 

                <a style="cursor: pointer" > 

                  <?php //$GLOBALS['ar_define_langterms']['MSG_ALL_PASSWORT_VERGESSEN']?>

                </a>

              </span> -->

           </div>

         </div>

     </div>    

    </div>    

</div>

<?php $layout->push('afterscriptsbottom') ?>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script> 

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script> 

<script type="text/javascript">

      function guestUserHandler(e) {
            e.preventDefault();

            let fd = new FormData();
            fd.append('task', 'guestUserHandler');

            loader();

            ajaxSend(fd, function(callback) {
                try {
                    var data = JSON.parse(callback);

                    console.log('AJAX response:', data);

                    if (data.type === 'ok' && data.link) {

                        setTimeout(function() {
                            location.reload();
                        }, 100);

                        // OR, if you actually want to go to the returned URL:
                        // window.location.href = data.link;

                    } else {

                        if (data.type === 'error') {
                            $("#errorMessage").text(data.text);
                            $('.alert').alert().show();
                        }

                        loader_destroy();
                    }

                } catch (e) {
    console.error(e);
}
            }, true);
        }

        function authUser(e) {   

          // alert("sdf");

          e.preventDefault();

          var fd = new FormData;

          var fields_required = new Array;

          $( '.required_field' ).removeClass( 'required_field' );

          var block_inpt = $( '#auth-form' );          

          var email = $.trim( $( block_inpt ).find('#email').val() );

          var password = $.trim( $( block_inpt ).find('#password').val() );          
          var captcha  = $.trim( $( block_inpt ).find('#captcha').val()  );
          

          if ( email.length < 3 || email.length > 150 ) {

            $( block_inpt ).find( '#email' ).addClass('is-invalid');

            fields_required.push( $( block_inpt ).find( '#email' ) );

          }



          if( !isEmail( email ) ) {

            $( block_inpt ).find( '#email' ).addClass('is-invalid');

            fields_required.push( $( block_inpt ).find( '#email' ) );

          }

              

          if ( password.length < 3 || password.length > 150 ) {

            $( block_inpt ).find( '#password' ).addClass('is-invalid');

            fields_required.push( $( block_inpt ).find( '#password' ) );

          }

          if (captcha == '') {
                fields_required.push( $( block_inpt ).find( '#captcha' ) );
          }


          if( fields_required.length > 0 ) {

            allotment_required( fields_required , block_inpt );

            return false;

          }

          // var type=$('input[name="type"]:checked').val();

          var type=$('#type').val();

          fd.append( 'task' , 'authUser' );

          fd.append( 'email' , email );
          fd.append( 'captcha' , captcha );

          fd.append( 'password' , password );

          fd.append( 'type' , type );

          ajaxSend( fd , function( callback ) {

              try{

                  var data = JSON.parse( callback );

                  // console.log(data)

                  // show( data['text'] );

                  if (data['type'] === 'ok') {

                    // alert("sdf");

                    setTimeout( function() {

                        location.reload()

                      }, 100);

                  } else {
                      if(data['type']=='error'){
                        $("#errorMessage").text(data['text']);
                        $('.alert').alert().show();
                      }
                      loader_destroy();
                  }

              } catch (e) {

              }

              } , true );

        }



</script>

<?php $layout->end() ?>