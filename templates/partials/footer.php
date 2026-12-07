<?php 



global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

// $$$$$ REFRESH LEGACY SHARED FOOTER START
// Preserve the complete legacy footer as the immediate feature-flag fallback.
if (!empty($GLOBALS['grandlaneRefreshShellEnabled'])) {
  ?>
  <div class="grandlane-page grandlane-refresh-shell grandlane-refresh-shell--footer">
    <?php $this->insert('partials/footer-new', ['homeContent' => ['terms' => []], 'services' => [], 'link' => $defaultLinks]); ?>
  </div>
  <?php
  return;
}
// $$$$$ REFRESH LEGACY SHARED FOOTER END



$getCities = $Db->getall("SELECT title__ as title ,id,top_city FROM ws_footer_cities WHERE active=1 ORDER BY sort DESC");



$allcities='';



$topcities ='';



foreach($getCities as $key=>$city){



  $clink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['city']][$city['id']];



  $allcities .= '<li><a href="'.$clink.'">'.$city['title'].'</a></li>';



  if($city['top_city']){



    $topcities .= '<li><a href="'.$clink.'">'.$city['title'].'</a></li>';



  }



}







$getIntercities = $Db->getall("SELECT title__ as title ,id,top_intercity FROM ws_inridecities WHERE active=1 ORDER BY sort DESC");



$allintercities='';



$topintercities ='';



foreach($getIntercities as $key=>$inter){



  $inlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['intercity']][$inter['id']];



  $allintercities .= '<li><a href="'.$inlink.'">'.$inter['title'].'</a></li>';



  if($inter['top_intercity']){



    $topintercities .= '<li><a href="'.$inlink.'">'.$inter['title'].'</a></li>';



  }



}







$getservices = $Db->getall("SELECT title__ as title ,id,top_service FROM ws_services WHERE active=1 ORDER BY sort DESC");



$allservices='';



$topservices ='';



foreach($getservices as $key=>$service){



  $inlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['service']][$service['id']];



  $allservices .= '<li><a href="'.$inlink.'">'.$service['title'].'</a></li>';



  if($service['top_service']){



    $topservices .= '<li><a href="'.$inlink.'">'.$service['title'].'</a></li>';



  }



}



?>



<!-- FOOTER START -->



<footer>



    <div class="container-fluid">



      <div class="footer-logo"><img src="<?php echo $GLOBALS['weburl']; ?>images/glt_logo-white.png" width="316" height="82" loading="lazy" alt="Grandlane Transfer Switzerland Logo White"/> </div>



        <div class="footer clearfix">



            <div class="row">



                <!-- <div class="col-lg-3 col-md-3 col-12 topcities">



                    <h2><?php //$GLOBALS['ar_define_langterms']['MSG_ALL_OUR_TOP_CITIES']?></h2>



                    <ul>



                        <?php // $topcities; ?>                        



                        <li><a href="javascript:void(0)" data-toggle="modal" data-target="#morecity"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_MORE-CITY']?></a></li>



                    </ul>



                </div>

                -->

                <div class="col-lg-5 col-md-5 col-12">



                    <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU40']?></h2>



                    <ul>



                        

                        <li><a href="<?= $GLOBALS['defaultLinks']['about'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU98']?></a></li> 

                        

                        <li><a href="<?= $GLOBALS['defaultLinks']['blog'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BLOG']?></a></li>



                        <li><a href="<?= $GLOBALS['defaultLinks']['booknow'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BOOK-NOW']?></a></li>



                        <li><a href="<?= $GLOBALS['defaultLinks']['morecity'] ?>"> Cities </a></li>   
                        <li><a href="<?= $GLOBALS['defaultLinks']['destinations'] ?>"> Destinations </a></li>  



                        <!--<li><a href="<?= $GLOBALS['defaultLinks']['dsignin'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU86']?></a></li>   -->



                        <!--<li><a href="<?= $GLOBALS['defaultLinks']['driverregister'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DRIVER-REGISTRATION']?></a></li>   -->



                        <li><a href="<?= $GLOBALS['defaultLinks']['contact'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU116']?></a></li>   



                    </ul>



                </div>



                <div class="col-lg-5 col-md-5 col-12">



                    <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU41']?></h2>



                    <ul>



                        <?= $topservices; ?>                        



                        <!--  <li><a href="javascript:void(0)" data-toggle="modal" data-target="#moreservice"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_MORE_SERVICE']?></a></li> 

