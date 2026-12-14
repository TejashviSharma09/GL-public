	<script type="text/javascript" src="<?php echo $GLOBALS['weburl']; ?>js/blocks.js" defer ></script>
	<script type="text/javascript">
		function getDate() {
			  var today = new Date();

			  var followingDay = new Date(today.getTime() + 86400000);
			  var dd = followingDay.getDate();
			  var mm = followingDay.getMonth()+1; //January is 0!
			  var yyyy = followingDay.getFullYear();
			  var hh = today.getHours();
			  var mmm = today.getMinutes();
			  var minutessss = (Math.round(mmm/5) * 5) % 60;
			  if(minutessss==0 || minutessss==5)
			  {
			      minutessss='0'+minutessss;
			  }



			 var hours = today.getHours();
			  var minutes = today.getMinutes();
			   
						var ampm = hours >= 12 ? 'pm' : 'am';
			  hours = hours % 12;
			  hours = hours ? hours : 12; // the hour '0' should be '12'
			 var hoursss='0'+hours;
			  minutes = minutes < 10 ? '0'+minutes : minutes;

			  followingDay = dd + '/' + mm + '/' + yyyy;

			  document.getElementById("datetimepicker1").value = followingDay;
			  document.getElementById("getsshourss").value = hh;
			  document.getElementById("minutesdsd1").value = minutessss;
			  document.getElementById("datetimepicker3").value = followingDay;
			     document.getElementById("minutesdsd").value = minutessss;
			  document.getElementById("getsshourss1").value = hh;
		}
		window.onload = function() {
			document.getElementById('autocomplete_pickup').value = '';
			document.getElementById('autocomplete_destination').value = '';
			document.getElementById('autocomplete_PickupHourly').value = '';
			document.getElementById('datetimepicker1').value = '';
			document.getElementById('getsshourss').value = '';
			document.getElementById('minutesdsd1').value = '';
		  getDate();
		};

		function grandlaneInitLegacyBooking() {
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
					closeOnDateSelect: true,
					autoclose: true,
			 		minDate : '+1d' ,


				});

				function start_time_one_way( date ) {

				 	var fd = new FormData;

		            fd.append( 'task' , 'start_time_one_way');

		            fd.append( 'date' , date );

		            

		            ajaxSend( fd , function ( callback ) {

		            	try {
		            		var data = JSON.parse( callback );

		            		$( '#getsshourss' ).datetimepicker( 'destroy' );

		            		$( '#getsshourss' ).datetimepicker({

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

							$( '#minutesdsd1' ).datetimepicker( 'destroy' );

							$( '#minutesdsd1' ).datetimepicker({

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

		        	}, false );

		        }				

				$('#datetimepicker3').datetimepicker({

					timepicker : false,

					format : 'd/m/Y',

					minDate : '<?=$StartDate['min_date']?>' ,				

				});

				function start_time_hourly( date ) {

				 	var fd = new FormData;

		            fd.append( 'task' , 'start_time_hourly');

		            fd.append( 'date' , date );

		            

		            ajaxSend( fd , function ( callback ) {

		            	try{

		            		var data = JSON.parse( callback );

		            		$( '#getsshourss1' ).datetimepicker( 'destroy' );

		            		$( '#getsshourss1' ).datetimepicker({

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

							$( '#minutesdsd' ).datetimepicker( 'destroy' );

							$( '#minutesdsd' ).datetimepicker({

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

		        	}, false );

		        }		   
		}

		if (typeof window.jQuery === 'function') {
			window.jQuery(grandlaneInitLegacyBooking);
		} else {
			document.addEventListener('DOMContentLoaded', function () {
				grandlaneInitLegacyBooking.call(document);
			}, { once: true });
		}

		var componentForm = {
	        street_number: 'short_name',
	        route: 'long_name',
	        locality: 'long_name',
	        administrative_area_level_1: 'short_name',
	        country: 'long_name',	       
	    	postal_code: 'short_name'

	    };
	    var hourlypickupkeypress = hourlypickupplaceChange =false;
	    function initAutocompletePickupHourly() {

	        autocompletePickupHourly = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_PickupHourly' ) ) , { types: []} );

	        autocompletePickupHourly.addListener('place_changed', fillInAddressPickupHourly);

	        $('#autocomplete_PickupHourly').keypress(function() {
	        	hourlypickupkeypress =true;
	        });

			$('#autocomplete_PickupHourly').blur(function() {
					var timeout = setTimeout(function() {
			    	var place = autocompletePickupHourly.getPlace();
			    	if(!hourlypickupplaceChange && hourlypickupkeypress){
			    		$("#autocomplete_PickupHourly").val('');
			    	}
			        hourlypickupplaceChange = hourlypickupkeypress = false;
			    }, 1000);
			});

	        // autocompletePickupHourly.setComponentRestrictions( {'region':'EU'} );

	    }
		
	    function fillInAddressPickupHourly() {
	    	hourlypickupplaceChange = true;
	        var place = autocompletePickupHourly.getPlace();	       
	        saveDataForm( 'hourly' , 'pickup_lat' , place.geometry.location.lat() );

	        saveDataForm( 'hourly' , 'pickup_lng' , place.geometry.location.lng() );			
			$('body').removeClass("activepopup");
				$('.activepop').removeClass("activepop");	        
	        for (var component in componentForm) {
	          document.getElementById(component+'PickupHourly').value = '';
	          document.getElementById(component+'PickupHourly').disabled = false;
	        }
	      

	        for (var i = 0; i < place.address_components.length; i++) {

	          var addressType = place.address_components[i].types[0];

	          if (componentForm[addressType]) {

	            var val = place.address_components[i][componentForm[addressType]];

	            document.getElementById(addressType+'PickupHourly').value = val;
	             if (addressType == "country") {
                document.getElementById("pick_hour").value = place.address_components[i].long_name;
	            }
	           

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

	    var destinationkeypress=false;
	    var destinationplaceChange=false;
	    function initAutocompleteDestination() {

	        autocompleteDestination = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_destination' ) ) , { types: [] } );

	        autocompleteDestination.addListener('place_changed', fillInAddressDestination);
			
			$('#autocomplete_destination').keypress(function() {
	        	destinationkeypress =true;
	        });

			$('#autocomplete_destination').blur(function() {
					var timeout = setTimeout(function() {
			    	var place = autocompleteDestination.getPlace();
			    	if(!destinationplaceChange && destinationkeypress){
			    		$("#autocomplete_destination").val('');
			    	}
			        destinationplaceChange = destinationkeypress = false;
			    }, 1000);
			});
	        // autocompleteDestination.setComponentRestrictions( { 'region':'EU'} );  <?/*{ 'country': ['che'] }*/?>

	    }		
	    
	    function fillInAddressDestination() {

	        var place = autocompleteDestination.getPlace();
			destinationplaceChange = true;
			var cities = ['political','locality','administrative_area_level_2','administrative_area_level_1'];
			var findcities = '';
	        saveDataForm( 'one_way' , 'destination_lat' , place.geometry.location.lat() );
	        saveDataForm( 'one_way' , 'destination_lng' , place.geometry.location.lng() );
					$('body').removeClass("activepopup");
					$('.activepop').removeClass("activepop");
	        

	        for (var component in componentForm) {

	          document.getElementById(component+'Destination').value = '';

	          document.getElementById(component+'Destination').disabled = false;

	        }
	
	        for (var i = 0; i < place.address_components.length; i++) {

	          	var addressType = place.address_components[i].types[0];
				if (cities.indexOf(addressType)>=0) {
	            	findcities += place.address_components[i].long_name+',';                
	           	}
	          	if (componentForm[addressType]) {

	            	var val = place.address_components[i][componentForm[addressType]];

	            	document.getElementById(addressType+'Destination').value = val;
	            	if (addressType == "country") {
	            	document.getElementById("one_des").value = place.address_components[i].long_name;
	            	}  

	          	}

	        }
			 saveDataForm( 'one_way' , 'distinationcities' , findcities);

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
	    var pickupkeypress=false;
	    var pickupplaceChange=false;
	    function initAutocompletePickup() {
	      	initAutocompleteDestination();
	      	initAutocompletePickupHourly();
	      	initialize();	      
	        autocompletePickup = new google.maps.places.Autocomplete( ( document.getElementById( 'autocomplete_pickup' ) ) , { types: [] } );

	        autocompletePickup.addListener('place_changed', fillInAddressPickup);

	        $('#autocomplete_pickup').keypress(function() {
	        	pickupkeypress =true;
	        });

			$('#autocomplete_pickup').blur(function() {
					var timeout = setTimeout(function() {
			    	var place = autocompletePickup.getPlace();
			    	if(!pickupplaceChange && pickupkeypress){
			    		$("#autocomplete_pickup").val('');
			    	}
			        pickupplaceChange = pickupkeypress = false;
			    }, 1000);
			});
	    }

	    function fillInAddressPickup() {
	    	
	        var place = autocompletePickup.getPlace();	 
	        pickupplaceChange= true;
	        var arrAddress = place.address_components;
	        var cities = ['political','locality','administrative_area_level_2','administrative_area_level_1'];
	        var findcities = '';
	        // var cities='';
	        saveDataForm( 'one_way' , 'pickup_lat' , place.geometry.location.lat() );
	        saveDataForm( 'one_way' , 'pickup_lng' , place.geometry.location.lng() );	       	        
	        saveDataForm( 'one_way' , 'place_id' , place.place_id);
            // for (ac = 0; ac < arrAddress.length; ac++) {                
            //     if (arrAddress[ac].types[0] == "locality") { cities+= arrAddress[ac].long_name+',' }
            //     if (arrAddress[ac].types[0] == "administrative_area_level_2") { cities += arrAddress[ac].long_name+',' }                
            // }
        	// saveDataForm( 'one_way' , 'pickup_city' , cities );
			$('body').removeClass("activepopup");
			$('.activepop').removeClass("activepop");
	        for (var component in componentForm) {
	          document.getElementById(component+'Pickup').value = '';

	          document.getElementById(component+'Pickup').disabled = false;

	        }

	        

	        for (var i = 0; i < arrAddress.length; i++) {

	          var addressType = arrAddress[i].types[0];
	          	if (cities.indexOf(addressType)>=0) {
	            	findcities += place.address_components[i].long_name+',';                
	           	}
	          if (componentForm[addressType]) {

	            var val = place.address_components[i][componentForm[addressType]];

	            document.getElementById(addressType+'Pickup').value = val;
	            
	            if (addressType == "country") {
                	document.getElementById("one_pick").value = place.address_components[i].long_name;                
	            }
	          }

	        }
	        saveDataForm( 'one_way' , 'cities' , findcities);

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

		
		function convertTime(sec) {
		    var hours = Math.floor(sec/3600);
		    (hours >= 1) ? sec = sec - (hours*3600) : hours = '00';
		    var min = Math.floor(sec/60);
		    (min >= 1) ? sec = sec - (min*60) : min = '00';
		    (sec < 1) ? sec='00' : void 0;

		    (min.toString().length == 1) ? min = '0'+min : void 0;    
		    (sec.toString().length == 1) ? sec = '0'+sec : void 0;    

		    return hours+':'+min+':'+sec;
		}
       

   		function getShortestRoute(e){
			  for (var t = e.routes[0], o = t.legs[0].distance.value, r = 1; r < e.routes.length; r++) e.routes[r].legs[0].distance.value < o && ((t = e.routes[r]), (o = e.routes[r].legs[0].distance.value));
	                        return (e.routes = [t]), e;
		}


        async function calculateRoute( start , end , type ) {   
        	var d = $.Deferred();     	
        	var total_distance = '';
          	var total_duration = '';
			var total_duration_new = '';		
			var directionsService = new google.maps.DirectionsService();

            // var request = {
            //     origin:start,  
            //     destination:end,
			// 	travelMode: google.maps.DirectionsTravelMode.DRIVING			
            // };

            var request = {
                origin:start,  
                destination:end,
                travelMode: google.maps.DirectionsTravelMode.DRIVING,
				provideRouteAlternatives:!0
            };
            var error =false;
            var responseResult = await directionsService.route(request, function( result , status ) {
                if (status == google.maps.DirectionsStatus.OK) {
                	result= getShortestRoute(result);
                    directionsDisplay.setDirections( result );
                    var route = result.routes[0];
                    for ( var i = 0; i < route.legs.length; i++ ) {
                        total_distance += route.legs[i].distance.value;
                        total_duration += route.legs[i].duration.value;
						total_duration_new += route.legs[i].duration.text;
					}
					 
					console.log( route ); 				            
					var totalkmdistance=total_distance/1000;
				 	saveDataForm( type , 'total_distance_km' , totalkmdistance.toFixed(2));
					saveDataForm( type , 'total_duration_new' , total_duration_new );
                    saveDataForm( type , 'total_duration' , total_duration );
                    return true;
                }else if (status == google.maps.DirectionsStatus.ZERO_RESULTS) {
                	error = alert('Pickup and Destination distance Can not be calculate.');
                }else if (status == google.maps.DirectionsStatus.NOT_FOUND) {
                	error = alert('Pickup and Destination distance Can not be calculate.');
                    console.log('2');
                }else if (status == google.maps.DirectionsStatus.MAX_WAYPOINTS_EXCEEDED) {
                	error = alert('Pickup and Destination distance Can not be calculate.');
                    console.log('3');
                }else if (status == google.maps.DirectionsStatus.INVALID_REQUEST || 

                	status == google.maps.DirectionsStatus.OVER_QUERY_LIMIT || 

                	status == google.maps.DirectionsStatus.REQUEST_DENIED || 

                	status == google.maps.DirectionsStatus.UNKNOWN_ERROR ) {
                	error = alert('Pickup and Destination distance Can not be calculate.');
                    console.log('4');
                }
                return false;
            });

            if( error ) {
	        	alert(error);
	        }

	        responseResult ? d.resolve(true) : d.resolve(false);

	        return d.promise();
        }
	
        function calcRoute_hourly( start , end , type ) {

        	// var total_distance = '';
          	// var total_duration = '';
			// var total_duration_new = '';		
			

			// var directionsService = new google.maps.DirectionsService();

            // var request = {

            //     origin:start,  
            //     destination:end,				
            //     travelMode: google.maps.DirectionsTravelMode.DRIVING				
            // };

            // directionsService.route(request, function( result , status ) {

            //     if (status == google.maps.DirectionsStatus.OK) {
            //         directionsDisplay.setDirections( result );
            //         var route = result.routes[0];
					
				 
            //         for ( var i = 0; i < route.legs.length; i++ ) {

            //             total_distance += route.legs[i].distance.value;
            //             total_duration += route.legs[i].duration.value;
			// 			total_duration_new += route.legs[i].duration.text;

            //         }
 
            //         console.log( route ); 				
            //       	var totalkmdistance=total_distance/1000;
			// 		saveDataForm( type , 'total_distance_km' , totalkmdistance.toFixed(2));
			// 		saveDataForm( type , 'total_duration_new' , total_duration_new );
            //         saveDataForm( type , 'total_duration' , total_duration );

            //     }

                

            //     if (status == google.maps.DirectionsStatus.ZERO_RESULTS) {
            //     	error = alert('Pickup and Destination distance Can not be calculate.');
            //         console.log('1');

            //     }

            //     if (status == google.maps.DirectionsStatus.NOT_FOUND) {
            //     	error = alert('Pickup and Destination distance Can not be calculate.');
            //         console.log('2');
            //     }

            //     if (status == google.maps.DirectionsStatus.MAX_WAYPOINTS_EXCEEDED) {
            //     	error = alert('Pickup and Destination distance Can not be calculate.');
            //         console.log('3');

            //     }

            //     <?/*console.log( 'Map - ' + status );*/?>
            //     if (status == google.maps.DirectionsStatus.INVALID_REQUEST || 
            //     	status == google.maps.DirectionsStatus.OVER_QUERY_LIMIT || 
            //     	status == google.maps.DirectionsStatus.REQUEST_DENIED || 
            //     	status == google.maps.DirectionsStatus.UNKNOWN_ERROR ) {
			// 		error = alert('Pickup and Destination distance Can not be calculate.');
            //         console.log('4');
            //     }               
            // });
            if( error ) {
	        	alert(error);
	        	return false;
	        }
	        return true;
        }
	
	
		var dateFormat = function () {
	    	var token = /d{1,4}|m{1,4}|yy(?:yy)?|([HhMsTt])\1?|[LloSZ]|"[^"]*"|'[^']*'/g,
	        timezone = /\b(?:[PMCEA][SDP]T|(?:Pacific|Mountain|Central|Eastern|Atlantic) (?:Standard|Daylight|Prevailing) Time|(?:GMT|UTC)(?:[-+]\d{4})?)\b/g,
	        timezoneClip = /[^-+\dA-Z]/g,
	        pad = function (val, len) {
	            val = String(val);
	            len = len || 2;
	            while (val.length < len) val = "0" + val;
	            return val;
	        };
	    
		    return function (date, mask, utc) {
		        var dF = dateFormat;

		        if (arguments.length == 1 && Object.prototype.toString.call(date) == "[object String]" && !/\d/.test(date)) {
		            mask = date;
		            date = undefined;
		        }

		        // Passing date through Date applies Date.parse, if necessary
		        date = date ? new Date(date) : new Date;
		        if (isNaN(date)) throw SyntaxError("invalid date");

		        mask = String(dF.masks[mask] || mask || dF.masks["default"]);

		        // Allow setting the utc argument via the mask
		        if (mask.slice(0, 4) == "UTC:") {
		            mask = mask.slice(4);
		            utc = true;
		        }

		        var _ = utc ? "getUTC" : "get",
		            d = date[_ + "Date"](),
		            D = date[_ + "Day"](),
		            m = date[_ + "Month"](),
		            y = date[_ + "FullYear"](),
		            H = date[_ + "Hours"](),
		            M = date[_ + "Minutes"](),
		            s = date[_ + "Seconds"](),
		            L = date[_ + "Milliseconds"](),
		            o = utc ? 0 : date.getTimezoneOffset(),
		            flags = {
		                d:    d,
		                dd:   pad(d),
		                ddd:  dF.i18n.dayNames[D],
		                dddd: dF.i18n.dayNames[D + 7],
		                m:    m + 1,
		                mm:   pad(m + 1),
		                mmm:  dF.i18n.monthNames[m],
		                mmmm: dF.i18n.monthNames[m + 12],
		                yy:   String(y).slice(2),
		                yyyy: y,
		                h:    H % 12 || 12,
		                hh:   pad(H % 12 || 12),
		                H:    H,
		                HH:   pad(H),
		                M:    M,
		                MM:   pad(M),
		                s:    s,
		                ss:   pad(s),
		                l:    pad(L, 3),
		                L:    pad(L > 99 ? Math.round(L / 10) : L),
		                t:    H < 12 ? "a"  : "p",
		                tt:   H < 12 ? "am" : "pm",
		                T:    H < 12 ? "A"  : "P",
		                TT:   H < 12 ? "AM" : "PM",
		                Z:    utc ? "UTC" : (String(date).match(timezone) || [""]).pop().replace(timezoneClip, ""),
		                o:    (o > 0 ? "-" : "+") + pad(Math.floor(Math.abs(o) / 60) * 100 + Math.abs(o) % 60, 4),
		                S:    ["th", "st", "nd", "rd"][d % 10 > 3 ? 0 : (d % 100 - d % 10 != 10) * d % 10]
		            };

		        return mask.replace(token, function ($0) {
		            return $0 in flags ? flags[$0] : $0.slice(1, $0.length - 1);
		        });
		    };
		}();

		// Some common format strings
		dateFormat.masks = {
		    "default":      "ddd mmm dd yyyy HH:MM:ss",
		    shortDate:      "m/d/yy",
		    mediumDate:     "mmm d, yyyy",
		    longDate:       "mmmm d, yyyy",
		    fullDate:       "dddd, mmmm d, yyyy",
		    shortTime:      "h:MM TT",
		    mediumTime:     "h:MM:ss TT",
		    longTime:       "h:MM:ss TT Z",
		    isoDate:        "yyyy-mm-dd",
		    isoTime:        "HH:MM:ss",
		    isoDateTime:    "yyyy-mm-dd'T'HH:MM:ss",
		    isoUtcDateTime: "UTC:yyyy-mm-dd'T'HH:MM:ss'Z'"
		};

		// Internationalization strings
		dateFormat.i18n = {
		    dayNames: [
		        "Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat",
		        "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"
		    ],
		    monthNames: [
		        "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec",
		        "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"
		    ]
		};

		// For convenience...
		Date.prototype.format = function (mask, utc) {
		    return dateFormat(this, mask, utc);
		};
		
        

        // function getLocationandSave(type,SourceDestinationType) {
        // 	autocompletePickup.getPlace();
        // 	autocompleteDestination.getPlace();


        // 	autocompletePickupHourly.getPlace();
        // }
        async function control_type_reservation( type ) {

            var today13 = new Date();
          	var date_new=today13.setHours(today13.getHours()+8);
          	var dd1 = today13.getDate();
		  	var mm1 = today13.getMonth()+1; //January is 0!
		  	var yyyy1 = today13.getFullYear();
  
          	var hh1 = today13.getHours();
          	var mmm1 = today13.getMinutes();
          	today136 = dd1 + '/' + mm1 + '/' + yyyy1+' '+ hh1+':'+mmm1+':'+'00';
            var hoursn = $('#getsshourss').val();
			var mints =  $('#minutesdsd1').val();
			var tdat =  $('#datetimepicker1').val();
			var date= tdat;
            var d6=new Date(date.split("/").reverse().join("-"));
           
            var dd5=d6.getDate();
            var mm5=d6.getMonth()+1;
            var yy5=d6.getFullYear();
            var newdate=yy5+"/"+mm5+"/"+dd5;
            var ty1=newdate.replace(/\//g , "-");
			var totalt1=Date.parse(ty1+' '+hoursn+':'+mints+':'+'00');
			var t5=hoursn+':'+mints+':'+'00';
			var t6=hh1+':'+mmm1+':'+'00';

            var tme=$.now();                
            var dn = new Date($.now());
           	var gh= dn.getFullYear()+"-"+(dn.getMonth() + 1)+"-"+dn.getDate()+" "+dn.getHours()+":"+dn.getMinutes()+":"+'00';
            var error = false;
            var redirect = true;
            if( type == 'one_way' ) {
            	// console.log(autocompletePickup);
            	// console.log(autocompletePickup.getPlace());
            	var autocomplete_pickup = $.trim( $( '#autocomplete_pickup' ).val() );
            	var autocomplete_destination = $.trim( $( '#autocomplete_destination' ).val() );
            	var datetimepicker1 = $.trim( $( '#datetimepicker1' ).val() );
            	var datetimepicker2 = $('#getsshourss').val();
            	var datetimepickerX = $( '#minutesdsd1' ).val();
            	saveDataForm( 'one_way' , 'mins' , $('#minutesdsd1').val() );
                saveDataForm( 'one_way' , 'hours' , $('#getsshourss').val() );
                saveDataForm( 'one_way' , 'date' , $('#datetimepicker1').val() );
                if( autocomplete_pickup == '' && autocomplete_destination =='') {

            		error = alert('Please Select Pickup and Destination Location');
            		return false;
            	}
            	if(autocompletePickup.getPlace() == undefined || autocomplete_pickup == '' || autocomplete_pickup =='null') {

            		error = alert('Please Select Pickup Location');
            		return false;
            	}
            	if(autocompleteDestination.getPlace() == undefined || autocomplete_destination == '' || autocomplete_destination =='null') {

            		error = alert('Please Select Destination Location');
                    return false;
            	}
            	if( datetimepicker1 == '' || datetimepicker1 =='null') {

            		error = alert('Please Select Date');
                    return false;
            	}
            	if( datetimepicker2 == '' || datetimepicker2 =='null') {

            		error = alert('Please Select Hours');
                        return false;
            	}

            	if( datetimepickerX =='' || datetimepickerX =='null') {

            		error = alert('Please Select Minutes');
                        return false;
            	}
            	if(autocomplete_pickup ===autocomplete_destination) {
            		error = alert('Pickup and Destination Can Not Be Same');
                        return false;
            	}
            	if( error ) {
	            	alert(error);
	            	return false;
	            }
	            
	         	


        		// if(!calculateRoute( autocomplete_pickup , autocomplete_destination , type )){
        		// 	console.log("calculateRoute");
	        	// 	return false;
	        	// }
            	
            	$("body").prepend('<div id="loaderhome"></div>');
            	// console.log("redirect");
			  	// send_type_reservation( type, );
			  	
            	await calculateRoute(autocomplete_pickup , autocomplete_destination , type).then(function(saved){
            		console.log(saved);
            		if (saved) {
            			send_type_reservation( type );
				    } else {
				      return false;
				    }
            	}); 
            }             
             
            if( type == 'hourly' ) {
             	var autocomplete_PickupHourly = $.trim( $( '#autocomplete_PickupHourly' ).val() );
            	var deadline = $.trim( $( '#deadline' ).val() );
            	var datetimepicker3 = $.trim( $( '#datetimepicker3' ).val() );
            	var datetimepicker4 = $.trim( $( '#getsshourss1' ).val() );
            	var datetimepicker5 = $.trim( $( '#minutesdsd' ).val() );        
                saveDataForm( 'hourly' , 'deadline' , $('#deadline').val() );
                saveDataForm( 'hourly' , 'mins' , $('#minutesdsd').val() );
                saveDataForm( 'hourly' , 'hours' , $('#getsshourss1').val() );
                saveDataForm( 'hourly' , 'date' , $('#datetimepicker3').val() );
                var ampm = datetimepicker4 >= 12 ? 'PM' : 'AM';                
                var nbv=datetimepicker3+datetimepicker4+':'+datetimepicker5+' '+ampm;
                var datew=datetimepicker3.replace(/\//g, ",");
                Date.prototype.addHours= function(h){
	                this.setHours(this.getHours()+h);
	                return this;
                }
              
            	if(autocompletePickupHourly.getPlace() == undefined || autocomplete_PickupHourly =='' || autocomplete_PickupHourly =='null') {
            		error = alert('Please Select Pickup Location');
                    return false;
            	}
            	if( deadline == 0 ) {
            		error = alert('Please Select Duration');
                    return false;
            	}
            	if(datetimepicker3 =='' || datetimepicker3 =='null') {
            		error = alert('Please Select Date');
                    return false;
            	}
            	if(datetimepicker4 =='' || datetimepicker4 =='null') {
            		error = alert('Please Select Hours');
                    return false;
            	}
            	if(datetimepicker5 =='' || datetimepicker5 =='null') {
            		error = alert('Please Select Minutes');
                        return false;
            	}
            	if( error ) {
	                alert(error);
	            	return false;
	            }
                $("body").prepend('<div id="loaderhome"></div>');

			  	send_hourly_reservation( type );
            }
		}


		function send_type_reservation( type ) {
			console.log("send_type_reservation");
            let fd = new FormData($('#one-Way-Cont')[0]);
            var currentTime = new Date();
           	var gh= currentTime.getFullYear()+"-"+(currentTime.getMonth() + 1)+"-"+currentTime.getDate()+" "+currentTime.getHours()+":"+currentTime.getMinutes()+":"+'00';
            fd.append( 'task' , 'type_reservation');
            fd.append( 'type' , type );
            fd.append( 'times' , gh ); 
            ajaxSend( fd , function (callback) {
            	try{
            		var data = JSON.parse(callback);
                    show( data['text'] );
                    if (data['type'] === 'ok') {
                         setTimeout(function () {
                             location.href = "<?=$GLOBALS['defaultLinks']['carselect']?>";

                         }, 100);
            		} else {
            			$("#loaderhome").remove();
            			// loader_destroy();
            		}
             	} catch (e) {
                    alert('Data Not Found Please Try Again');
                    $("#loaderhome").remove();
                    // loader_destroy();
             		console.log( e );
             	};
        	},         	    
        	true        	
        	);
		}

		function send_hourly_reservation( type ) {		    
            let fd = new FormData($('#hourly-Cont')[0]);          
            var currentTime = new Date();
           var gh= currentTime.getFullYear()+"-"+(currentTime.getMonth() + 1)+"-"+currentTime.getDate()+" "+currentTime.getHours()+":"+currentTime.getMinutes()+":"+'00';
            fd.append( 'task' , 'type_reservation_hourly');
            fd.append( 'type' , type );
            fd.append( 'times' , gh );           
            ajaxSend( fd , function (callback) {           
            	try{
            		var data = JSON.parse(callback);
                    show( data['text'] );    
                    if (data['type'] === 'ok') {
                         setTimeout(function () {
                             location.href = "<?=$GLOBALS['defaultLinks']['carselect']?>";
                         }, 100);
            		} else {
            			loader_destroy();
            		}
             	} catch (e) {
                    alert('Data Not Found Please Try Again');
                    loader_destroy();
             		console.log( e );
             	};        
        	}, 
        	    
        	true        
        	);
		}     	
	</script>
 
	<div class="hidden" id="map_canvas"></div>
<script defer type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=<?= $GLOBALS['googleapi'] ?>&libraries=places&callback=initAutocompletePickup&language=<?= $GLOBALS['CCpu']->lang; ?>&loading=async"></script>
	
