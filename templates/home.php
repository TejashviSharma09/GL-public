<?php 

global $CCpu , $Main , $Db, $templates,$pageData;

$this->layout('layouts/homelayout', ['title' => 'User Profile']) 

?>

<?php

    $this->push('meta'); 

    $this->insert('partials/meta/meta',['image'=>$GLOBALS['logoimage']]);

    $this->end();

?>



<?php $this->push('csshead') ?>



<link href="<?php echo $GLOBALS['weburl']; ?>css/bootstrap.min.css" as="preload" media="all" async="async" rel="stylesheet" type="text/css" />

<link href="<?php echo $GLOBALS['weburl']; ?>css/animate.css" as="preload" media="all" async="async" rel="stylesheet" type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/icofont.css" as="preload" media="all" async="async" rel="stylesheet"  type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/font-awesome.min.css" as="preload" media="all" async="async" rel="stylesheet"  type="text/css"/>

<link href="<?php echo $GLOBALS['weburl']; ?>css/slick.css" as="preload" media="all" async="async" rel="stylesheet"  type="text/css"/>

<link rel="stylesheet" as="preload" media="all" async="async" href="css/intlTelInput.css" >

<link href="<?php echo $GLOBALS['weburl']; ?>css/styles.css" rel="stylesheet" as="preload" media="all" async="async" type="text/css" />

<link href="<?php echo $GLOBALS['weburl']; ?>css/responsive.css" rel="stylesheet" as="preload" type="text/css" />

<!--<link href="<?php echo $GLOBALS['weburl']; ?>css/datetimepicker/jquery.datetimepicker.css" as="preload" media="all" async="async" rel="stylesheet"  type="text/css" />-->

<link rel="preload" href="https://grandlanetransfer.com/css/datetimepicker/jquery.datetimepicker.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link rel="stylesheet" href="https://grandlanetransfer.com/css/datetimepicker/jquery.datetimepicker.css"></noscript>

<?php $this->end() ?>

<?php $this->insert('partials/header') ?> 





    <!-- HEROAREA  -->

    <section class="heroarea newformupdate clearfix">

        <div class="container">

            

                <h1><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU1']?></h1>

                <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU2']?></p>

                <div class="m-banner"><img src="<?= $GLOBALS['weburl']; ?>images/m-banner.png" alt="Swiss Airport Limousine Transfer Service" class="img-fluid"/></div>
				
						 
				 
             

                <?php $this->insert('partials/heroarea-h',["layout"=>$this]) ?>      

            

        </div>

    </section>
    
 

<?php $this->insert('partials/RatedHome') ?>  
<?php $this->insert('partials/HomeAbout') ?>



<?php $this->insert('partials/topAirport',['topairport'=>$topairport]) ?>


<?php $this->insert('partials/homeservice') ?>       

<?php $this->insert('partials/BestFleet',['cars'=>$cars]) ?>    

<?php $this->insert('partials/whygrandland') ?>  
 

<?php $this->insert('partials/videohome') ?> 

  <!-- Simple Booking Process -->
<div class="simple-booking-process clearfix">
	 <div class="container">
		 <h2><?=$GLOBALS['ar_define_langterms']['MSG_ALL_SIMPLEBOOKINGPROCESS']?></h2>
		<div class="book-txt">A Service Designed With Simplicity in Mind</div>
		
		<div class="row">
		   <div class="col-lg-4 col-md-4 col-12">
			   <div class="how-it-works-item clearfix">
				   <center><img src="<?= $GLOBALS['weburl']; ?>images/book_illustration.png" alt="Step 1- Book Your Limousine Transfer Service" width="81" height="70" loading="lazy" class="img-fluid"/></center>
				   <h3><span>1</span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_BYC']?></h3>
