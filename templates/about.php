<?php $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>

<?php  

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end() 

 ?>

<?php $this->push('csshead') ?>

<link rel="shortcut icon" href="images/favicon.png" />

<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" as="preload" type="text/css" />

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 





<!-- HEROAREA  -->

<section class="inner-banner clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/aboutbg.png) center top no-repeat; background-size: cover;">

    <div class="container">

      <h1><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU98']?></h1>

    </div>

</section>



<!--  About  -->

<section class="aboutb clearfix">

    <div class="container">

        <div class="row">

            <div class="col-lg-6 col-md-6 col-12">

             <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU99']?></h2>

            </div>

            <div class="col-lg-6 col-md-6 col-12">

             <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU100']?></p>

            </div>

        </div>

    </div>

</section>    

    



<section class="aboutbox w-100 clearfix">

    <div class="container">

        <div class="row">

            <div class="col-lg-4 col-md-4 col-12">

              <img src="<?= $GLOBALS['weburl']; ?>images/our-mission.png" alt=""/>

                <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU101']?></h2>

              <p>We have been offering our valuable and satisfying services with the highest quality and professionalism for many years. Our mission is to make your travel experience stylish and luxurious by offering a wide range of travel options to suit your needs and budget.</p>

                <p>Once you receive the confirmation, you don’t have to struggle with time and distance restrictions. We make sure you get what and where you need. GrandLane Transfer currently offers private airport shuttle services to all airports and cities in Switzerland.</p>

            </div>

            <div class="col-lg-4 col-md-4 col-12">

                <img src="<?= $GLOBALS['weburl']; ?>images/easy-time.png" alt=""/>

                <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU103']?></h2>

             <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU104']?></p>

            </div>

            <div class="col-lg-4 col-md-4 col-12">

                <img src="<?= $GLOBALS['weburl']; ?>images/no-costs.png" alt=""/>

            <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU105']?></h2>

             <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU106']?></p>

          </div>

        </div>

    </div>

</section> 

    

    

<section class="aboutFour clearfix">

     <div class="container">

        <div class="row">

          <div class="col-lg-3 col-md-3 col-6">

            <div class="FourCol clearfix">

                <span>01</span>

                <img src="<?= $GLOBALS['weburl']; ?>images/calendar-update.svg" alt=""/>

                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU107']?></p>

            </div>

          </div>

          <div class="col-lg-3 col-md-3 col-6">

            <div class="FourCol clearfix">

                <span>02</span>

                <img src="<?= $GLOBALS['weburl']; ?>images/reload.svg" alt=""/>

                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU108']?></p>

            </div>

          </div>

          <div class="col-lg-3 col-md-3 col-6">

            <div class="FourCol clearfix">

                <span>03</span>

                <img src="<?= $GLOBALS['weburl']; ?>images/suitcase.svg" alt=""/>

                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU109']?></p>

            </div>

          </div>

          <div class="col-lg-3 col-md-3 col-6">

            <div class="FourCol clearfix">

                <span>04</span>

                <img src="<?= $GLOBALS['weburl']; ?>images/award.svg" alt=""/>

                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU110']?></p>

            </div>

          </div>

        </div>   

     </div>

</section>    



<section class="aboutwrap clearfix">

    <div class="aboutleft"><img src="<?= $GLOBALS['weburl']; ?>images/aboutus.png" class="img-fluid" alt=""/></div>

    <div class="aboutright clearfix">

      <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU111']?></h2>    

        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU112']?></p>

        

        <ul>

            <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU113']?></li>

            <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU114']?></li>

            <li><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU115']?></li>

            

        </ul>

        

    </div>    

