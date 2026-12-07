<?php 



global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;;


// print_r($page_data);die;



$this->layout('layouts/intercity', ['page_data' => $page_data]) ?>



<?php  $this->push('meta'); 



$this->insert('partials/meta/meta',['page_data'=>$page_data,'image'=>$GLOBALS['uploadairporturl'].($page_data['text1_file']?$page_data['text1_file']:(($page_data['text2_file'])?$page_data['text2_file']:($page_data['text3_file']?$page_data['text3_file']:($page_data['text4_file']?$page_data['text4_file']:''))))]);



 $this->end() ?>



<?php $this->push('csshead') ?>



<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" as="preload" type="text/css" />



<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" as="preload" type="text/css" />



<?php $this->end() ?>



<?php $this->insert('partials/header') ?> 















    



<!-- HEROAREA  -->



<section class="heroarea newformupdate innerbanner clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/airport-banner.png) center top no-repeat; background-size: cover;">



    <div class="container">



     



            <h1><?php echo $page_data['banner_text']; ?></h1>



            <!-- <p>Best deals for your airport, city and ski transfers.</p> -->


 



         



         <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>



        



    



    </div>



</section>




<?php $this->insert('partials/airportcitypage',['page_data'=>$page_data,'imageurl'=>$GLOBALS['uploadairporturl'],'pagename'=>'airport']) ?>

<!-- Testimonials Section – White Background -->
<div id="testimonials-section" style="padding: 50px 20px; background: #ffffff; margin: 50px 0; border-top: 1px solid #eee; border-bottom: 1px solid #eee;">
  <h2 style="text-align: center; font-size: 30px; font-weight: 700; color: #1a1a1a; margin-bottom: 30px; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;">
        <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR1']?>
  </h2>

  <!-- Slider Container -->
  <div style="position: relative; max-width: 1200px; margin: 0 auto; overflow: hidden;">
    <!-- Wrapper for sliding cards -->
    <div id="testimonialSlider" style="display: flex; transition: transform 0.6s ease; width: 200%;">
      <!-- Slide 1 – 3 cards -->
      <div style="display: flex; width: 100%; gap: 20px; flex-wrap: wrap; justify-content: center; padding: 0 10px; box-sizing: border-box;">
        <!-- Card 1 -->
        <div style="flex: 1; min-width: 280px; max-width: 360px; background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-sizing: border-box; text-align: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
          <p style="font-size: 16px; line-height: 1.5; color: #333; margin: 0 0 16px 0;">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR2']?>
          </p>
          <div style="font-size: 16px; font-weight: 600; color: #1a1a1a;">Roland Veres</div>
        </div>
        <!-- Card 2 -->
        <div style="flex: 1; min-width: 280px; max-width: 360px; background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-sizing: border-box; text-align: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
          <p style="font-size: 16px; line-height: 1.5; color: #333; margin: 0 0 16px 0;">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR3']?>
          </p>
          <div style="font-size: 16px; font-weight: 600; color: #1a1a1a;">Thomas Larsen</div>
        </div>
        <!-- Card 3 -->
        <div style="flex: 1; min-width: 280px; max-width: 360px; background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-sizing: border-box; text-align: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
          <p style="font-size: 16px; line-height: 1.5; color: #333; margin: 0 0 16px 0;">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR4']?>
          </p>
          <div style="font-size: 16px; font-weight: 600; color: #1a1a1a;">Lorand Birta</div>
        </div>
      </div>

      <!-- Slide 2 – 3 cards -->
      <div style="display: flex; width: 100%; gap: 20px; flex-wrap: wrap; justify-content: center; padding: 0 10px; box-sizing: border-box;">
        <!-- Card 4 -->
        <div style="flex: 1; min-width: 280px; max-width: 360px; background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-sizing: border-box; text-align: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
          <p style="font-size: 16px; line-height: 1.5; color: #333; margin: 0 0 16px 0;">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR5']?> 
          </p>
          <div style="font-size: 16px; font-weight: 600; color: #1a1a1a;">Pikehunt</div>
        </div>
        <!-- Card 5 -->
        <div style="flex: 1; min-width: 280px; max-width: 360px; background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-sizing: border-box; text-align: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
          <p style="font-size: 16px; line-height: 1.5; color: #333; margin: 0 0 16px 0;">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR6']?>
          </p>
          <div style="font-size: 16px; font-weight: 600; color: #1a1a1a;">Hunor Veres</div>
        </div>
        <!-- Card 6 -->
        <div style="flex: 1; min-width: 280px; max-width: 360px; background: white; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px; box-sizing: border-box; text-align: center; font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">
          <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
          <p style="font-size: 16px; line-height: 1.5; color: #333; margin: 0 0 16px 0;">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR7']?>
          </p>
          <div style="font-size: 16px; font-weight: 600; color: #1a1a1a;">Botond Semmel</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation Dots + View More Button (button moved BELOW dots) -->
  <div style="text-align: center; margin-top: 30px;">
    <!-- Dots -->
    <div style="margin-bottom: 16px;">
      <span onclick="moveSlide(0)" class="dot" style="height: 10px; width: 10px; margin: 0 6px; background: #ccc; border-radius: 50%; display: inline-block; cursor: pointer; transition: background 0.3s;"></span>
      <span onclick="moveSlide(1)" class="dot" style="height: 10px; width: 10px; margin: 0 6px; background: #ccc; border-radius: 50%; display: inline-block; cursor: pointer; transition: background 0.3s;"></span>
    </div>

    <!-- View More Button (now below dots) -->
    <a href="https://www.google.com/search?q=GrandLane+Transfer&rlz=1C1CHBF_enIN1139IN1139&oq=grandlane+transfer&gs_lcrp=EgZjaHJvbWUqBggAEEUYOzIGCAAQRRg7MgYIARBFGEAyBggCEEUYOzIGCAMQRRg8MgYIBBBFGDwyBggFEEUYPDIGCAYQRRhBMgYIBxBFGEHSAQgzMjk5ajBqMagCALACAA&sourceid=chrome&ie=UTF-8&sei=0gd7aa6fO6Xzg8UPiOrukQE#lrd=0x479a9fa87ab38edd:0x6e38b3e5b854e57b,1,,,," title="View More Reviews on Google" 
       target="_blank" rel="noopener noreferrer"
       style="background: #333; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 15px; font-weight: 600; display: inline-block; transition: background 0.3s;">
      <?=$GLOBALS['ar_define_langterms']['MSG_ALL_VIEW-MORE-REVIEWS']?>
    </a>
  </div>