<!--				   <p>Using our intuitive online booking system you can book your transfer from the comfort of your home, in a matter of minutes!</p>-->
			   </div>
			</div>
			<div class="col-lg-4 col-md-4 col-12">
			   <div class="how-it-works-item clearfix">
				   <center><img src="<?= $GLOBALS['weburl']; ?>images/pickup_illustration.png" alt="Step 2 - Meet Your Chauffeur"  width="81" height="70" loading="lazy"  class="img-fluid"/></center>
				   <h3><span>2</span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_MYC']?></h3>
<!--				   <p>On the day of your transfer, your driver will be waiting for you at the pick-up spot you specified.</p>-->
			   </div>
			</div>
			<div class="col-lg-4 col-md-4 col-12">
			   <div class="how-it-works-item clearfix">
				   <center><img src="<?= $GLOBALS['weburl']; ?>images/relax_illustration.png" alt="Step 3- Enjoy Your Private Journey" width="81" height="70" loading="lazy"  class="img-fluid"/></center>
	<h3><span>3</span><?=$GLOBALS['ar_define_langterms']['MSG_ALL_EYJ']?></h3>
<!--				   <p>Your driver drops you off at desired location and brings you right at the start of your vacation.</p>-->
			   </div>
			</div>
		</div>
	</div>	 
</div>

   

<!-- Testimonials Section – White Background -->
<section class="testimonialHome clearfix">
  <div class="container">
    <h3><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR1']?></h3>

    <div class="test-slider slider">
      <div class="testBIndent">
        <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR2']?></p>
        <p><b>Roland Veres</b></p>
      </div>
      <div class="testBIndent">
        <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR3']?></p>
        <p><b>Thomas Larsen</b></p>
      </div>
      <div class="testBIndent">
        <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR4']?></p>
        <p><b>Lorand Birta</b></p>
      </div>
      <div class="testBIndent">
        <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR5']?></p>
        <p><b>Pikehunt</b></p>
      </div>
      <div class="testBIndent">
        <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR6']?></p>
        <p><b>Hunor Veres</b></p>
      </div>
      <div class="testBIndent">
        <div style="color: #f5c518; font-size: 20px; margin-bottom: 12px;">★★★★★</div>
        <p><?=$GLOBALS['ar_define_langterms']['MSG_ALL_CR7']?></p>
        <p><b>Botond Semmel</b></p>
      </div>
      </div>



    <div class="text-center mt-5 mb-4"><a class="btn-orange" href="https://www.google.com/search?q=GrandLane+Transfer&amp;rlz=1C1CHBF_enIN1139IN1139&amp;oq=grandlane+transfer&amp;gs_lcrp=EgZjaHJvbWUqBggAEEUYOzIGCAAQRRg7MgYIARBFGEAyBggCEEUYOzIGCAMQRRg8MgYIBBBFGDwyBggFEEUYPDIGCAYQRRhBMgYIBxBFGEHSAQgzMjk5ajBqMagCALACAA&amp;sourceid=chrome&amp;ie=UTF-8&amp;sei=0gd7aa6fO6Xzg8UPiOrukQE#lrd=0x479a9fa87ab38edd:0x6e38b3e5b854e57b,1,,,," title="View More Reviews on Google" target="_blank" rel="noopener noreferrer" >View More Reviews</a> </div>
  </div>
