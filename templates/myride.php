<?php 

global $CCpu , $Main , $Db, $templates,$pageData,$defaultLinks;

?>
<?php $this->layout('layouts/homelayout') ?>

<?php $this->push('csshead') ?>

<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>

<link rel="stylesheet" async="async" href="<?php echo $GLOBALS['weburl']; ?>css/intlTelInput.css">

<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?>

<section class="Contactinformation clearfix">

  <div class="container">

    <h2>
      <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU126']?>
		<a class="btn-orange pull-right logout-btn" href="<?= $defaultLinks['logout'] ?>">Logout</a>
    </h2>

    

    

     

    <div class="myridestable clearfix">

      <table class="table">

        <thead>

          <tr>

            <th scope="col"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU127']?></th>

            <th scope="col"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU128']?></th>

            <th scope="col"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU129']?></th>

            <th scope="col"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU130']?></th>

            <th scope="col"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU131']?></th>

          </tr>

        </thead>

        <tbody>

          <?



          foreach ( $rides as $Elem ) {



            ?>

          <tr>

            <td valign="middle"><?



            if ( ( bool )strtotime( $Elem[ 'date_reservation' ] ) ) {



              $date = new DateTime( $Elem[ 'date_reservation' ] );



              echo $date->format( 'j F Y , H:i ' );



            } else {



              echo '--';



            }



            ?></td>

            <td valign="middle"><?=$Elem['pickup']?></td>

            <td valign="middle"><?



            if ( $Elem[ 'type_reservation' ] == 'hourly' ) {



              echo $Elem[ 'deadline' ];



            }



            if ( $Elem[ 'type_reservation' ] == 'one_way' ) {



              echo $Elem[ 'destination' ];



            }



            ?></td>

            <td valign="middle"><?



            switch ( $Elem[ 'status' ] ) {



              case 'new':



                echo $GLOBALS[ 'ar_define_langterms' ][ 'MSG_ALL_FUTURE' ];



                break;



              case 'approved':



                echo $GLOBALS[ 'ar_define_langterms' ][ 'MSG_ALL_CURRENT' ];



                break;



              case 'canceled':



                echo $GLOBALS[ 'ar_define_langterms' ][ 'MSG_ALL_CANCEL' ];



                break;



              case 'done':



                echo $GLOBALS[ 'ar_define_langterms' ][ 'MSG_ALL_DONE' ];

              case 'pending':



                echo 'Pending';



                break;



            }



            ?></td>

            <td valign="middle"><a href="<?= $link['ridedetail'] ?>?id=<?=$Elem['id']?>">

              <button class="btn-orange">

              <?= $GLOBALS['ar_define_langterms']['MSG_ALL_SHOW_RIDE_DETAILS']?>

              </button>

              </a>

              <?



              // $reservation_date = $Elem['date_reservation']; // Дата резервации



              // $date = new DateTime('now', new DateTimeZone('Asia/Kolkata'));



              // $nowtime =  $date->format('d-m-Y H:i:s');   



              // $isvaliddate = (bool)strtotime($reservation_date);



              // if($isvaliddate){



              //     $t1=strtotime($reservation_date);



              //     $t2 = strtotime($nowtime);



              //     $diff = $t1 - $t2;



              //     $hours = $diff / ( 60 * 60 );



              // }else{



              //     $hours=0;



              // }



              // if($hours > 1){



              if ( access_cancel_reservation( $Elem[ 'id' ] ) ) {



                ?>

              <!--<button class="btn-black" onclick="cancel_reservation( '<?=$Elem['id']?>' )" data="<?= access_cancel_reservation( $Elem['id'] ) ?>">

              <?=$GLOBALS['ar_define_langterms']['MSG_ALL_CANCEL_RIDE']?>

              </button>-->

              <?

              }

              // } ?></td>

          </tr>

          <?php } ?>

        </tbody>

      </table>

    </div>

	  

	   <div class="nav-rides">

        <?= paginate( $Paginator )?>

      </div> 

  </div>
  </br> </br> </br>
<p align="center">If you need to <b>cancel</b> or <b>modify</b> your ride details, please don't hesitate to email us at <a href="mailto:info@grandlanetransfer.com">info@grandlanetransfer.com</a>. </br><br>Alternatively, you can reach us by filling out the form below!</p>

</section>
<?php $this->insert('partials/contact',['layout'=>$this]) ?> 
<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

<script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script"></script>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script"></script>

<script src="<?php echo $GLOBALS['weburl']; ?>js/intlTelInput.js" as="script"></script>

<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>

<script>



        







        function cancel_reservation( id ) {



            if( !confirm( '<?=$GLOBALS['ar_define_langterms']['MSG_ALL_CONFIRM']?>' ) ) {



                return false;



            }            



            var fd = new FormData;



            fd.append( 'task' , 'cancel_reservation');



            fd.append( 'id' , id );            



            ajaxSend( fd , function ( callback ) {



                try {                    



                    var data = JSON.parse( callback );



                    if( data['type'] == 'ok' ) {



                        location.reload();



                    }



                } catch (e) {



                    console.log( e );



                };



            } , true );



        }



    </script>

<?php $this->end() ?>

