<?php
    $newprm     = $_SESSION[$_SESSION['type_reservation']];
    $d = str_replace('/','-',$newprm['date']);                          
    $hours= $newprm['hours'];
    $mins= $newprm['mins'];
    $times = $hours .':'.$mins;
    $pickupdatentime = date('M d, Y' , strtotime($d)).'&nbsp; | &nbsp;'.date('h:iA' , strtotime($times)).'&nbsp;'.'('.$times.')';   

    $pickup = substr($newprm['pickup'], 0, 4000);
    $duration = '';
    if($_SESSION['type_reservation']=='one_way'){               
        $destination = substr($newprm['destination'], 0, 4000);
        $distancekm =   'Distance:'.preg_replace("/[^0-9\.]/", '', str_replace(',', '.', $newprm['total_distance_km'])). ' km'; 
        $duration = 'Duration: '.$newprm['total_duration_new'];
        $complete_string=$pickup.' | '.$destination.' | '.$duration.' – '.$distancekm.' | '. $pickupdatentime; 
    }else{
        $duration = $newprm['deadline'];
        $maxkm= $duration*20;
        $complete_string=$pickup.' | '. $pickupdatentime.' | Duration: '.$duration. ' hours (incl. '.$maxkm.' km)'; 
    }
   
    $class= '';
    if(isset($Bookingsignup)){            
        $href = $GLOBALS['defaultLinks']['signin'];
        $class= 'class="active"';
    }else{
        $href = 'javascript:vaid(0)';
    }
    
?>
<div class="vehicleblacktop clearfix">
    <div class="container">
        <h1><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU66']?></h1>
        <p><?= $complete_string; ?></p>
        <ul>
          <li><a href="<?= $GLOBALS['defaultLinks']['carselect'] ?>" class="active"><span>01</span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU68']?></a></li>
          <?php if(isset($_SESSION['user'])){ ?>
                <li><a href="javascript:void(0);" class ="active"><span>02</span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU69']?></a></li>  
         <?php }else{
            ?>
                <li><a href="<?php $GLOBALS['defaultLinks']['signin'] ?>" class ="active"><span>02</span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU69']?></a></li>  
            <?php
         } ?>
          
          <li>            
            <a href="<?= $href ?>" <?= $class ?> ><span>03</span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU70']?></a></li>
          <li><a href=""><span>04</span> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU71']?></a></li>
        </ul>
    </div>
</div>        