</section>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": ["Organization", "LocalBusiness", "TaxiService"],
  "url": "https://grandlanetransfer.com/",
  "name": "Grandlane Transfer",
  "description": "Book Your Chauffeur Across Europe! Experience The Luxury With Utmost Safety & Professionalism. Private airport transfers, professional chauffeur services, and luxury limousine rides across Switzerland and Europe with real-time flight tracking and 60 minutes free waiting time.",
  "logo": "https://grandlanetransfer.com/images/grandlane-transfers-private-transfer-service-logo.PNG",
  "image": [
    "https://grandlanetransfer.com/images/grandlane-transfers-private-transfer-service-logo.PNG",
    "https://grandlanetransfer.com/images/grandlane-transfer-banner-image-schema.webp"
  ],
  "sameAs": [
    "https://www.facebook.com/GrandLane-Transfer-101879605700872",
    "https://www.instagram.com/grandlane_limousine/",
    "https://vk.com/grandlanetransfer",
    "https://www.linkedin.com/company/grandlanetransfer/",
    "https://grandlanetransfer.com/blog/",
    "https://share.google/GwXx5ZA832FgUUaYc"
  ],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Ackerstrasse 23, Kloten",
    "addressLocality": "Kloten",
    "addressRegion": "Zurich",
    "postalCode": "8302",
    "addressCountry": "CH"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": 47.4560853,
    "longitude": 8.5853153
  },
  "telephone": "+41 78 828 58 35",
  "email": "info@grandlanetransfer.com",
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "+41 78 828 58 35",
      "contactType": "Customer Service",
      "availableLanguage": "English"
    }
  ],
  "priceRange": "$$",
  "areaServed": [
    "Switzerland",
    "Europe",
    "Zurich",
    "Geneva",
    "Basel",
    "Bern",
    "Lausanne",
    "Lucerne",
    "Interlaken",
    "St. Moritz",
    "Davos",
    "Lugano",
    "Zermatt",
    "Montreux",
    "Grindelwald",
    "France",
    "Italy",
    "Germany",
    "Austria"
  ],
  "makesOffer": [
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Private Airport Transfer",
        "description": "Reliable and luxurious private airport transfers across Switzerland and Europe. Enjoy door-to-door service from Zurich, Basel, Geneva, Sion and other major airports with real-time flight tracking, meet & greet, luggage assistance, and 60 minutes free waiting time."
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Professional Chauffeur service",
        "description": "Book Grandlane's Professional Chauffeur service for premium door-to-door airport transfers, hotel transfers, intercity rides, and hourly chauffeur services across Switzerland and Europe. Experience luxury, utmost safety, and highly professional multilingual chauffeurs."
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Intercity Transfer",
        "description": "Comfortable private intercity chauffeur rides between major cities in Switzerland and across Europe with luxury vehicles and professional drivers."
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Hotel Transfer",
        "description": "Seamless hotel to airport and airport to hotel transfers with luxury vehicles, professional chauffeurs, and 60 minutes complimentary waiting time."
      }
    },
    {
      "@type": "Offer",
      "itemOffered": {
        "@type": "Service",
        "name": "Zurich Private Limousine Transfer",
        "description": "24/7 Zurich-based private limousine transfer service with professional chauffeurs. Luxury door-to-door transfers in Zurich and to all nearby major airports including Basel, Geneva, Munich, and across Europe with full comfort and safety."
      }
    }
  ],
  "openingHoursSpecification": [
    {
      "@type": "OpeningHoursSpecification",
      "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
      "opens": "00:00",
      "closes": "23:59"
    }
  ]
}
</script>