-->

                    </ul>                    



                </div>

				

				<div class="col-lg-2 col-md-2 col-12 socialFoot">

					<h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SOCIAL']?></h2>

					

					<a href="https://www.facebook.com/GrandLane-Transfer-101879605700872" target="_blank" rel="noopener"><img src="<?php echo $GLOBALS['weburl']; ?>images/f-icon.png" width="31" height="30" loading="lazy" alt="Follow Grandlane Transfer On Facebook"/></a>



              <a href="https://www.instagram.com/grandlanetransfers/" target="_blank" rel="noopener"><img src="<?php echo $GLOBALS['weburl']; ?>images/instagram.png" width="31" height="30" loading="lazy" alt="Follow Grandlane Transfer On Instagram"/></a>



              <a href="https://x.com/SwissGrandlane" target="_blank" rel="noopener"><img src="<?php echo $GLOBALS['weburl']; ?>images/t-icon.png" width="31" height="30" loading="lazy" alt="Follow Grandlane Transfer On twitter"/></a>



              <a href="https://www.linkedin.com/company/grandlanetransfer/" target="_blank" rel="noopener"><img src="<?php echo $GLOBALS['weburl']; ?>images/ln-icon.png" width="31" height="30" loading="lazy" alt="Follow Grandlane Transfer On Linkedin"/></a>



              <a href="https://vk.com/grandlanetransfer" target="_blank" rel="noopener"><img src="<?php echo $GLOBALS['weburl']; ?>images/vk-ic.png" width="31" height="30" loading="lazy" alt="Follow Grandlane Transfer On vk.com"/></a>


				</div>



                <!-- <div class="col-lg-3 col-md-3 col-12">



                    <h2><?php //$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU10']?></h2>



                    <ul>



                        <?= $topintercities ?>                        



                        <li><a href="javascript:void(0)" data-toggle="modal" data-target="#intercity"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_MORE-INTERCITY']?></a></li>



                    </ul>



                </div> -->


            </div> 


        </div>     







        <div class="copyright clearfix">



            <div class="row">

<div class="col-lg-12 col-md-12 text-center col-12 copy-txt">
				<img src="https://grandlanetransfer.com/images/stripe-online-badge-transparent.webp" width="399" height="130" loading="lazy" alt="Grandlane - Stripe Payments" class="img-fluid " /> 
				<p style="text-align: center; font-size: clamp(14px, 4vw, 16px); padding-top: 20px; margin: 0; line-height: 1.5; color: rgb(176, 177, 179); word-break: break-word;">
    <a href="https://share.google/XRmqJgLOc4ZweDG5e" 
       target="_blank" 
       rel="noopener" 
       style="color: rgb(176, 177, 179); text-decoration: none; border-bottom: 1px dotted rgba(176, 177, 179, 0.5); transition: opacity 0.2s ease;">
        Ackerstrasse 23, Kloten, Switzerland 8302
    </a>
</p>
			</div>

             <div class="col-lg-12 col-md-12 text-center col-12 copy-txt">



             &copy; <?= date('Y')." ".$GLOBALS['ar_define_settings']['SITE_NAME_1']; ?>    |            <a href="<?= $GLOBALS['defaultLinks']['cookie'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COOKIE-POLICY']?></a>       
                    <a href="<?= $GLOBALS['defaultLinks']['privacypolicy'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PRIVACY-POLICY']?></a>       
                    <a href="<?= $GLOBALS['defaultLinks']['terms'] ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_TERMS']?></a>



             </div>



