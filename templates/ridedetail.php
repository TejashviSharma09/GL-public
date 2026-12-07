<?php $this->layout('layouts/homelayout') ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link rel="stylesheet" href="<?php echo $GLOBALS['weburl']; ?>css/intlTelInput.css" async="async" as="preload">

<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $this->end() ?>



<?php $this->insert('partials/header') ?> 

<section class="Contactinformation clearfix">

    <div class="container">

        <h2> Ride Detail </h2>

        <a href="<?=$GLOBALS['defaultLinks']['myride']?>">

              <button class="btn-orange back-button">               

                <?=$GLOBALS['ar_define_langterms']['MSG_ALL_BACK_TO_OVERVIEW']?>

              </button>

            </a>

        <br>



        <div class="row">   

            <table class="table table-striped">              

              <tbody>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_NAME']?> </td>

                  <td><?=$Elem['first_name']?> <?=$Elem['last_name']?></td>

                </tr>

                <tr>                  

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_FLUGNUMMER']?></td>

                  <td>

                  <? 

                    if( trim($Elem['run_number']) != '' ){ 

                      echo $Elem['run_number'];

                    } else {

                      echo '-';

                    } 

                  ?>

                  </td>

                </tr>

                <tr>                  

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_STATUS']?></td>

                  <td>

                      <? 

                        switch ($Elem['status']) {

                            case 'new':

                                echo $GLOBALS['ar_define_langterms']['MSG_ALL_FUTURE'];

                            break;

                            case 'approved':

                                echo $GLOBALS['ar_define_langterms']['MSG_ALL_CURRENT'];

                            break;

                            case 'canceled':

                                echo $GLOBALS['ar_define_langterms']['MSG_ALL_CANCEL'];

                                break;

                            case 'done':

                                echo $GLOBALS['ar_define_langterms']['MSG_ALL_DONE'];
                             case 'pending':

                                echo 'Pending';
                            break;

                        }

                        ?>

                  </td>                  

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_RIDE_ON']?> </td>

                  <td>

                      <?

                        $date = new DateTime( $Elem['date_reservation'] );  

                        echo $date->format( 'j F Y , H:i ' );

                      ?>

                  </td>

                </tr>

                <tr>

                  <td>Car Details</td>

                  <td><?= $Elem['title'] ?></td>

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_PICKUP_LOCATION']?></td>

                  <td><?=$Elem['pickup']?></td>

                </tr>

                <tr>

                  <td> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_DESTINATION_/_DURATION']?></td>

                  <td>

                      <? 

                        if( $Elem['type_reservation'] == 'hourly' ) { 

                          echo $Elem['deadline']?> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_H'] ;

                        }                   

                        if( $Elem['type_reservation'] == 'one_way' ) { 

                          echo $Elem['destination'];

                        }

                    ?>

                  </td>

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_T_B_P']?></td>

                  <td><?= $Elem['total_price'].' '.$Elem['currency']; ?></td>

                </tr>

                <?php 
                $discountprice = 0;
                if($Elem['promo_percents']>0){ ?>

                  <tr>                  
                    <td> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISCOUNT']?> </td>
                     <td>
                        <?php
                          $discountss = ($Elem['total_price']*$Elem['promo_percents']/100);
                          $discountprice = $discountss;
                          echo $discountprice.$Elem['currency'].' ('.$Elem['promo_percents'].'% '.$GLOBALS['ar_define_langterms']['MSG_ALL_DISCOUNT'].')';
                        ?>
                      </td>                
                    </tr>
                  <?php } ?>
                <tr>

                  <td><?= $GLOBALS['ar_define_langterms']['MSG_ALL_PRI_AFTER_DIS'] ?></td>

                  <td><?= $Elem['remaining_amount']+$Elem['paid_amount'].' '.$Elem['currency']; ?></td>

                </tr>

                <tr>

                  <td><?= $GLOBALS['ar_define_langterms']['MSG_ALL_PAID'] ?> </td>

                  <td><?=  $Elem['paid_amount'] .' '.$Elem['currency'].' ('.$Elem['price_percent'].'%)';?>  </td>

                </tr>

                <tr>

                  <td>Remaining Amount</td>

                  <td><?php echo $Elem['remaining_amount'];  ?> <?=$Elem['currency'];?> </td>

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISTANCE']?></td>

                  <td>

                      <? if( $Elem['type_reservation'] == 'one_way' ) { // от точки до точки ?>

                        <?=price_format( $Elem['total_distance_km'] )?> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_KM']?>

                      <? } else {?>

                        -

                      <?}?>

                  </td>

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_DURATION']?></td>

                  <td>

                      <? 

                      if( $Elem['total_duration'] >0 ) { // от точки до точки ?>

                        <?= floor($Elem['total_duration']/60).' mins' ?>

                      <? } else {?>

                        --

                      <?}?>

                  </td>

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CAR_INFO']?></td>

                  <td><?= $Elem['w_title'] ?></td>

                </tr>

                <tr>

                  <td><?=$GLOBALS['ar_define_langterms']['MSG_ALL_COMMENT']?></td>

                  <td><?=$Elem['comment']?></td>

                </tr>               

              </tbody>

            </table>

        </div>

    </div>

</section>

<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

    <script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

    <script src="<?php echo $GLOBALS['weburl']; ?>js/intlTelInput.js" as="script"></script>

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>  

<?php $this->end() ?>