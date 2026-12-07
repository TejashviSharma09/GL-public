<?php global $CCpu,$pageData,$Db; ?>

<link rel="icon" href="<?= $GLOBALS['imageurl'].'favicon.svg' ?>" sizes="48x48" type="image/svg+xml" />
<link rel="shortcut icon" href="<?= $GLOBALS['imageurl'].'favicon.ico' ?>" sizes="48x48" type="image/x-icon" />
<link rel="icon" href="https://grandlanetransfer.com/images/favicon.png" sizes="192x192" type="image/png" />
<link rel="apple-touch-icon" href="https://grandlanetransfer.com/upload/apple-touch-icon.png" />
<link rel="manifest" href="/manifest.json" />
<meta name="msapplication-TileImage" content="<?= $GLOBALS['imageurl'].'favicon.svg' ?>" />

<meta name="viewport" content="initial-scale=1, width=device-width, shrink-to-fit=no">
<title><?= ((isset($page_data))?$page_data['page_title']:$pageData['page_title'])?> <?= (isset($_GET['page']))? ': Page '. $_GET['page']:""; ?></title>
 <meta name="description" content="<?= (isset($page_data))?$page_data['meta_d']:$pageData['meta_d'] ?>  <?= (isset($_GET['page']))? ': Page '.$_GET['page']:'' ?>" >
 <meta name="keywords" content="<?= (isset($page_data))?$page_data['meta_k']:$pageData['meta_k'] ?>">
<meta property="og:locale" content="<?= $CCpu->lang ?>" />
<meta property="og:type" content="<?= (isset($ogtype))?$ogtype:'website' ?>" />
<meta property="og:title" content="<?= ((isset($page_data))?$page_data['page_title']:$pageData['page_title'])?> <?= (isset($_GET['page']))? ': Page '. $_GET['page']:""; ?>">
<meta property="og:description" content="<?= (isset($page_data))?$page_data['meta_d']:$pageData['meta_d'] ?>  <?= (isset($_GET['page']))? ': Page '.$_GET['page']:'' ?>" >
<meta property="og:image" content="<?= (isset($image))?$image:'' ?>" />  
      

<meta property="og:url" content="<?= $GLOBALS['currentURL'] ?>" />
<meta property="og:site_name" content="<?= $GLOBALS['ar_define_settings']['SITE_NAME_1'] ?>" />

<meta name="twitter:card" content="summary_large_image" />
<meta property="twitter:image" content="<?= (isset($image))?$image:'' ?>">
<meta name="twitter:description" content="<?= (isset($page_data))?$page_data['meta_d']:$pageData['meta_d'] ?>  <?= (isset($_GET['page']))? ': Page '.$_GET['page']:'' ?>" >
<meta name="twitter:title" content="<?= ((isset($page_data))?$page_data['page_title']:$pageData['page_title'])?> <?= (isset($_GET['page']))? ': Page '. $_GET['page']:""; ?>">
<meta name="twitter:site" content="@SwissGrandlane" />
<meta name="twitter:creator" content="@SwissGrandlane" /> 
<?php   
       $mehreflang = '';
       $mehreflangdefalt = '';
       $ArrLangs = get_list_lang_public();
       foreach ( $ArrLangs['lang'] as $code => $Data ) {                             
              if($Data['code']=='en'){
                     
                     $mehreflangdefalt .= '<link rel="alternate"  hreflang="x-default"  href="'.rtrim($GLOBALS['weburl'],'/').$Data['href'].'">';
              } 
              $mehreflang .= '<link rel="alternate"  hreflang="'.$Data['code'].'"  href="'.rtrim($GLOBALS['weburl'],'/').$Data['href'].'">';
       }
       echo $mehreflangdefalt; 
       echo $mehreflang;
?>

<!-- Google tag (gtag.js) -->
<script defer src="https://www.googletagmanager.com/gtag/js?id=AW-10878530031" rel="preload" as="script"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'AW-10878530031');
</script>
