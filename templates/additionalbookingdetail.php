<?php 

global $pageData,$CCpu,$Main,$db,$Db;

$this->layout('layouts/homelayout',['page_data'=>$pageData]) 

?>



<?php $this->push('csshead') ?>

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 



<!-- FORM SECTION -->

<section class="Contactinformation clearfix">

    <div class="container">

     <div class="row">

        <div class="col-lg-4 col-md-4 col-12">

           <div class="mapView"></div>

           <div class="mapAddresss clearfix">

               <div class="form-group">

                <h4>FROM:</h4>

                <p>Kahului Airport (OGG)</p>

               </div>

               <div class="form-group">

                <h4>TO:</h4>

                <p>USA Auto Detail, Kuli Puu Street, Kihei, HI, USA</p>

               </div>

               <div class="form-group">

                <h4>ON:</h4>

                <p>25-08-2022 18:57<br>Distance: 22.2 km<br>Probable duration: 27 mins</p>

               </div>

               <a href="#" class="w-100 btn-edit">Edit Details</a>

            </div>    

         </div> 

        <div class="col-lg-8 col-md-8 col-12">

          <div class="SelectVehicle vehicleMode clearfix">

              <h2>Payment</h2>

              

              <div class="paymentTotal">

               Total Price: <span>$80.00</span>

              </div>

              

               <div class="accordion" id="accordionExample">

        <div class="card">

            <div class="card-header" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true">     

                <span class="title">Credit Card </span>

                <span class="float-right"><img src="images/card.png" alt=""/></span>

            </div>

            <div id="collapseOne" class="collapse show" data-parent="#accordionExample">

                <div class="card-body">

                    <div class="row">

                        <div class="col-lg-12 col-md-12 col-12 mb-4">

                          <label>Card number</label>

                            <input type="text" placeholder="1234 5678 9012 3456" class="form-control">

                        </div>

                        <div class="col-lg-6 col-md-6 col-12 mb-4">

                          <label>Month/Year</label>

                            <input type="text" placeholder="dd / mm" class="form-control">

                        </div>

                        <div class="col-lg-6 col-md-6 col-12 mb-4">

                          <label>CVC / CVV</label>

                            <input type="text" placeholder="3 digits" class="form-control">

                        </div>

                        <div class="col-lg-12 col-md-12 col-12 mb-4">

                          <label>Name on card</label>

                            <input type="text" placeholder="John Doe" class="form-control">

                        </div>

                        <div class="col-lg-12 col-md-12 col-12 mb-4">

                           <div class="custom-control custom-checkbox">

                                <input type="checkbox" class="custom-control-input" id="customCheck" name="example1">

                                <label class="custom-control-label" for="customCheck">Save for my next payment</label>

                          </div>

                      </div>

                      <div class="col-lg-12 col-md-12 col-12">

                            <button type="submit" class="btn-orange">Pay $80.00</button>

                        </div>

                    </div>

                    

                    

                    

                    

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-header collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">     

                <span class="title">PayPal</span>

                <span class="float-right"><img src="images/paypal.png" width="50" height="33" alt=""/></span>

            </div>

            <div id="collapseTwo" class="collapse" data-parent="#accordionExample">

                <div class="card-body">

                    <button class="btn-orange">PayPal</button>

                </div>

            </div>

        </div>

         

              

              

              

            </div>

         </div> 

         

     </div>

         </div>

    </div>

</section>

    

    

	

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"></script>

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/blocks.js" as="script"></script>

<?php $this->end() ?>





