

	<script>

		$(function() {

			<?

				$StartDate = get_start_min_date_reserve();

				$ArrAccessTime = array();			

				for( $h = 0; $h < 24; $h++ ) {

					$zh = '';

					if($h<10){

						$zh = '0';

					}				

					$ArrAccessTime[] = "'".$h. ':' . "00'";

				}

				$minutes = array();

				for( $m=0 ; $m<60 ; $m+=5 ){

					if($m<10){

						$minutes[] = "'00:0".$m."'";

					}else{

						$minutes[] = "'00:".$m."'";

					}

				}

			?>			

			$( '#datetimepicker1' ).datetimepicker({

				timepicker : false ,

				format : 'd/m/Y' ,



				minDate : '<?=$StartDate['min_date']?>' ,

				closeOnDateSelect: true,

				onSelectDate: function( date , $input ) {

					$( '#datetimepicker2' ).val('');

					start_time_one_way( $input.val() );

					saveDataForm( 'one_way' , 'date' , $input.val() );



		        },

			});

			

			function start_time_one_way( date ) {

			 	var fd = new FormData;

	            fd.append( 'task' , 'start_time_one_way');

	            fd.append( 'date' , date );

	            

	            ajaxSend( fd , function ( callback ) {

	            	try {

	            		

	            		var data = JSON.parse( callback );

	            		

	            		$( '#datetimepicker2' ).datetimepicker( 'destroy' );

	            		$( '#datetimepicker2' ).datetimepicker({

							datepicker : false,

							timepicker : true,

							format : 'H' ,

                            step : 30,

							minTime : data['min_time'] ,

							allowTimes:[ <?=implode( ',' , $ArrAccessTime )?> ] ,

							onSelectTime: function( date , $input ) {									

								saveDataForm( 'one_way' , 'hours' , $input.val() );

					        },

						});

						$( '#datetimepickerX' ).datetimepicker( 'destroy' );

						$( '#datetimepickerX' ).datetimepicker({

							datepicker : false,

							timepicker : true,

							format : 'i' ,

							allowTimes:[ <?=implode( ',' , $minutes )?> ] ,

							onSelectTime: function( date , $input ) {									

								saveDataForm( 'one_way' , 'mins' , $input.val() );

					        },

						});



						

	             	} catch (e) {

	             		console.log( e );

	             	};

	        	}, true );

	        }				

	

			$('#datetimepicker3').datetimepicker({

				timepicker : false,

				format : 'd/m/Y',

				minDate : '<?=$StartDate['min_date']?>' ,

				onSelectDate: function( date , $input ) {

					$( '#datetimepicker4' ).val('');

					start_time_hourly( $input.val() );

					saveDataForm( 'hourly' , 'date' , $input.val() );

		        },

			});



			function start_time_hourly( date ) {

			 	var fd = new FormData;

	            fd.append( 'task' , 'start_time_hourly');

	            fd.append( 'date' , date );

	            

	            ajaxSend( fd , function ( callback ) {

	            	try{

	            		var data = JSON.parse( callback );

	            		

	            		$( '#datetimepicker4' ).datetimepicker( 'destroy' );

	            		$( '#datetimepicker4' ).datetimepicker({

							datepicker : false,

							timepicker : true,

							format : 'H' ,

							minTime : data['min_time'] ,

							allowTimes:[ <?=implode( ',' , $ArrAccessTime )?> ] ,

							onSelectTime: function( date , $input ) {

								console.log( $input.val() );

								saveDataForm( 'hourly' , 'hours' , $input.val() );

					        },

						});

						$( '#datetimepicker5' ).datetimepicker( 'destroy' );

						$( '#datetimepicker5' ).datetimepicker({

							datepicker : false,

							timepicker : true,

							format : 'i' ,

							

							allowTimes:[ <?=implode( ',' , $minutes )?> ] ,

							onSelectTime: function( date , $input ) {									

								saveDataForm( 'hourly' , 'mins' , $input.val() );

					        },

						});

						

	             	} catch (e) {

	             		console.log( e );

	             	};

	        	}, true );

	        }

	    		  

		

			$('#one-way').on('click', function() {

				$('#one-Way-Cont').show();

				$('#hourly-Cont').hide();

				$('#hourly').css('color', '#ff');

				$('#one-way').addClass("active-button");

				$('#hourly').removeClass("active-button");

			});

			

			$('#hourly').on('click', function() {

				$('#one-Way-Cont').hide();

				$('#hourly-Cont').show();

				$('#hourly').addClass("active-button");

				$('#one-way').removeClass("active-button");

			});

		});

				

		var componentForm = {

	        street_number: 'short_name',

	        route: 'long_name',

	        locality: 'long_name',

	        administrative_area_level_1: 'short_name',

	        country: 'long_name',

	    	postal_code: 'short_name'

	    };

		

	    function initAutocompletePickupHourly() {

	        autocompletePickupHourly = new google.maps.places.Autocomplete( ( 

			document.getElementById( 'autocomplete_PickupHourly' ) ) , { types: ['geocode']} );

	        autocompletePickupHourly.addListener('place_changed', fillInAddressPickupHourly);

	        autocompletePickupHourly.setComponentRestrictions( { 'country': ['che','de','fr','it','aut'] } );

	    }

		

	    function fillInAddressPickupHourly() {

	        var place = autocompletePickupHourly.getPlace();

			

			

			

	        

	        saveDataForm( 'hourly' , 'pickup_lat' , place.geometry.location.lat() );

	        saveDataForm( 'hourly' , 'pickup_lng' , place.geometry.location.lng() );

	        

	        for (var component in componentForm) {

	          document.getElementById(component+'PickupHourly').value = '';

	          document.getElementById(component+'PickupHourly').disabled = false;

	        }

	        

	        for (var i = 0; i < place.address_components.length; i++) {

	          var addressType = place.address_components[i].types[0];

	          if (componentForm[addressType]) {

	            var val = place.address_components[i][componentForm[addressType]];

	            document.getElementById(addressType+'PickupHourly').value = val;

	          }

	        }

	    }

	

	    function geolocatePickupHourly() {

	        if ( navigator.geolocation ) { 

	        	navigator.geolocation.getCurrentPosition(function(position) {

	            var geolocation = {

	              lat: position.coords.latitude,

	              lng: position.coords.longitude

	            };

	            var circle = new google.maps.Circle({

	              center: geolocation,

	              radius: position.coords.accuracy

	            });

	            autocompletePickupHourly.setBounds(circle.getBounds());

	          });

	        }

	    }



	    function initAutocompleteDestination() {

	        autocompleteDestination = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_destination' ) ) , { types: ['geocode'] } );

	        autocompleteDestination.addListener('place_changed', fillInAddressDestination);

	        autocompleteDestination.setComponentRestrictions( { 'country': ['che','de','fr','it','aut'] } );  <?/*{ 'country': ['che'] }*/?>

	    }

	

	    function fillInAddressDestination() {

	        var place = autocompleteDestination.getPlace();

	        

	        saveDataForm( 'one_way' , 'destination_lat' , place.geometry.location.lat() );

	        saveDataForm( 'one_way' , 'destination_lng' , place.geometry.location.lng() );

	        

	        for (var component in componentForm) {

	          document.getElementById(component+'Destination').value = '';

	          document.getElementById(component+'Destination').disabled = false;

	        }

	        

	        for (var i = 0; i < place.address_components.length; i++) {

	          	var addressType = place.address_components[i].types[0];

	          	if (componentForm[addressType]) {

	            	var val = place.address_components[i][componentForm[addressType]];

	            	document.getElementById(addressType+'Destination').value = val;

	          	}

	        }

	    }

	

	    function geolocateDestination() {

	        if ( navigator.geolocation ) { 

	        	navigator.geolocation.getCurrentPosition(function(position) {

	            var geolocation = {

	              lat: position.coords.latitude,

	              lng: position.coords.longitude

	            };

	            var circle = new google.maps.Circle({

	              center: geolocation,

	              radius: position.coords.accuracy

	            });

	            autocompleteDestination.setBounds(circle.getBounds());

	          });

	        }

	    }	

	    var placeSearchPickup, autocompletePickup;

	    function initAutocompletePickup() {	    	

	      	initAutocompleteDestination();

	      	initAutocompletePickupHourly();

	      	initialize();

	      	

	        autocompletePickup = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_pickup' ) ) , { types: ['geocode'] } );

	        autocompletePickup.addListener('place_changed', fillInAddressPickup);

	       autocompletePickup.setComponentRestrictions( { 'country': ['che','de','fr','it','aut'] } );

	    }

		

	    function fillInAddressPickup() {

	        var place = autocompletePickup.getPlace();        

	        saveDataForm( 'one_way' , 'pickup_lat' , place.geometry.location.lat() );

	        saveDataForm( 'one_way' , 'pickup_lng' , place.geometry.location.lng() );

	        

	        for (var component in componentForm) {

	          document.getElementById(component+'Pickup').value = '';

	          document.getElementById(component+'Pickup').disabled = false;

	        }

	        

	        for (var i = 0; i < place.address_components.length; i++) {

	          var addressType = place.address_components[i].types[0];

	          if (componentForm[addressType]) {

	            var val = place.address_components[i][componentForm[addressType]];

	            document.getElementById(addressType+'Pickup').value = val;

	          }

	        }

	    }

	

	    function geolocatePickup() {

	        if ( navigator.geolocation ) { 

	        	navigator.geolocation.getCurrentPosition(function(position) {

	            var geolocation = {

	              lat: position.coords.latitude,

	              lng: position.coords.longitude

	            };

	            var circle = new google.maps.Circle({

	              center: geolocation,

	              radius: position.coords.accuracy

	            });

	            autocompletePickup.setBounds(circle.getBounds());

	          });

	        }

	    }



		function initialize() {

			directionsDisplay = new google.maps.DirectionsRenderer();

            var chicago = new google.maps.LatLng( 47.0246391 , 28.8323551 );



            var myOptions = {

                zoom:6,

                mapTypeId: google.maps.MapTypeId.ROADMAP,

                center: chicago

        	}

            map = new google.maps.Map( document.getElementById("map_canvas") , myOptions );

            directionsDisplay.setMap( map ); 

        }

        

        function calcRoute( start , end , type ) {

        	

        	var total_distance = 0;

          	var total_duration = 0;

			

			var directionsService = new google.maps.DirectionsService();

            var request = {

                origin:start, 

                destination:end,

                travelMode: google.maps.DirectionsTravelMode.WALKING

            };

            directionsService.route(request, function( result , status ) {

                if (status == google.maps.DirectionsStatus.OK) {

                	

                    directionsDisplay.setDirections( result );

                    

                    var route = result.routes[0];

                    for ( var i = 0; i < route.legs.length; i++ ) {

                        total_distance += route.legs[i].distance.value;

                        total_duration += route.legs[i].duration.value;

                    }

                   

                    

                    total_distance = total_distance / 1000;                  

                    saveDataForm( type , 'total_distance_km' , total_distance.toFixed(2) );

                    saveDataForm( type , 'total_duration' , total_duration );

                }

                

                if (status == google.maps.DirectionsStatus.ZERO_RESULTS) {

                    console.log('1');

                }

                if (status == google.maps.DirectionsStatus.NOT_FOUND) {

                    console.log('2');

                }

                if (status == google.maps.DirectionsStatus.MAX_WAYPOINTS_EXCEEDED) {

                    console.log('3');

                }

                

                <?/*console.log( 'Map - ' + status );*/?>

                

                if (status == google.maps.DirectionsStatus.INVALID_REQUEST || 

                	status == google.maps.DirectionsStatus.OVER_QUERY_LIMIT || 

                	status == google.maps.DirectionsStatus.REQUEST_DENIED || 

                	status == google.maps.DirectionsStatus.UNKNOWN_ERROR ) {

                    console.log('4');

                }

                

	            if( parseFloat( total_distance ) < 10 ) {

	            	show( '<?=$GLOBALS['ar_define_langterms']['MSG_ALL_DISTANCE_LESS_10KM']?>' );

	            	loader_destroy();

	            	return false;

	            }

            });

            

            setTimeout( function() {

            	send_type_reservation( type );

            },300);

        }

        

        

        function control_type_reservation( type ) {

			

            var error = false;

            

            if( type == 'one_way' ) {

            	var autocomplete_pickup = $.trim( $( '#autocomplete_pickup' ).val() );

            	var autocomplete_destination = $.trim( $( '#autocomplete_destination' ).val() );

            	var datetimepicker1 = $.trim( $( '#datetimepicker1' ).val() );

            	var datetimepicker2 = $.trim( $( '#datetimepicker2' ).val() );

            	var datetimepickerX = $.trim( $( '#datetimepickerX' ).val() );

            	

            	if( autocomplete_pickup.length == 0 ) {

            		error = accent( $( '#autocomplete_pickup' ) );

            	}

            	if( autocomplete_destination.length == 0 ) {

            		error = accent( $( '#autocomplete_destination' ) );

            	}

            	if( datetimepicker1.length == 0 ) {

            		error = accent( $( '#datetimepicker1' ) );

            	}

            	if( datetimepicker2.length == 0 ) {

            		error = accent( $( '#datetimepicker2' ) );

            	}

            	if( datetimepickerX.length == 0 ) {

            		error = accent( $( '#datetimepickerX' ) );

            	}

            	

            	if( error ) {

	            	return false;

	            }

            

            	loader();

            	calcRoute( autocomplete_pickup , autocomplete_destination , type );

            	return false;

            }

            

            if( type == 'hourly' ) {

            	var autocomplete_PickupHourly = $.trim( $( '#autocomplete_PickupHourly' ).val() );

            	var deadline = $.trim( $( '#deadline' ).val() );

            	var datetimepicker3 = $.trim( $( '#datetimepicker3' ).val() );

            	var datetimepicker4 = $.trim( $( '#datetimepicker4' ).val() );

            	var datetimepicker5 = $.trim( $( '#datetimepicker5' ).val() );

            	

            	if( autocomplete_PickupHourly.length == 0 ) {

            		error = accent( $( '#autocomplete_PickupHourly' ) );

            	}

            	if( deadline == 0 ) {

            		error = accent( $( '#deadline' ) );

            	}

            	if( datetimepicker3.length == 0 ) {

            		error = accent( $( '#datetimepicker3' ) );

            	}

            	if( datetimepicker4.length == 0 ) {

            		error = accent( $( '#datetimepicker4' ) );

            	}

            	if( datetimepicker5.length == 0 ) {

            		error = accent( $( '#datetimepicker5' ) );

            	}

            }

            

            if( error ) {

            	return false;

            }

            

            loader();

            send_type_reservation( type );

		}

		

		

		

		function send_type_reservation( type ) {

			

            var fd = new FormData;

            fd.append( 'task' , 'type_reservation');

            fd.append( 'type' , type );

            

            ajaxSend( fd , function (callback) {

            	

            	try{

            		var data = JSON.parse(callback);

                         

                    show( data['text'] );

     

                    if (data['type'] === 'ok') {

                         setTimeout(function () {

                             location.href = "<?=$GLOBALS['defaultLinks']['ajax']?>";

                         }, 2500);

            		} else {

            			loader_destroy();

            		}

            		

             	} catch (e) {

             		console.log( e );

             	};

        	}, true );

			

		}

		

		var map;

      	var availableTags = [];

        var apended_ids = [];

      function getData()

      	{ 

		var availableTags = [];

		var apended_ids = [];

		var radius  = parseInt(1) * 1000;

		var geocoder    = new google.maps.Geocoder();

		var input = document.getElementById('autocomplete_pickup');

		var addr = $("#autocomplete_pickup").val();



        geocoder.geocode({'address': addr}, function(results, status) {

	       if (status === 'OK')

	       {

	           var selLocLat   = 0;

	         	var  selLocLng   = 0;

	          	var pyrmont = new google.maps.LatLng(selLocLat, selLocLng);



	            map = new google.maps.Map(document.getElementById('autocomplete_pickup'), {

	                center: pyrmont,

	                zoom: 11

	            });

	           	var service = new google.maps.places.PlacesService(map);

	           	service.getDetails({

	        		placeId: results[0].place_id

	    		}, function (place, status) {



		        if (status === google.maps.places.PlacesServiceStatus.OK) {

		            var place_id = place.place_id;

		            var place_icon = place.icon;

		            var vicinity = place.vicinity;

		            var name = place.name;

		            var formatted_address = place.formatted_address;

		            var lat = place.geometry.location.lat();

		            var lng = place.geometry.location.lng();

		            var selLocLat   = lat;

		            var  selLocLng   = lng;

		            var pyrmont = new google.maps.LatLng(selLocLat, selLocLng);

		            map = new google.maps.Map(document.getElementById('autocomplete_pickup'), {

		            center: pyrmont,

		            zoom: 11

		            });

		            var service = new google.maps.places.PlacesService(map);

		            var request = {

		            radius: radius,

					 travelMode: google.maps.DirectionsTravelMode.WALKING

		            location: map.getCenter(),



		            };

		            service.nearbySearch(request, function(results, status){

			           $("#my_result").html("");

			           if(!$('#'+place_id).length){

			         

						}

				        if(place_icon.indexOf("geocode")<1)

				        {

				           availableTags.push( { label: name+", "+vicinity, value: name+", "+vicinity,id:place_id,img:place_icon });

				          apended_ids.push(place_id);

				        }

			         

			           callback(results, status,availableTags,apended_ids);

		        	});

		        } 

				});

	    	}

    	});      

      }

	  

	  function callback(results, status,availableTags,apended_ids)

       {

         if (status == google.maps.places.PlacesServiceStatus.OK)

        	{

          for (var i = 0; i < results.length; i++)

          {

             if(!$('#'+results[i].place_id).length && i<=4  ){            

              	if(jQuery.inArray(results[i].place_id, apended_ids) != -1) {				   

				} else {

				  	if(results[i].icon.indexOf("geocode")<1)

				  	{

				    	availableTags.push({  label: results[i].name+", "+results[i].vicinity, value: results[i].name+", "+results[i].vicinity,id:results[i].place_id ,img:results[i].icon});

				                apended_ids.push(results[i].place_id);

				  	}

				} 

 

             }

             

              

          }          



          	$( "#autocomplete_pickup" ).autocomplete({

		      	source: function(a,b){

		         b(availableTags)



		      },

		      minLength: 2,

		      html: true,

		      open: function(event, ui) {

		       $(".ui-autocomplete").css("z-index", 1000);

		    },

		      select: function( event, ui ) {       

		       

		      }

		    }).autocomplete( "instance" )._renderItem = function( ul, item ) {

		        return $( "<li><div><img src='"+item.img+"'><span>"+item.value+"</span></div></li>" ).appendTo( ul );

		      };

		 

		   

		        }

       

       }

	   

	   

	   function getDataNEW()

      { 

        var availableTags = [];

        var apended_ids = [];

        var radius  = parseInt(1) * 1000;

        var geocoder    = new google.maps.Geocoder();

        var input = document.getElementById('autocomplete_destination');

        var addr = $("#autocomplete_destination").val();



        geocoder.geocode({'address': addr}, function(results, status) {



           if (status === 'OK')

           {

	          	var selLocLat   = 0;

	         	var  selLocLng   = 0;

	          	var pyrmont = new google.maps.LatLng(selLocLat, selLocLng);



	                map = new google.maps.Map(document.getElementById('autocomplete_destination'), {

	                    center: pyrmont,

	                    zoom: 11

	                });

	           	var service = new google.maps.places.PlacesService(map);

	           	service.getDetails({

				        placeId: results[0].place_id

				    }, function (place, status) {



			        if (status === google.maps.places.PlacesServiceStatus.OK) {

			            var place_id = place.place_id;

			            var place_icon = place.icon;

			            var vicinity = place.vicinity;

			            var name = place.name;

			            var formatted_address = place.formatted_address;

			            var lat = place.geometry.location.lat();

			            var lng = place.geometry.location.lng();

			            var selLocLat   = lat;

			            var  selLocLng   = lng;

			            var pyrmont = new google.maps.LatLng(selLocLat, selLocLng);

			            map = new google.maps.Map(document.getElementById('autocomplete_destination'), {

			            center: pyrmont,

			            zoom: 11

			            });

			            var service = new google.maps.places.PlacesService(map);

			            var request = {

			            radius: radius,

			            location: map.getCenter(),



			            };

			                    service.nearbySearch(request, function(results, status){

			           $("#my_results").html("");

			           if(!$('#'+place_id).length){          

						}

				        if(place_icon.indexOf("geocode")<1)

				        {

				           availableTags.push( { label: name+", "+vicinity, value: name+", "+vicinity,id:place_id,img:place_icon });

				          apended_ids.push(place_id);

				        }

				         

				           callbackn(results, status,availableTags,apended_ids);

				        });

			        } 

	    		});

    		}

    	});       

      }

	   

	    function callbackn(results, status,availableTags,apended_ids)

       {



         if (status == google.maps.places.PlacesServiceStatus.OK)

        {

          for (var i = 0; i < results.length; i++)

          {

             if(!$('#'+results[i].place_id).length && i<=4  ){

              if(jQuery.inArray(results[i].place_id, apended_ids) != -1) {   

				} else {



				  if(results[i].icon.indexOf("geocode")<1)

				  {

				    	availableTags.push({  label: results[i].name+", "+results[i].vicinity, value: results[i].name+", "+results[i].vicinity,id:results[i].place_id ,img:results[i].icon});

				        apended_ids.push(results[i].place_id);

				  }

				} 

             } 

          }

          



          $( "#autocomplete_destination" ).autocomplete({

		      source: function(a,b){

		         b(availableTags)



		      },

		      minLength: 2,

		      html: true,

		      open: function(event, ui) {

		       $(".ui-autocomplete").css("z-index", 1000);

		    },

		      select: function( event, ui ) {

		       

		       

		      }

		    }).autocomplete( "instance" )._renderItem = function( ul, item ) {

		        return $( "<li><div><img src='"+item.img+"'><span>"+item.value+"</span></div></li>" ).appendTo( ul );

		      };

 

        }       

       }



	</script>

	

	<div class="hidden" id="map_canvas"></div>	



     <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css?v=<?php echo rand(); ?>">

  

  <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" as="script"></script>

  

  <style> .pac-container{ display:none !important;}

	.ui-menu-item img {

    max-width: 28px;}

	.ui-menu-item span {

    padding-left: 10px;}

	.ui-menu .ui-menu-item-wrapper{border-bottom: 1px solid #eee;}

	.ui-widget.ui-widget-content{    max-width: 300px;}

	</style>