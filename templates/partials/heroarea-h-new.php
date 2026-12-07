<?php $layout->push('aftercsshead'); ?>

<?php
// $$$$$ Refresh-only booking labels resolve from a page-neutral contract while legacy dictionary fields remain unchanged.
$refreshContent = is_array($refreshContent ?? null)
    ? $refreshContent
    : (is_array($homeContent ?? null) ? $homeContent : ['terms' => []]); // $$$$$ Preserve compatibility with older refresh template calls.
$homeBookingTerm = static function (string $key, string $fallback) use ($refreshContent): string {
    $value = $refreshContent['terms'][$key]['value'] ?? $fallback;
    return htmlspecialchars(html_entity_decode((string) $value, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
};
?>
<link href="<?php echo $GLOBALS['weburl']; ?>css/form.css" rel="stylesheet" async="async" as="preload" type="text/css"/>

<?php $layout->end(); ?>

<?php
// $$$$$ Home figma test first-paint defaults; original booking fields remain in place for compatibility.
$glHomeFigmaTest = !empty($home_figma_test);
$glDefaultBookingDate = $glHomeFigmaTest ? date('d/m/Y', strtotime('+1 day')) : date('d/m/Y');
$glDefaultBookingHour = date('H');
$glDefaultBookingMinute = str_pad((string) ((round(((int) date('i')) / 5) * 5) % 60), 2, '0', STR_PAD_LEFT);
$glDefaultBookingTime = $glDefaultBookingHour . ':' . $glDefaultBookingMinute;
$glDefaultBookingTimeLabel = date('g:i A', strtotime($glDefaultBookingTime));
?>







    <div class="BookingFrom clearfix">

        <ul class="nav nav-tabs">

          <li class="nav-item">

            <a class="nav-link active" data-toggle="tab" href="#OneWay"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU51']?></a>

          </li>

          <li class="nav-item">

            <a class="nav-link" data-toggle="tab" href="#ByHour"><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU59']?></a>

          </li>

        </ul>



        <!-- Tab panes -->

        <div class="tab-content">

            <div class="tab-pane active" id="OneWay">

                <form id="one-Way-Cont" action="">

                    <input type="hidden"  id="one_pick" value="" name="one_pick">

                    <div class="form-group">
<i class="canel-txt remove"><a href="javascript:void(0);" tabindex="0">Cancel</a></i>
                     <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU60']?></label>

                     <input id="autocomplete_pickup"  value="" onFocus="geolocatePickup();"  onFocusout="saveDataForm( 'one_way' , 'pickup' , $(this).val() )"  type="text" class="pickup form-control" placeholder="<?= $homeBookingTerm('booking_location_placeholder', 'Address, airport, hotel,...'); ?>"  />                             

                     <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/location.svg" alt="Pickup and drop-off Location - Grandlane"/></span>

                    </div>

                    <div class="form-group">
<i class="canel-txt remove"><a href="javascript:void(0);" tabindex="0">Cancel</a></i>
                        <input type="hidden"  id="one_des" value="" name="one_des">

                         <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU53']?></label>                             

                         <input id="autocomplete_destination" value="" onFocus="geolocateDestination()"  onFocusout="saveDataForm( 'one_way','destination',$(this).val() )" type="text" placeholder="<?= $homeBookingTerm('booking_location_placeholder', 'Address, airport, hotel,...'); ?>" class="destionation form-control"/>

                         <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/location.svg" alt="Pickup and drop-off Location - Grandlane"/></span>

                    </div>

                    <div class="form-group datediv">

                     <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU62']?></label>

                     <input type="text" id="datetimepicker1" name="date_oneway"   value="<?php echo $glDefaultBookingDate; ?>"  placeholder="" class="date form-control" autocomplete="off"/>                            

                     <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/calendar.svg" alt="Date and Time - Book Grandlane"/></span>

                    </div>                              

                    <div class="form-group mobiledate<?= $glHomeFigmaTest ? ' is-time-combined' : ''; ?>">

                        <div class="form-row">

                            <div class="col">

                                <label> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU63']?></label>

                                <input  type="hidden" value="" name="time_oneway"  id="datetimepicker2" style="display:none"  onclick="format()" readonly class="time"/>

                                <select name="hour_oneway"  onchange="giveVal('one_way','hours',$('#getsshourss').val())" class="time newhours form-control" id="getsshourss">

                                        <option  hidden value=""><?php  //echo $hourplace; ?> </option>

                                    <option value="00">12 AM (00:00)</option>

                                        <option <?= $glHomeFigmaTest && $glDefaultBookingHour === '01' ? 'selected' : ''; ?> value="01">1 AM (01:00)</option>

                                        <option value="02">2 AM (02:00)</option>

                                        <option value="03">3 AM (03:00)</option>

                                        <option value="04">4 AM (04:00)</option>

                                        <option value="05">5 AM (05:00)</option>

                                        <option value="06">6 AM (06:00)</option>

                                        <option value="07">7 AM (07:00)</option>

                                        <option value="08">8 AM (08:00)</option>

                                        <option value="09">9 AM (09:00)</option>

                                        <option value="10">10 AM (10:00)</option>

                                        <option value="11">11 AM (11:00)</option>

                                        <option value="12">12 PM (12:00)</option>

                                        <option value="13">1 PM (13:00)</option>

                                        <option value="14">2 PM (14:00)</option>

                                        <option value="15">3 PM (15:00)</option>

                                        <option value="16">4 PM (16:00)</option>

                                        <option value="17">5 PM (17:00)</option>

                                        <option value="18">6 PM (18:00)</option>

                                        <option value="19">7 PM (19:00)</option>

                                        <option value="20">8 PM (20:00)</option>

                                        <option value="21">9 PM (21:00)</option>

                                        <option value="22">10 PM (22:00)</option>

                                        <option value="23">11 PM (23:00)</option>

                                    </select>  

                                <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Date and Time of your booking - Grandlane"/></span>

                            </div>

                            <div class="col">

                                <label> <?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU64']?></label>

                                <input type="text" onchange="" id="datetimepickerX" style="display:none" readonly   onclick="format()"class="time"/>



                                <select name="min_oneway"  onchange="giveVal('one_way','mins',$('#minutesdsd1').val())" class="time mints form-control" id="minutesdsd1" >

                                    <option hidden value=""><?php // echo $min; ?></option>

                                    <option value="00">00</option>

                                    <option value="05">05</option>

                                    <option value="10">10</option>

                                    <option value="15">15</option>

                                    <option value="20">20</option>

                                    <option value="25">25</option>

                                    <option value="30">30</option>

                                    <option value="35">35</option>

                                    <option value="40">40</option>

                                    <option value="45">45</option>

                                    <option value="50">50</option>

                                    <option value="55">55</option>

                                </select>

                                <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Time of your booking - Grandlane"/></span>

                            </div>                                                                                 

                        </div>

                        <?php if ($glHomeFigmaTest): ?>
                            <div class="gl-time-combo-wrap">
                                <label for="gl-time-oneway"><?= $homeBookingTerm('booking_time', 'Time'); ?></label>
                                <input type="text" id="gl-time-oneway" class="gl-time-combo form-control" value="<?= htmlspecialchars($glDefaultBookingTimeLabel, ENT_QUOTES, 'UTF-8'); ?>" data-time-value="<?= htmlspecialchars($glDefaultBookingTime, ENT_QUOTES, 'UTF-8'); ?>" readonly aria-label="Time">
                                <span class="form-icon gl-time-combo-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Time of your booking - Grandlane"/></span>
                            </div>
                        <?php endif; ?>

                    </div>                                  

                     <button type="button" class="btn-orange w-100" onclick="control_type_reservation( 'one_way' )"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU65']; // $homeBookingTerm('booking_search', 'Search'); ?></button><!-- $$$$$ Active-language booking action. -->

                </form>

            </div>

            <!-- Hour Tab -->

            <div class="tab-pane fade" id="ByHour">

                <form id="hourly-Cont" action="">
                    
                    <input type="hidden"  id="pick_hour" value="" name="pick_hour">

                    <div class="form-group">
<i class="canel-txt remove"><a href="javascript:void(0);" tabindex="0">Cancel</a></i>
                         <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU52']?></label>                             

                         <input type="text" id="autocomplete_PickupHourly" value="" onFocus="geolocatePickupHourly();" onFocusout="saveDataForm( 'hourly' , 'pickup' , $(this).val() )" class="pickup form-control"/>

                        

                         <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/location.svg" alt="Pickup and Drop-off Location of your booking - Grandlane"/></span>

                    </div>

                    <div class="form-group">
<i class="canel-txt remove"><a href="javascript:void(0);" tabindex="0">Cancel</a></i>
                     <label><?= $homeBookingTerm('booking_duration', 'Duration'); ?></label>

                     <!-- <input type="text" class="form-control" placeholder="2 hours"> -->

                        <select onchange="giveVal('hourly','deadline',$('#deadline').val())"  class="deadline form-control" id="deadline">

                                    <?

                                    for($i=2;$i<=24;$i++){

                                        $s = '';

                                        if( isset($_SESSION['hourly']['deadline']) && $_SESSION['hourly']['deadline'] == $i ) {

                                            $s = 'selected';

                                        }   

                                        ?>

                                        <option <?=$s?> value="<?=$i?>"> <?=$i?> </option>

                                        <?

                                    }

                                    ?>

                        </select>

                     <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Time of your booking - Grandlane"/></span>

                    </div>

                    <div class="form-group datediv">

                         <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU54']?></label>

                         <!-- <input type="text" class="form-control" placeholder="Sun, Aug 21, 2022"> -->

                         <input type="text" id="datetimepicker3" class="form-control"  readonly class="date" value="<?= $glHomeFigmaTest ? htmlspecialchars($glDefaultBookingDate, ENT_QUOTES, 'UTF-8') : ''; ?>" placeholder="Sun, Aug 21, 2022"/>

                         <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/calendar.svg" alt="Date of your booking - Grandlane"/></span>

                    </div>

                    <div class="form-group mobiledate<?= $glHomeFigmaTest ? ' is-time-combined' : ''; ?>">

                        <div class="form-row">

                            <div class="col">

                                <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU55']?> </label>

                                <input type="text" id="datetimepicker4" style="display:none;" onclick="format()" readonly class="time form-control"/>

                                <select name=""  onchange="giveVal('hourly','hours',$(#getsshourss1).val())" class="time form-control" id="getsshourss1">        

                                        <option  hidden value=""><?php  //echo $hourplace; ?> </option>

                                        <option value="00">12 AM (00:00)</option>

                                        <option value="01">1 AM (01:00)</option>

                                        <option value="02">2 AM (02:00)</option>

                                        <option value="03">3 AM (03:00)</option>

                                        <option value="04">4 AM (04:00)</option>

                                        <option value="05">5 AM (05:00)</option>

                                        <option value="06">6 AM (06:00)</option>

                                        <option value="07">7 AM (07:00)</option>

                                        <option value="08">8 AM (08:00)</option>

                                        <option value="09">9 AM (09:00)</option>

                                        <option value="10">10 AM (10:00)</option>

                                        <option value="11">11 AM (11:00)</option>

                                        <option value="12">12 PM (12:00)</option>

                                        <option value="13">1 PM (13:00)</option>

                                        <option value="14">2 PM (14:00)</option>

                                        <option value="15">3 PM (15:00)</option>

                                        <option value="16">4 PM (16:00)</option>

                                        <option value="17">5 PM (17:00)</option>

                                        <option value="18">6 PM (18:00)</option>

                                        <option value="19">7 PM (19:00)</option>

                                        <option value="20">8 PM (20:00)</option>

                                        <option value="21">9 PM (21:00)</option>

                                        <option value="22">10 PM (22:00)</option>

                                        <option value="23">11 PM (23:00)</option>

                                    </select>       

                                <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Date and Time of your booking - Grandlane"/></span>

                            </div>

                            <div class="col">

                                <label><?=$GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU56']?> </label>

                                <input type="text" id="datetimepicker5" style="display:none;" onclick="format()" readonly class="time"/>

                                <select name=""  onchange="giveVal('hourly','hours',$(#minutesdsd).val())" class="time form-control" id="minutesdsd">

                                    <option hidden value=""></option>

                                    <option value="00">00</option>

                                    <option value="05">05</option>

                                    <option value="10">10</option>

                                    <option value="15">15</option>

                                    <option value="20">20</option>

                                    <option value="25">25</option>

                                    <option value="30">30</option>

                                    <option value="35">35</option>

                                    <option value="40">40</option>

                                    <option value="45">45</option>

                                    <option value="50">50</option>

                                    <option value="55">55</option>

                                </select>       

                                <span class="form-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Booking Time"/></span>

                            </div>

                         </div>

                        <?php if ($glHomeFigmaTest): ?>
                            <div class="gl-time-combo-wrap">
                                <label for="gl-time-hourly"><?= $homeBookingTerm('booking_time', 'Time'); ?></label>
                                <input type="text" id="gl-time-hourly" class="gl-time-combo form-control" value="<?= htmlspecialchars($glDefaultBookingTimeLabel, ENT_QUOTES, 'UTF-8'); ?>" data-time-value="<?= htmlspecialchars($glDefaultBookingTime, ENT_QUOTES, 'UTF-8'); ?>" readonly aria-label="Time">
                                <span class="form-icon gl-time-combo-icon"><img src="<?= $GLOBALS['weburl'] ?>images/time1.svg" alt="Time of your booking - Grandlane"/></span>
                            </div>
                        <?php endif; ?>

                    </div>                      

                    <button type="button" class="btn-orange w-100" onclick="control_type_reservation( 'hourly' )"><?= $GLOBALS['ar_define_langterms']['MSG_ALL_GTSCU65']; //$homeBookingTerm('booking_search', 'Search'); ?></button><!-- $$$$$ Active-language booking action. -->

                </form>

            </div>

        </div>

    </div>      



<table class="hidden" id="addresspickup">

  <tr>

    <td class="label">Street address</td>

    <td class="slimField"> <input class="field" id="street_numberPickup" disabled="true"/> </td>

    <td class="wideField" colspan="2"> <input class="field" id="routePickup" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">City</td>

    <td class="wideField" colspan="3"> <input class="field" id="localityPickup" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">State</td>

    <td class="slimField"> <input class="field" id="administrative_area_level_1Pickup" disabled="true"/> </td>

    <td class="label">Zip code</td>

    <td class="wideField"> <input class="field" id="postal_codePickup" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">Country</td>

    <td class="wideField" colspan="3"> <input class="field" value="<?= ($_SESSION['country']['pick'])??''; ?>" type="text" id="countryPickup" disabled="true"/> </td>

  </tr>

</table>





<table class="hidden" id="addressdestination">

  <tr>

    <td class="label">Street address</td>

    <td class="slimField"> <input class="field" id="street_numberDestination" disabled="true"/> </td>

    <td class="wideField" colspan="2"> <input class="field" id="routeDestination" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">City</td>

    <td class="wideField" colspan="3"> <input class="field" id="localityDestination" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">State</td>

    <td class="slimField"> <input class="field" id="administrative_area_level_1Destination" disabled="true"/> </td>

    <td class="label">Zip code</td>

    <td class="wideField"> <input class="field" id="postal_codeDestination" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">Country</td>

    <td class="wideField" colspan="3"> <input class="field" id="countryDestination" value="" disabled="true"/> </td>

  </tr>

</table>



<table class="hidden" id="addresshourly">

  <tr>

    <td class="label">Street address</td>

    <td class="slimField"> <input class="field" id="street_numberPickupHourly" disabled="true"/> </td>

    <td class="wideField" colspan="2"> <input class="field" id="routePickupHourly" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">City</td>

    <td class="wideField" colspan="3"> <input class="field" id="localityPickupHourly" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">State</td>

    <td class="slimField"> <input class="field" id="administrative_area_level_1PickupHourly" disabled="true"/> </td>

    <td class="label">Zip code</td>

    <td class="wideField"> <input class="field" id="postal_codePickupHourly" disabled="true"/> </td>

  </tr>

  <tr>

    <td class="label">Country</td>

    <td class="wideField" colspan="3"> <input class="field" id="countryPickupHourly" disabled="true"/> </td>

  </tr>

</table>

<?php

// print_r($this);die;

$layout->push('afterscriptsbottom');



echo $layout->fetch('partials/commonbookingjs1');



$layout->end(); ?>

    