<!--

             <div class="col-lg-6 col-md-6 col-12 socialFoot">



              <a href="https://www.facebook.com/GrandLane-Transfer-101879605700872" target="_blank" rel="noopener nofollow"><img src="<?php echo $GLOBALS['weburl']; ?>images/f-icon.png" width="31" height="30" alt=""/></a>



              <a href="https://www.instagram.com/grandlanetransfers/" target="_blank" rel="noopener nofollow"><img src="<?php echo $GLOBALS['weburl']; ?>images/instagram.png" width="31" height="30" alt=""/></a>



              <a href="https://x.com/SwissGrandlane" target="_blank" rel="noopener nofollow"><img src="<?php echo $GLOBALS['weburl']; ?>images/t-icon.png" width="31" height="30" alt=""/></a>



              <a href="https://www.linkedin.com/company/grandlanetransfer/" target="_blank" rel="noopener nofollow"><img src="<?php echo $GLOBALS['weburl']; ?>images/ln-icon.png" width="31" height="30" alt=""/></a>



              <a href="https://vk.com/grandlanetransfer" target="_blank" rel="noopener nofollow"><img src="<?php echo $GLOBALS['weburl']; ?>images/vk-ic.png" width="31" height="30" alt=""/></a>



             </div>

-->



            </div>     



        </div>



    </div>



</footer>







<div class="whatsappdesk"><a href="https://wa.me/41788285835" target="_blank" class="whatsapp-color">
	<svg version="1.1" id="fi_733641" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve" width="20" height="20" fill="#fff">
<g>
	<g>
		<path d="M256.064,0h-0.128C114.784,0,0,114.816,0,256c0,56,18.048,107.904,48.736,150.048l-31.904,95.104l98.4-31.456
			C155.712,496.512,204,512,256.064,512C397.216,512,512,397.152,512,256S397.216,0,256.064,0z M405.024,361.504
			c-6.176,17.44-30.688,31.904-50.24,36.128c-13.376,2.848-30.848,5.12-89.664-19.264C189.888,347.2,141.44,270.752,137.664,265.792
			c-3.616-4.96-30.4-40.48-30.4-77.216s18.656-54.624,26.176-62.304c6.176-6.304,16.384-9.184,26.176-9.184
			c3.168,0,6.016,0.16,8.576,0.288c7.52,0.32,11.296,0.768,16.256,12.64c6.176,14.88,21.216,51.616,23.008,55.392
			c1.824,3.776,3.648,8.896,1.088,13.856c-2.4,5.12-4.512,7.392-8.288,11.744c-3.776,4.352-7.36,7.68-11.136,12.352
			c-3.456,4.064-7.36,8.416-3.008,15.936c4.352,7.36,19.392,31.904,41.536,51.616c28.576,25.44,51.744,33.568,60.032,37.024
			c6.176,2.56,13.536,1.952,18.048-2.848c5.728-6.176,12.8-16.416,20-26.496c5.12-7.232,11.584-8.128,18.368-5.568
			c6.912,2.4,43.488,20.48,51.008,24.224c7.52,3.776,12.48,5.568,14.304,8.736C411.2,329.152,411.2,344.032,405.024,361.504z"></path>
	</g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
</svg>
	</a></div>



 <div id="main-div">
      <div id="main-button" class="wave">
        <svg id="fi_2983720" enable-background="new 0 0 512.012 512.012" height="20" viewBox="0 0 512.012 512.012" width="20" xmlns="http://www.w3.org/2000/svg" fill="#fff"><g><path d="m333.201 115.038c-28.905-59.021-89.37-98.042-157.193-98.042-97.047 0-176 78.505-176 175 0 26.224 5.63 51.359 16.742 74.794l-16.451 82.265c-2.094 10.472 7.144 19.728 17.618 17.656l83.279-16.465c11.213 5.319 22.813 9.364 34.732 12.151-26.717-126.541 69.199-245.321 197.273-247.359z"></path><path d="m495.266 394.79c2.874-6.061 5.373-12.237 7.511-18.514h-.549c37.448-109.917-41.305-225.441-157.567-231.066-.002-.006-.003-.012-.005-.018-100.036-4.61-183.148 75.486-183.148 174.804 0 96.414 78.361 174.857 174.743 174.997 26.143-.035 51.201-5.663 74.568-16.747 91.207 18.032 84.094 16.75 86.189 16.75 9.479 0 16.56-8.686 14.709-17.941z"></path></g></svg>
      </div>
      <a href="tel:+41788285835" target="_blank" class="telegram-color">
		  <svg version="1.1" id="fi_483947" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewBox="0 0 384 384" style="enable-background:new 0 0 384 384;" xml:space="preserve" width="16" height="20"  fill="#fff">
