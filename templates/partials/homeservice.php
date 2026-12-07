<?php 
global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;
?>

<?
$getservices = $Db->getall("SELECT title__ as title,text__ as text,id,top_service,text1_file,text2_file,text3_file,text4_file FROM ws_services WHERE active=1 and our_service=1 limit 3");
if($getservices){
?>
<!--  HOME SERVICE -->
<section class="HomeServices clearfix">
    <div class="container">
        <h2><span>Our</span> Services</h2>
        
        <div class="row">
            <?php
                
                foreach($getservices as $key=>$service){ 
                    $inlink =$GLOBALS['Pagelinks'][$GLOBALS['writelink']['service']][$service['id']];
                    $title = $service['title'];
                    $image= $GLOBALS['uploadserviceurl'].($service['text1_file']?$service['text1_file']:(($service['text2_file'])?$page_data['text2_file']:($service['text3_file']?$service['text3_file']:($service['text4_file']?$service['text4_file']:''))));
                    $text = $service['text'];
            ?>
                    <div class="col-lg-4 col-md-4 col-12">
                        <img src="<?= $image ?>" class="img-fluid" width="350" height="230" loading="lazy" alt="<?= $title  ?>"/>
                        <div class="serviceBox clearfix">
                            <h3><?= $title  ?></h3>
                         <p><?= substr(strip_tags($text),0,130).'...' ?></p>
                         <p><a href="<?= $inlink ?>"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU14']?></a></p>
                        </div>
                    </div>
            <?  } ?>                        
        </div>
        <!-- <div class="col-lg-4 col-md-4 col-12">
             <img src="images/intercity-ride.png" class="img-fluid" alt=""/>
                <div class="serviceBox clearfix">
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU10']?></h3>
                 <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU11']?></p>
                 <p><a href="#"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU14']?></a></p>
                </div>
            </div>
         <div class="col-lg-4 col-md-4 col-12">
             <img src="images/chauffeur-hailing.png" class="img-fluid" alt=""/>
                <div class="serviceBox clearfix">
                    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU12']?></h3>
                 <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU13']?></p>
                 <p><a href="#"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU14']?></a></p>
                </div>
            </div>    
        <div class="col-lg-4 col-md-4 col-12">
             <img src="images/airport-transfers.png" class="img-fluid" alt=""/>
                <div class="serviceBox clearfix">
                <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU15']?></h3>
                 <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU16']?></p>
                 <p><a href="#"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU14']?></a></p>
             </div>
          </div>  -->  
    </div>
</section>  
<?
} 
?>