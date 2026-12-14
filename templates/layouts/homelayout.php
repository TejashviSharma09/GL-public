<?php global $pageData,$page_data,$CCpu,$Main; ?>

<!doctype html>

<html>

<head>

<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- <meta name="viewport" content="width=device-width, minimum-scale=1.0, initial-scale=1, shrink-to-fit=no">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0"/> -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

<!--
<link rel="preconnect" href="https://www.googletagmanager.com">
<link rel="preconnect" href="https://www.google.com">
<link rel="preconnect" href="https://www.googleapis.com" crossorigin>
<link rel="preconnect" href="https://cse.google.com">
<link rel="preconnect" href="https://stats.g.doubleclick.net" crossorigin>
<link rel="preconnect" href="https://www.google.co.in">
<link rel="preconnect" href="https://clients1.google.com">
<link rel="preconnect" href="https://code.jquery.com" crossorigin>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<!-- DNS Prefetch fallback for older browsers -->
<link rel="dns-prefetch" href="https://www.googletagmanager.com">
<meta name="robots" content="index, follow">

    <?=$this->section('meta')?>   

    <?=$this->section('title')?>    

    <?=$this->section('csshead')?>

    <!--<link href="<?php // echo $GLOBALS['weburl']; ?>css/preloader.css" rel="stylesheet" async="async" as="preload" type="text/css"/>-->
    <style type="text/css">
        #loaderhome{z-index:1000000000000}
        #loaderhome{position:fixed;z-index:9999999;width:100%;height:100%;background:rgba(250,250,250,.6) url(/images/ring.svg) no-repeat 50% 45%}
    </style>
    <?=$this->section('aftercsshead')?>

    <?=$this->section('scripthead')?>

     <link rel="canonical" href="<?= $GLOBALS['currentURL']; ?>" />
     <?php $this->insert('partials/trackingcode'); ?> 
     
     <script>
     
        !function(w,d,s,u){
            if(w.oaiq)return;
            var q=function(){q.q.push(arguments)};
            q.q=[];
            w.oaiq=q;
            var j=d.createElement(s);
            j.async=true;
            j.src=u;
            var f=d.getElementsByTagName(s)[0];
            f.parentNode.insertBefore(j,f)
        }(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");
    
        oaiq("init",{
            pixelId:"1sSgYM3Mw48Q8NJ86wtQtt",
            debug:true
        });
        
    </script>
</head>

<body>
    
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TGRM9QC"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
<!-- PRELOADER 

    <div class="preloader">

        <div class="preloader__content">

            <div class="preloader__first"></div>

            <div class="preloader__second"></div>

            <div class="preloader__third"></div>

        </div>

    </div>

 HEADER START -->

<?=$this->section('content')?>



<?=$this->section('scriptsbottom')?>

<!--<script type="text/javascript" src="<?php // echo $GLOBALS['weburl']; ?>js/preloader.js" as="script"></script>-->

<?php $this->insert('partials/commonjs'); ?> 

<?=$this->section('afterscriptsbottom')?>

</body>

</html>