<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"How do I book an airport?","acceptedAnswer":{"@type":"Answer","text":"It is fast & easy with Grandlane. Fill in your pick-up & drop-off location with preferred date & time. Click on the “Search” button. Grandlane will help you find the best options available for you. Select a suitable option, click on Book Now and complete the payment."}},{"@type":"Question","name":"What airport transfer options are available on Grandlane?","acceptedAnswer":{"@type":"Answer","text":"Grandlane offers a wide range of airport transfer options to cater to your every type of transport needs. The available airport transfer options include Business VAN, Business Class, First Class, Electric Class, Economy Class & Mini Bus."}},{"@type":"Question","name":"My flight is delayed. Will I be picked-up by a chauffeur?","acceptedAnswer":{"@type":"Answer","text":"Yes. Firstly, the chauffeurs at Grandlane track passengers’ flight’s status in real-time to ensure on-time arrival. Secondly, if your flight gets delayed, you’ll get an hour of complimentary waiting time at the airport. So, you don’t need to worry about pick-up."}},{"@type":"Question","name":"Are there any extra charges?","acceptedAnswer":{"@type":"Answer","text":"All private airport transfer services available on Grandlane are fixed & follow an all-inclusive pricing structure. There aren’t any extra or hidden charges."}},{"@type":"Question","name":"Where will I meet my driver at the airport?","acceptedAnswer":{"@type":"Answer","text":"You can meet your driver waiting for you in the arrival hall at the airport, holding your name plate. They will meet & greet you and escort you to your vehicle."}},{"@type":"Question","name":"Which airports do you cover at Grandlane Transfer mainly?","acceptedAnswer":{"@type":"Answer","text":"At Grandlane Transfer, we cover major airports in Switzerland and Europe-wide mainly including Zurich, Basel, Geneva, Friedrichshafen, Milan Malpensa, and Bern airport."}},{"@type":"Question","name":"How much do I need to pay for your airport transfer service?","acceptedAnswer":{"@type":"Answer","text":"The charges for availing any of our private airport transfer services at Grandlane are all-inclusive. You do not have to pay any type of additional extra or hidden charges. The prizes are fixed, however, it can vary depending on the type of vehicle and location you have chosen."}},{"@type":"Question","name":"How early should I make a booking with Grandlane?","acceptedAnswer":{"@type":"Answer","text":"You must book our private airport transfer services at least 12 hours before boarding a flight. In case of any urgent or last-minute booking, go through our terms & conditions."}},{"@type":"Question","name":"Will I be picked up/dropped off at my hotel from the airport?","acceptedAnswer":{"@type":"Answer","text":"Yes. We are offering door to door private airport transfer services where our chauffeur will pick you up from the location on-time and drive you to your destination without any hassles."}},{"@type":"Question","name":"What if I need to make any changes/amendments to my booking?","acceptedAnswer":{"@type":"Answer","text":"You can drop an email consisting of required changes or amendments to our customer support team. The changes will be implied only when we receive it and confirm the same to you by email."}},{"@type":"Question","name":"Do you also provide airport transfer services on hourly-basis?","acceptedAnswer":{"@type":"Answer","text":"Yes. You can book our intercity rides for a particular number of hours and get a private chauffeur waiting for you at the location for that period while you are wandering with your friends or family."}},{"@type":"Question","name":"Will I get to travel in a shared vehicle or privately reserved?","acceptedAnswer":{"@type":"Answer","text":"The utmost benefit of booking Grandlane Transfer is that you will be traveling in a completely private vehicle reserved only for you at a time. Finish a presentation on laptop, conduct a conference call, enjoy with your group or take a nap. You will get a high-level of privacy and safety."}},{"@type":"Question","name":"What is your cancellation policy?","acceptedAnswer":{"@type":"Answer","text":"You can cancel or make changes to your bookings before the 48 hours of your arrival date via dropping us an email."}},{"@type":"Question","name":"Do you provide child seats?","acceptedAnswer":{"@type":"Answer","text":"Yes. Child seats are available free of charge. You need to confirm it at the time of booking a ride with us through our online booking form."}},{"@type":"Question","name":"What happens if I am unable to find my driver at the airport?","acceptedAnswer":{"@type":"Answer","text":"If you can’t find our driver, you can call us on +41 78 828 58 35 provided on the website and our team will redirect you to the meeting point."}}]}</script>


<?php $this->insert('partials/faq') ?>

<?php $this->insert('partials/contact',['layout'=>$this]) ?>



<?php $this->insert('partials/footer') ?>

<?php $this->push('scriptsbottom') ?>

    <script src="<?php echo $GLOBALS['weburl']; ?>js/jquery-1.11.1.min.js" as="script" ></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/datetimepicker/jquery.datetimepicker.full.js" as="script" ></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/popper.min.js" as="script" ></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/bootstrap.min.js" as="script" ></script> 

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/slick.js" as="script" ></script> 

    <script src="<?php echo $GLOBALS['weburl']; ?>js/intlTelInput.js" as="script" ></script>    

    <script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/custom.js" as="script" ></script>

    <script>

        // var input = document.querySelector("#phone");

        // window.intlTelInput(input, {

        //   utilsScript: "js/utils.js",

        // });

    </script>

<?php $this->end() ?>