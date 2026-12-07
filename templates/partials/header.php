<?php

global $CCpu, $Main, $Db, $templates, $pageData, $defaultLinks;

// $$$$$ REFRESH LEGACY SHARED HEADER START
// Delegate only the shared shell; every legacy page body, form and workflow
// continues rendering from its existing template and controller action.
if (!empty($GLOBALS['grandlaneRefreshShellEnabled'])) {
  $this->insert('partials/refresh/helpers');
  ?>
  <div class="grandlane-page grandlane-refresh-shell grandlane-refresh-shell--header">
    <?php $this->insert('partials/header-new', ['link' => $defaultLinks, 'refreshContent' => ['terms' => []]]); ?>
  </div>
  <?php
  return;
}
// $$$$$ REFRESH LEGACY SHARED HEADER END

?>

<!-- HEADER START -->
<div class="offer-stacky clearfix">
  <div class="container"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_OFFERCODE']?><span>GRANDLANE</span></div>
</div>
<header>
  <nav class="navbar navbar-expand-md">
    <div class="container"> <a class="navbar-brand" href="<?= $defaultLinks['home'] ?>"><img src="<?= $GLOBALS['weburl']; ?>images/glt_logo-black.png" width="226" height="58" loading="eager" alt="Grandlane Transfer Switzerland Logo Black"/></a> 
      
      <!-- Toggler/collapsibe Button -->
      
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar"> <span class="navbar-toggler-icon"></span> </button>
      
      <!-- Navbar links -->
      
      <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown"> <a  class="nav-link dropdown-toggle" data-toggle="dropdown" href="javascript:void(0)">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU92']?>
            </a>
            <div class="dropdown-menu mega-airport">
              <?php

              $getairports = $Db->getall( "SELECT group_concat(ar.title__ SEPARATOR '&&') as title,GROUP_CONCAT(ar.id) AS ar_id,ar.country_id,country.name  FROM ws_airports ar LEFT JOIN country ON ar.country_id=country.id WHERE active=1 GROUP BY country_id ORDER BY ar.id ASC" );

              // $pieces=array_chunk($getairports, 3, true);

              $pieces = array_chunk( $getairports, ceil( count( $getairports ) / 5 ) );

              // echo "<pre>";

              // print_r($pieces);die;

              foreach ( $pieces as $piece ) {

                ?>
              <?php

              foreach ( $piece as $airport ) {


                if ( isset( $airport[ 'name' ] ) && !empty( $airport[ 'name' ] ) ) {

                  ?>
              <a class="dropdown-header" href="javascript:void(0)" style="cursor: auto;curser:none;border: none;color: #ffff;font-weight: bold;"> <span class="spans" style="font-size: 15px;">
              <?=$airport['name']?>
              </span> </a>
              <?php

              }

              $airportids = explode( ',', $airport[ 'ar_id' ] );

              $airport_titles = explode( '&&', $airport[ 'title' ] );

              foreach ( $airportids as $key => $airport_id ) {

                ?>
              <a class="dropdown-item" href="<?= $GLOBALS['Pagelinks'][$GLOBALS['writelink']['airport']][$airport_id] ?>">
              <?=$airport_titles[$key]?>
              </a>
              <?php

              }

              }

              ?>
              <?php

              }

              ?>
            </div>
          </li>
          <li class="nav-item"><a class="nav-link" href="<?=$defaultLinks['ourfleet']?>">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU94']?>
            </a></li>
          <li class="nav-item"><a class="nav-link" href="<?=$defaultLinks['faq']?>">
            <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU95']?>
            </a></li>
          <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" data-toggle="dropdown" href="javascript:void(0)"><img src="<?= $GLOBALS['weburl']; ?>images/currency_icon_white.png" width="22" height="22" loading="eager" alt="currency_icon_white - Grandlane"/>
            <?= $_SESSION['currency'] ?>
            </a>
            <div class="dropdown-menu">
              <?php

              foreach ( $GLOBALS[ 'currency' ] as $key => $lang ) {

                ?>
              <a onclick="changeCurrency('<?= $key ?>')" class="dropdown-item" href="javascript:void()">
              <?= $lang ?>
              </a>
              <?php } // $$$$$ Keep the disabled-refresh fallback valid when short_open_tag is off. ?>
            </div>
          </li>
          <li class="nav-item dropdown"> <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="javascript:void(0)"><img src="<?= $GLOBALS['weburl']; ?>images/language_icon_white.png" width="22" height="22" loading="eager" alt="language_icon_white - Grandlane"/>
            <?= $CCpu->lang ?>
            </a>
            <div class="dropdown-menu">
              <?php // $$$$$ Keep the disabled-refresh fallback valid when short_open_tag is off.

              $ArrLangs = get_list_lang_public();

              foreach ( $ArrLangs[ 'lang' ] as $code => $Data ) {

                if ( $Data[ 'cur_lang' ] == 1 ) {

                  $langact = $Data[ 'code' ];

                  continue;

                }

                ?>
              <a class="dropdown-item" href="<?=$Data['href']?>">
              <?= $code ?>
              <span><img src="<?= $GLOBALS['imageurl'].'flag/'.$code.'.png' ?>" width="20" height="15" loading="eager" alt="Country Flag - Grandlane"/></span> </a>
              <?php // $$$$$ Keep the disabled-refresh fallback valid when short_open_tag is off.

              }

              ?>
            </div>
          </li>
          <?php

          if ( isset( $_SESSION[ 'user' ] ) ) {

            echo '<li class="nav-item"><a class="nav-link sign-btn" href="' . $defaultLinks[ 'myride' ] . '">My Ride</a></li>';

          } else {

            echo '<li class="nav-item"><a class="nav-link sign-btn" href="' . $defaultLinks[ 'signin' ] . '">' . $GLOBALS[ 'ar_define_langterms' ][ 'MSG_ALL_GTSCU97' ] . '</a></li>';

          }

          ?>
        </ul>
      </div>
    </div>
  </nav>
</header>
<div class="contact-sticky"> <a href="tel:+41788285835"><img src="<?= $GLOBALS['weburl']; ?>images/call-sticky.png" width="55" height="55" loading="eager" alt="+41 7882 85 835 - Call Grandlane Transfer" /></a> <a href="https://wa.me/41788285835" target="_blank"><img src="<?= $GLOBALS['weburl']; ?>images/whatsapp.png" width="55" height="55" loading="eager" alt="Whatsapp - Grandlane" /></a> <a href="mailto:info@grandlanetransfer.com" target="_blank"><img src="<?= $GLOBALS['weburl']; ?>images/email-icon-grandlane.png" width="55" height="55" loading="eager" alt="Email - Grandlane" /></a> </div>