</div>

<?php $this->insert('partials/faq',['faq_type'=>'airport','page_data'=>$page_data]) ?> 

<?php $this->insert('partials/whygrandlandairport') ?> 



<!-- <section class="clearfix moreairportwrap">

 <div class="container clearfix">

	<h4>We cover all the major Airports in "Switzerland"</h4>

	 <ul>

		 <li><a href="#">Zurich</a></li>

		 <li><a href="#">Basel</a></li>

		 <li><a href="#">Geneva</a></li>

		 <li><a href="#">Basel</a></li>

		 <li><a href="#">Zurich</a></li>

		 <li><a href="#">Basel</a></li>

		 <li><a href="#">Geneva</a></li>

		 <li><a href="#">Basel</a></li>

		 <li><a href="#">Zurich</a></li>

		 <li><a href="#">Basel</a></li>

		 <li><a href="#">Geneva</a></li>

		 <li><a href="#">Basel</a></li>

	 </ul>

	 

	</div>

</section>
 -->



<!-- Minimal JS for sliding -->
<script>
  let currentSlide = 0;
  const slider = document.getElementById('testimonialSlider');
  const dots = document.querySelectorAll('.dot');
  const totalSlides = 2;

  function moveSlide(index) {
    currentSlide = index;
    slider.style.transform = 'translateX(-' + (currentSlide * 50) + '%)';
    dots.forEach((dot, i) => {
      dot.style.background = i === currentSlide ? '#333' : '#ccc';
    });
  }

  // Auto-slide every 15 seconds
  setInterval(() => {
    currentSlide = (currentSlide + 1) % totalSlides;
    moveSlide(currentSlide);
  }, 15000);

  // Initial setup
  moveSlide(0);
</script>

<!-- Hide whole section on mobile + minor mobile adjustments -->
<style>
  @media (max-width: 768px) {
    #testimonials-section {
      display: none !important;
    }
  }

  /* Optional: nicer dots hover/active */
  .dot:hover {
    background: #888 !important;
  }
</style>



   

<section class="videohome clearfix">



  <div class="container">

 <div class="row justify-content-between">
     <div class="col-lg-7 col-md-8 col-12">
          <h4><span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF5']?></span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF6']?></h4>



        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCUF7']?></p>

     </div>
     <div class="col-lg-4 col-md-4 col-12">
            <p><a href="tel:+41788285835" title="<?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU26']?>" class="btn-orange"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU26']?></a></p>

     </div>
 </div>

    


     
    </div>

<!--  VIDEO HOME  -->

</section> 

<?php   
    $getairports = $Db->getall("SELECT group_concat(ar.title__ SEPARATOR '&&') as title,GROUP_CONCAT(ar.id) AS ar_id,ar.country_id,country.name  FROM ws_airports ar LEFT JOIN country ON ar.country_id=country.id WHERE country.id=".$page_data['country_id']." and active=1 and ar.id !=".$page_data['id']." GROUP BY country_id ORDER BY ar.id ASC");
    if(!empty($getairports)){
?>
    <section class="clearfix moreairportwrap">

        <div class="container clearfix">
            <?php
                foreach($getairports as $airport){
                    if(isset($airport['name']) && !empty($airport['name'])){
            ?>
                        <h4><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COVERTRANSFER']?> <?=$airport['name']?></h4>   
                    <ul>         
            <?php
                    }

                    $airportids=explode(',', $airport['ar_id']);
                    $airport_titles=explode('&&', $airport['title']);
                    foreach ($airportids as $key => $airport_id) {                    
            ?>
                        <li><a target="_blank" href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['airport']][$airport_id] ?>"><?=$airport_titles[$key]?></a></li>            
<?php
                    }
?>
                    </ul>
<?php
                }
?>
        </div>
    </section>
<?php
    }
?>



<?php $this->insert('partials/contact',['layout'=>$this]) ?>    







<?php $this->insert('partials/footer') ?>    



<?php $this->push('scriptsbottom') ?>



    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script" ></script> 



    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 



    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script" ></script> 



    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script" ></script> 



    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script" ></script> 



    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script" ></script>



<?php $this->end() ?>



















