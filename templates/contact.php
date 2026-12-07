<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end();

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

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 





<!-- HEROAREA  -->

<section class="inner-banner clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/contactbg.png) center top no-repeat; background-size: cover;">

    <div class="container">

      <h1><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU116']?></h1>

    </div>

</section>  





<div class="contactwap clearfix">

    <div class="container">

        

        <div class="contactb clearfix">

            <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU117']?></h2>

            <p class="mb-4"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU118']?></p>

            <div class="row">

                <div class="col-lg-4 col-md-4 col-12">

                  <img src="<?= $GLOBALS['weburl']; ?>images/location.png" alt="Location"/>

                 <p>
    <a href="https://share.google/SW8eGLjACKt4CeaUn" target="_blank" rel="noopener">Ackerstrasse 23, Kloten <br>Switzerland 8302</a></p>

              </div>

               <div class="col-lg-4 col-md-4 col-12">

                  <img src="<?= $GLOBALS['weburl']; ?>images/call.png" alt="Call Us"/>

                 <p><strong>Phone:</strong> <a href="tel:+41788285835">+41 78 828 58 35</a> </p>

              </div> 

              <div class="col-lg-4 col-md-4 col-12">

                  <img src="<?= $GLOBALS['weburl']; ?>images/mail.png" alt="Mail Us"/>

                 <p><strong>Email:</strong> <a href="mailto:info@grandlanetransfer.com">info@grandlanetransfer.com</a></p>

              </div>     

                

            </div>

        </div>

        

        <div class="contactform clearfix">

            <form id="contactingenquiry" method="post">

                <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU119']?><br><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU120']?></h2>            

                <div class="row">

                    <div class="col-lg-4 col-md-4 col-12 mb-4">

                        <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU121']?></label>

                        <input class="form-control" type="text" name="name" id="nameenquiry">

                    </div>

                    <div class="col-lg-4 col-md-4 col-12 mb-4">

                        <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU122']?></label>

                        <input class="form-control" type="text" name="email" id="emailenquiry">

                    </div>

                    <div class="col-lg-4 col-md-4 col-12 mb-4">

                        <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU123']?></label>

                        <input class="form-control" type="text" name="phone" id="phoneenquiry">

                    </div>

                    <div class="col-lg-12 col-md-12 col-12 mb-4">

                      <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU124']?></label>

                        <textarea class="form-control message" name="message" id="messageenquiry"></textarea>

                    </div>
                    <div class="col-lg-4 col-md-4 col-12 mb-4">
                        <label>Image Captcha    </label>
                        <input class="form-control" type="text" name="captcha" id="captcha">
                        
                        <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php">
                        <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload Captcha</a>
                    </div>
                    <div class="col-lg-12 col-md-12 col-12 mb-4">

                     <button type="submit" onclick="saveEnquiry(event)" class="btn-orange"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU125']?></button>

                    </div>

                </div>

            </form>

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

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js" as="script"></script> 

  <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>  



  <script type="text/javascript">

    function saveEnquiry(e) {

        e.preventDefault();

        let error = false;

        let form = $('#contactingenquiry');

        if ($.trim($('#nameenquiry').val()) == '') {

            alert('Name Field is Required');

            return false;

        }





        if ($.trim(form.find('#emailenquiry').val()) == '' || !isEmail($.trim(form.find('#emailenquiry').val()))){

            alert('Valid Email Field is Required');

            return false;

        }



        if ($.trim($('#phoneenquiry').val()) == '') {

          alert('phone Field is Required');

          return false;

        }  

        if ($.trim($('#captcha').val()) == '') {

          alert('captcha Field is Required');

          return false;

        }      





        if (!error) {

            let fd = new FormData(form[0]);

            fd.append('task', 'contact-us');

            ajaxSend(fd, function (callback) {

                try {

                 let data = JSON.parse(callback);

                 if (data['type'] === 'error'){

                    alert(data.text);
                    return;

                 }else if (data['type'] === 'ok')                     

                    alert('Thank You For Contacting Us!');

                    document.getElementById('nameenquiry').value = '';

                    document.getElementById('emailenquiry').value = '';

                    document.getElementById('phoneenquiry').value = '';

                    document.getElementById('messageenquiry').value = '';

                    document.getElementById('captcha').value = '';

                } catch (e) {

                };

            }, true);

        }      

    }

  </script>

<?php $this->end() ?>