</section> 	<br>
<div class="container">
<h2>Destinations We Cover Across Europe</h2>
</div>
<section class="all-destinations clearfix">
		<div class="container">
			<div class="row">             
                                              		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>ITALY</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">ITALY</span>
                        </a> -->
                              <ul>
                                        <li><a href="/milan-linate-airport/">Milan Linate Airport</a></li>

                                        <li><a href="/milan-malpensa-airport-transfers/">Milan Malpensa Airport Transfers</a></li>

                                        <li><a href="/orio-al-serio-international-airport-bergamo/">Orio al Serio International Airport Bergamo (BGY)</a></li>

                                        <li><a href="/airport-rome-fiumicino/">Airport Rome Fiumicino (FCO)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>AUSTRIA</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">AUSTRIA</span>
                        </a> -->
                              <ul>
                                        <li><a href="/salzburg-airport/">Salzburg Airport (SZG)</a></li>

                                        <li><a href="/innsbruck-airport/">Innsbruck Airport (INN)</a></li>

                                        <li><a href="/vienna-airport/">Vienna Airport (VIE)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>FRANCE</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">FRANCE</span>
                        </a> -->
                              <ul>
                                        <li><a href="/nice-airport/">Nice Airport (NCE)</a></li>

                                        <li><a href="/marseille-airport/">Marseille Airport ( MRS)</a></li>

                                        <li><a href="/paris-charles-de-gaulle-airport/">Paris Charles de Gaulle Airport (CDG)</a></li>

                                        <li><a href="/lyon-airport/">Lyon Airport (LYS)</a></li>

                                        <li><a href="/bordeaux-merignac-airport/">Bordeaux-Merignac Airport (BOD)</a></li>

                                        <li><a href="/paris-orly-airport/">Paris Orly Airport (ORY)</a></li>

                                        <li><a href="/toulouse-airport/">Toulouse Airport (TLS)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>NETHERLANDS</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">NETHERLANDS</span>
                        </a> -->
                              <ul>
                                        <li><a href="/amsterdam-schiphol-airport/">Amsterdam Schiphol Airport</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>SPAIN</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">SPAIN</span>
                        </a> -->
                              <ul>
                                        <li><a href="/girona-airport/">Girona Airport (GRO)</a></li>

                                        <li><a href="/malaga-airport/">Malaga Airport (AGP)</a></li>

                                        <li><a href="/palma-de-mallorca-airport/">Palma de Mallorca Airport (PMI)</a></li>

                                        <li><a href="/ibiza-airport/">Ibiza Airport (IBZ)</a></li>

                                        <li><a href="/barcelona-international-airport/">Barcelona International Airport (BCN)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>BELGIUM</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">BELGIUM</span>
                        </a> -->
                              <ul>
                                        <li><a href="/brussels-zaventem-airport/">Brussels Zaventem Airport (BRU)</a></li>

                                        <li><a href="/brussel-charleroi-airport/">Airport Brüssel-Charleroi (CRL)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>SWITZERLAND</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">SWITZERLAND</span>
                        </a> -->
                              <ul>
                                        <li><a href="/geneva-airport-transfers/">Geneva Airport Transfers</a></li>

                                        <li><a href="/sion-airport/">Sion Airport (SIR)</a></li>

                                        <li><a href="/bern-airport-transfers/">Bern Airport Transfers</a></li>

                                        <li><a href="/basel-airport-transfers/">Basel Airport Transfer </a></li>

                                        <li><a href="/st-gallen-altenrhein-airport/">St. Gallen–Altenrhein Airport (ACH)</a></li>

                                        <li><a href="/zurich-airport-transfers/">Zurich Airport (ZRH)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>DENMARK</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">DENMARK</span>
                        </a> -->
                              <ul>
                                        <li><a href="/copenhagen-kastrup-airport-transfers/">Airport Copenhagen-Kastrup (CPH)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>LUXEMBOURG</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">LUXEMBOURG</span>
                        </a> -->
                              <ul>
                                        <li><a href="/luxembourg-airport/">Luxembourg Airport (LUX)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>FINLAND</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">FINLAND</span>
                        </a> -->
                              <ul>
                                        <li><a href="/helsinki-vantaa-airport/">Helsinki-Vantaa Airport (HEL)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>NORWAY</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">NORWAY</span>
                        </a> -->
                              <ul>
                                        <li><a href="/oslo-gardermoen-airport/">Airport Oslo-Gardermoen (OSL)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>SWEDEN</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">SWEDEN</span>
                        </a> -->
                              <ul>
                                        <li><a href="/stockholm-arlanda-airport/">Stockholm Arlanda Airport (ARN)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>GERMANY</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">GERMANY</span>
                        </a> -->
                              <ul>
                                        <li><a href="/nuremberg-airport/">Nuremberg Airport (NUE)</a></li>

                                        <li><a href="/munich-airport-transfers/">Munich Airport (MUC)</a></li>

                                        <li><a href="/memmingen-airport-transfers/">Memmingen Airport Transfers</a></li>

                                        <li><a href="/friedrichshafen-airport-transfers/">Friedrichshafen Airport Transfers</a></li>

                                        <li><a href="/berlin-tegel-airport-transfers/">Berlin Tegel Airport (TXL)</a></li>

                                        <li><a href="/cologne-bonn-airport/">Cologne Bonn Airport (CGN) </a></li>

                                        <li><a href="/hamburg-airport/">Hamburg Airport (HAM)</a></li>

                                        <li><a href="/frankfurt-airport-transfers/">Frankfurt Airport (FRA)</a></li>

                                        <li><a href="/dusseldorf-airport/">Dusseldorf Airport (DUS)</a></li>

                                        <li><a href="/berlin-schoenefeld-airport/">Berlin Schoenefeld Airport ( SXF)</a></li>

                                        <li><a href="/stuttgart-airport-transfers/">Stuttgart Airport (STR)</a></li>

                                	</ul>
                	</div>
                                		<div class="col-lg-4 col-md-4 col-12">
                	                  			
              			<h2>UNITED KINGDOM</h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;">UNITED KINGDOM</span>
                        </a> -->
                              <ul>
                                        <li><a href="/manchester-airport-transfers/">Manchester Airport (MAN)</a></li>

                                        <li><a href="/liverpool-airport-transfers/">Liverpool Airport </a></li>

                                        <li><a href="/edinburgh-airport-transfer/">Edinburgh Airport (EDI)</a></li>

                                        <li><a href="/london-luton-airport-transfer/">London Luton Airport (LTN)</a></li>

                                        <li><a href="/london-gatwick-airport-transfer/">London Gatwick Airport (LGW)</a></li>

                                        <li><a href="/london-heathrow-airport-transfer/">London Heathrow Airport (LHR)</a></li>

                                        <li><a href="/london-stansted-airport-transfers/">London Stansted Airport (STN)</a></li>

                                        <li><a href="/bristol-airport-transfers/">Bristol Airport (BRS)</a></li>

                                        <li><a href="/london-city-airport-transfers/">London City Airport (LCY)</a></li>

                                        <li><a href="/glasgow-airport-transfers/">Glasgow Airport (GLA)</a></li>

                                        <li><a href="/birmingham-airport-transfers/">Birmingham Airport (BHX)</a></li>

                                        <li><a href="/east-midlands-airport-transfers/">East Midlands Airport (EMA)</a></li>

                                        <li><a href="/leeds-bradford-airport/">Leeds Bradford Airport (LBA)</a></li>

                                        <li><a href="/newcastle-airport-transfers/">Newcastle Airport (NCL)</a></li>

                                	</ul>
                	</div>
                                      </div>  
		</div> 				
	</section>

  

<?php $this->insert('partials/faq') ?>




<?php $this->insert('partials/contact',['layout'=>$this]) ?>



<?php $this->insert('partials/footer') ?>



<?php $this->push('scriptsbottom') ?>

<script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script" ></script> 

<script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script" ></script>

<?php $this->end() ?>

