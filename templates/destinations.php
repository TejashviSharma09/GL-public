<?php
global $pageData,$CCpu,$Main,$Db,$Main,$templates,$defaultLinks;
 $this->layout('layouts/homelayout', ['title' => 'User Profile']) ?>



<?php



    $this->push('meta'); 



    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);



    $this->end() 



?>



<?php $this->push('csshead') ?>







<link href="<?= $GLOBALS['weburl']; ?>css/bootstrap.min.css" rel="stylesheet" async="async" type="text/css"/>



<link href="<?= $GLOBALS['weburl']; ?>css/animate.css" rel="stylesheet" async="async" type="text/css"/>



<link href="<?= $GLOBALS['weburl']; ?>css/icofont.css" rel="stylesheet" async="async" type="text/css"/>



<link href="<?= $GLOBALS['weburl']; ?>css/font-awesome.min.css" rel="stylesheet" async="async" type="text/css"/>



<link href="<?= $GLOBALS['weburl']; ?>css/slick.css" rel="stylesheet" async="async" type="text/css"/>





<link href="<?= $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" async="async" type="text/css"/>



<link href="<?= $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" async="async" type="text/css"/>



<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" rel="stylesheet" async="async" type="text/css"  />





<?php $this->end() ?>



<?php $this->insert('partials/header') ?> 







    



<!-- HEROAREA  -->



<section class="inner-banner newformupdate innerbanner clearfix" style="background: url(<?= $GLOBALS['weburl']; ?>images/aboutbg.png) center top no-repeat; background-size: cover;">

    <div class="container">

		

		 

			  <h1>All Destinations</h1>

	  <p>Find us around the world, wherever you need</p>

			 

			  <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>

			 

     

      

    </div>

</section>

	<section class="all-destinations clearfix">
		<div class="container">
			<div class="row">             
              <?php
                  $getairports = $Db->getall("SELECT group_concat(ar.title__ SEPARATOR '&&') as title,GROUP_CONCAT(ar.id) AS ar_id,ar.country_id,country.name  FROM ws_airports ar LEFT JOIN country ON ar.country_id=country.id WHERE active=1 GROUP BY country_id ORDER BY ar.id ASC");  
                  // $pieces=array_chunk($getairports, 3, true);
                  // $pieces = array_chunk($getairports, ceil(count($getairports) / 5));
                  // echo "<pre>";
                  // print_r($pieces);die;
                  // foreach($pieces as $piece){
                ?>
                <?php
                    foreach($getairports as $airport){
                ?>
                		<div class="col-lg-4 col-md-4 col-12">
                <?php
                      if(isset($airport['name']) && !empty($airport['name'])){
              ?>	                  			
              			<h2><?=$airport['name']?></h2>
                        <!-- <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;">
                          <span class="spans" style="font-size: 15px;"><?=$airport['name']?></span>
                        </a> -->
              <?php
                      }
                ?>
                <ul>
                <?php
                      $airportids=explode(',', $airport['ar_id']);
                      $airport_titles=explode('&&', $airport['title']);
                      foreach ($airportids as $key => $airport_id) {                    
                ?>
                        <li><a href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['airport']][$airport_id] ?>"><?=$airport_titles[$key]?></a></li>

                <?php
                      }
                ?>
                	</ul>
                	</div>
                <?php
                    }
                ?>
                <?php
                // }
                ?>
      </div>  
      <p style="font-family: trebuchet ms, helvetica, sans-serif;
   text-align: justify;
   font-size: 16px;
   color: #ooooo;
   line-height: 26px;">
<?=$GLOBALS['ar_define_langterms']['MSG_ALL_DEST1']?><br><br>
<?=$GLOBALS['ar_define_langterms']['MSG_ALL_DEST2']?>
</p>

		</div> 		
		
	</section>

<!--  Why Grandlane  -->

<!-- <section class="all-destinations clearfix">

	<div class="container">

		<div class="row">

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Italy</h2>

				<ul>

					<li><a href="/milan-linate-airport/">Milan Linate Airport</a></li>

					<li><a href="/milan-malpensa-airport-transfers/">Milan Malpensa Airport Transfers</a></li>

					<li><a href="/orio-al-serio-international-airport-bergamo/">Orio al Serio International Airport Bergamo (BGY)</a></li>

					<li><a href="/airport-rome-fiumicino/">Airport Rome Fiumicino (FCO)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Austria</h2>

				<ul>

					<li><a href="/salzburg-airport/">Salzburg Airport (SZG)</a></li>

					<li><a href="/innsbruck-airport/">Innsbruck Airport (INN)</a></li>

					<li><a href="/vienna-airport/">Vienna Airport (VIE)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>France</h2>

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

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Netherlands</h2>

				<ul>

					<li><a href="/amsterdam-schiphol-airport/">Amsterdam Schiphol Airport</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Spain</h2>

				<ul>

					<li><a href="/girona-airport/">Girona Airport (GRO)</a></li>

					<li><a href="/malaga-airport/">Malaga Airport (AGP)</a></li>

					<li><a href="/palma-de-mallorca-airport/">Palma de Mallorca Airport (PMI)</a></li>

					<li><a href="/ibiza-airport/">Ibiza Airport (IBZ)</a></li>

					<li><a href="/barcelona-international-airport/">Barcelona International Airport (BCN)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Belgium</h2>

				<ul>

					<li><a href="/brussels-zaventem-airport/">Brussels Zaventem Airport (BRU)</a></li>

					<li><a href="/brussel-charleroi-airport/">Airport Brüssel-Charleroi (CRL)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Switzerland</h2>

				<ul>

					<li><a href="/geneva-airport-transfers/">Geneva Airport Transfers</a></li>

					<li><a href="/sion-airport/">Sion Airport (SIR)</a></li>

					<li><a href="/bern-airport-transfers/">Bern Airport Transfers</a></li>

					<li><a href="/basel-airport-transfers/">Basel Airport Transfer </a></li>

					<li><a href="/st-gallen-altenrhein-airport/">St. Gallen–Altenrhein Airport (ACH)</a></li>

					<li><a href="/zurich-airport-transfers/">Zurich Airport (ZRH)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Denmark</h2>

				<ul>

					<li><a href="/copenhagen-kastrup-airport-transfers/">Airport Copenhagen-Kastrup (CPH)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Luxembourg</h2>

				<ul>

					<li><a href="/luxembourg-airport/">Luxembourg Airport (LUX)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Finland</h2>

				<ul>

					<li><a href="/helsinki-vantaa-airport/">Helsinki-Vantaa Airport (HEL)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Norway</h2>

				<ul>

					<li><a href="/oslo-gardermoen-airport/">Airport Oslo-Gardermoen (OSL)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Sweden</h2>

				<ul>

					<li><a href="/stockholm-arlanda-airport/">Stockholm Arlanda Airport (ARN)</a></li>

				</ul>

			</div>

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>Germany</h2>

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

			<div class="col-lg-3 col-md-3 col-12">

			  <h2>United Kingdom</h2>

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
 -->
 



<?php $this->insert('partials/whygrandlandairport') ?> 

<?php $this->insert('partials/contact',['layout'=>$this]) ?>

<?php $this->insert('partials/footer') ?>    

<?php $this->push('scriptsbottom') ?>

    <script src="<?= $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script"  ></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/popper.min.js" as="script"  ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script"  ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/slick.js" as="script"  ></script> 

    <script type="text/javascript" src="<?= $GLOBALS['weburl']; ?>js/custom.js" as="script"  ></script>
    
    <script> console.log('destinations') </script>

<?php $this->end() ?>



