<!-- CONTACT HOME PAGE -->
<section class="homecontact clearfix">
 <div class="container">
    <form id="contactingenquiry" method="post">
     <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU34']?></h4>
     <div class="row">
         <div class="col-lg-2 col-md-3 col-12">
          <div class="form-group">
              <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU35']?></label>
              <input type="text" class="form-control" name="name" id="nameenquiry"></div>
         </div>
         <div class="col-lg-3 col-md-3 col-12">
          <div class="form-group">
              <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU36']?></label>
              <input id="serviceenquiry" class="form-control" name="service" type="text">
          </div>
         </div>
         <div class="col-lg-2 col-md-3 col-12">
          <div class="form-group">
              <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU37']?></label>
              <input id="phoneenquiry" class="form-control" name="phone" type="tel">
             </div>
         </div>
          <div class="col-lg-3 col-md-3 col-12 mb-4 imgCaptcha">
              <label>Image Captcha    </label>
              <input class="form-control" type="text" name="captcha" id="captcha">
              <img id="captcha_img" src="<?= $GLOBALS['weburl']; ?>captcha.php" width="80" height="40" loading="eager">
              <a href="#" onclick="document.getElementById('captcha_img').src='<?= $GLOBALS['weburl']; ?>captcha.php?img=' + Math.random(); return false">Reload </br> Captcha</a>
          </div>
         <div class="col-lg-2 col-md-2 col-12">
          <button class="btn-orange" type="button" onclick="saveEnquiry(event)"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU38']?></button>
         </div>
     </div>
    </div>    
  </form>
</section>
<?php $layout->push('afterscriptsbottom') ?>
  <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/form.js"></script> 
  <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" ></script>  
  <script type="text/javascript">
    function saveEnquiry( type , field , val ) {
      let error = false;
      let form = $('#contactingenquiry');
      if ($.trim($('#nameenquiry').val()) == '') {
          alert('Name Field is Required');
          return false;
      }
      if ($.trim($('#serviceenquiry').val()) == '') {
          alert('Service Field is Required');
          return false;
      }
      if ($.trim($('#phoneenquiry').val()) == '') {
          alert('phone Field is Required');
          return false;
      }      
      if (!error) {
         let fd = new FormData(form[0]);
         fd.append('task', 'contact');
         ajaxSend(fd, function (callback) {
             try {
                 let data = JSON.parse(callback);
                 if (data['type'] === 'error'){
                    alert(data.text);
                    return;
                 }else if (data['type'] === 'ok'){                     
                    alert('Thank You For Contacting Us!');
                    document.getElementById('nameenquiry').value = '';
                    document.getElementById('serviceenquiry').value = '';
                    document.getElementById('phoneenquiry').value = '';
                    document.getElementById('captcha').value = '';
                  }
             } catch (e) {
             };
         }, true);
       }      
    }
  </script>
<?php $layout->end() ?>
