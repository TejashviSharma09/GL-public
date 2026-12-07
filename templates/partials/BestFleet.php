<!-- REVIEW HOME -->
<?php if(isset($cars) && !empty($cars)){ ?>
<section class="BestFleet clearfix">
    <div class="container">
      <h2><span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU27']?></span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU28']?></h2>
      <div class="slider fleet-slider">
        <?php 
            foreach($cars as $key=>$car){
        ?>
            
            <div> 
              <div class="fleetbx clearfix">
                <h3><?php echo $car['title_class'] ?></h3>
                <h5><?php echo $car['title'] ?></h5>
                <div class="fleet-car">
                <img src="<?= $GLOBALS['carurl'].$car['image']; ?>" width="230" 
     height="143" loading="lazy" class="img-fluid" alt="Grandlane Transfer Company Fleets"/> </div>
                <a class="btn-orange" href="<?= $GLOBALS['defaultLinks']['booknow']; ?>">Book now </a>
              </div>
            </div>                         
        <?php } ?>
      </div>       
    </div>
</section>              
<?php } ?>