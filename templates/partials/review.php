

<?php // $this->layout('layouts/innerscriptlayout') ?>

<?php  $layout->push('aftercsshead'); ?>

    



<link href="<?= $GLOBALS['weburl']; ?>css/gt-reviews-styling.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $layout->end(); ?>



<!-- REVIEW HOME -->

<section class="reivewSaying clearfix">

    <div class="container">

        <h2><span>Reviews</span> What others are Saying</h2>

        <div id="google-reviews"></div>    

    </div>

    <p style="text-align: center; margin: 0.15em auto;"><a class="llms-button-secondary" href="https://www.google.com/search?q=Grandlane+Transfer&rlz=1C1SQJL_enIN858IN858&sxsrf=ALiCzsbDCkiHCGGYI6G8F9pVTDeL7MDgbw%3A1666696800776&ei=YMZXY9z6LsWa8QOGnbb4Bw&ved=0ahUKEwjcqoi2ofv6AhVFTXwKHYaODX8Q4dUDCA8&uact=5&oq=Grandlane+Transfers&gs_lcp=Cgdnd3Mtd2l6EAMyBAgjECc6CggAEEcQ1gQQsAM6CgghEMMEEAoQoAFKBAhBGABKBAhGGABQwQdYmxhgvBpoAXABeACAAd0BiAGMBJIBBTAuMi4xmAEAoAEByAEDwAEB&sclient=gws-wiz#lrd=0x479a9fa87ab38edd:0x6e38b3e5b854e57b,1,,," target="_blank" rel="noopener">See All Our Google Reviews</a></p>

    <br>

</section> 





<?php

$layout->push('afterscriptsbottom') ?>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js" as="script"></script> -->

    <script src="https://cdn.jsdelivr.net/gh/stevenmonson/googleReviews@6e8f0d794393ec657dab69eb1421f3a60add23ef/google-places.js"></script>

    <!-- <script src="https://maps.googleapis.com/maps/api/js?v=3.exp&key=AIzaSyAQGdI_6kmgW3pbdbjOz-1bPUPEwkiYuf0&signed_in=true&libraries=places"></script> -->

    <script>

    jQuery(document).ready(function( $ ) {

       $("#google-reviews").googlePlaces({

            placeId: 'ChIJ3Y6zeqifmkcRe-VUuOWzOG4' //Find placeID @: https://developers.google.com/places/place-id

          , render: ['reviews']

          , min_rating: 4

          , max_rows:3

       });

    });

    </script>  

<?php $layout->end() ?>