<g>
	<g>
		<path d="M353.188,252.052c-23.51,0-46.594-3.677-68.469-10.906c-10.719-3.656-23.896-0.302-30.438,6.417l-43.177,32.594
			c-50.073-26.729-80.917-57.563-107.281-107.26l31.635-42.052c8.219-8.208,11.167-20.198,7.635-31.448
			c-7.26-21.99-10.948-45.063-10.948-68.583C132.146,13.823,118.323,0,101.333,0H30.813C13.823,0,0,13.823,0,30.813
			C0,225.563,158.438,384,353.188,384c16.99,0,30.813-13.823,30.813-30.813v-70.323C384,265.875,370.177,252.052,353.188,252.052z"></path>
	</g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
<g>
</g>
</svg>
	  </a>
      <a href="mailto:info@grandlanetransfer.com" target="_blank" class="messenger-color">
		  <svg id="fi_11502370" enable-background="new 0 0 512 512" height="20" viewBox="0 0 512 512" width="20" xmlns="http://www.w3.org/2000/svg" fill="#fff"><path clip-rule="evenodd" d="m62.843 98.364 138.32 138.38c30.168 30.11 79.482 30.136 109.675 0l138.32-138.38c1.393-1.393 1.19-3.687-.426-4.814-14.108-9.839-31.273-15.672-49.763-15.672h-285.936c-18.491 0-35.656 5.834-49.764 15.672-1.616 1.127-1.819 3.421-.426 4.814zm-36.964 66.667c0-14.54 3.605-28.278 9.955-40.353.993-1.889 3.51-2.271 5.019-.762l136.569 136.569c43.247 43.31 113.885 43.335 157.158 0l136.569-136.569c1.509-1.509 4.026-1.127 5.019.762 6.349 12.075 9.955 25.814 9.955 40.353v181.937c0 48.093-39.121 87.154-87.154 87.154h-285.936c-48.032 0-87.154-39.061-87.154-87.154z" fill-rule="evenodd"></path></svg>
	  </a>



    </div>















<!-- More City -->



<div class="modal" id="morecity">



  <div class="modal-dialog modal-lg">



    <div class="modal-content">







      <!-- Modal Header -->



      <div class="modal-header">



        <h4 class="modal-title"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_OUR_TOP_CITIES']?></h4>



        <button type="button" class="close" data-dismiss="modal">&times;</button>



      </div>







      <!-- Modal body -->



      <div class="modal-body">



        <ul class="cities_list">



          <?=  $allcities;  ?>                               



        </ul>



      </div>



    </div>



  </div>



</div>







<div class="modal" id="moreservice">



  <div class="modal-dialog modal-lg">



    <div class="modal-content">







      <!-- Modal Header -->



      <div class="modal-header">



        <h4 class="modal-title">Our top Services</h4>



        <button type="button" class="close" data-dismiss="modal">&times;</button>



      </div>







      <!-- Modal body -->



      <div class="modal-body">



        <ul class="cities_list">



          <?=  $allservices;  ?>                               



        </ul>



      </div>



    </div>



  </div>



</div>











<div class="modal" id="intercity">



  <div class="modal-dialog modal-lg">



    <div class="modal-content">







      <!-- Modal Header -->



      <div class="modal-header">



        <h4 class="modal-title">Our top Intercity</h4>



        <button type="button" class="close" data-dismiss="modal">&times;</button>



      </div>







      <!-- Modal body -->



      <div class="modal-body">



        <ul class="cities_list">



          <?=  $allintercities;  ?>                               



        </ul>



      </div>



    </div>



  </div>



</div>







