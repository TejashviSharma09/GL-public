//Airport slider
$('.airport-slider').slick({
  infinite: true,
  dots: false,
  autoplay: true,
  arrows: true,
  speed: 300,
  slidesToShow: 4,
  slidesToScroll: 1,
  responsive: [
   {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 3,
      }
    },
      {
      breakpoint: 768,
      settings: {
        arrows: true,
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: true,
        slidesToShow: 2,
      }
    }
  ]
});
//Clients Say slider
$('.test-slider').slick({
  infinite: true,
  dots: true,
  autoplay: true,
  arrows: false,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [
   {
      breakpoint: 1025,
      settings: {
        arrows: false,
        slidesToShow: 3,
      }
    },
      {
      breakpoint: 768,
      settings: {
        arrows: false,
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        slidesToShow: 1,
      }
    }
  ]
});

// Fleet Slider
$('.fleet-slider').slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: false,
  dots: false,
  arrows: true,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 3,
      }
    },
      {
      breakpoint: 768,
      settings: {
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
      }
    }
  ]
});

// Review slider
$('.reivew-slider').slick({
  infinite: true,
  dots: false,
  autoplay: true,
  arrows: true,
  speed: 300,
  slidesToShow: 3,
  slidesToScroll: 1,
  responsive: [
   {
      breakpoint: 1025,
      settings: {
        arrows: true,
        slidesToShow: 2,
      }
    },
      {
      breakpoint: 768,
      settings: {
        arrows: true,
        slidesToShow: 2,
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: true,
        slidesToShow: 1,
      }
    }
  ]
});


//INNER PAGE STICKY
const header = document.querySelector(".innerbanner");
const toggleClass = "sticky";

if (header) { // $$$$$ Blog uses the refreshed hero, so legacy sticky behaviour only runs when the banner exists.
  window.addEventListener("scroll", () => {
    const currentScroll = window.pageYOffset;
    if (currentScroll > 650) {
      header.classList.add(toggleClass);
    } else {
      header.classList.remove(toggleClass);
    }
  });
}

var mainDiv = document.getElementById('main-button');
if (mainDiv) { // $$$$$ Refreshed pages ship no legacy #main-button, so never abort the rest of this bundle.
  mainDiv.addEventListener('click', function(){
    this.children.item(0).classList.toggle('fa-times');
    this.classList.toggle('open');
  });
}

// using jQuery
// var mainDiv =  $('#main-button');
// mainDiv.on('click', function(){
//   $(this).find('i').toggleClass('fa-times');
//   $(this).toggleClass('open');
// });

//remove header
 //$(window).scroll(function(){
   // if ($(this).scrollTop() > 50) {
     //  $('#collapsibleNavbar').addClass('newClass');
    //} else {
      // $('#collapsibleNavbar').removeClass('newClass');
    //}
//});



//   $(document).ready(function(){
//       $('.remove').on('click', function() { 
//   $('body').removeClass("activepopup");
//  $('.activepop').removeClass("activepop");
// });
// $('#autocomplete_pickup').on('click', function() { 
// $(this).parent().addClass("activepop");
// $('body').addClass("activepopup");
// //  $("html, body").animate({ scrollTop: 0 }, "slow");
//   return false;
// });
// $('#datetimepicker1, #datetimepicker3').on('click', function() { 
// });
// $('#autocomplete_destination').on('click', function() {
// $(this).parent().addClass("activepop");
// $('body').addClass("activepopup");
// //  $("html, body").animate({ scrollTop: 0 }, "slow");
//   return false;
// });
// $('#autocomplete_PickupHourly').on('click', function() {
// $(this).parent().addClass("activepop");
// $('body').addClass("activepopup");
// //  $("html, body").animate({ scrollTop: 0 }, "slow");
//   return false;
// });
// });

 $(document).ready(function(){
    
    $(".pac-target-input").click(function(){
        $(".panel").show();
    });
    
    $(".hidePanel").click(function(){
        $(".panel").hide();
    });
  
});