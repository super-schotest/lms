$(document).ready(function () {
    // logo toggler for all pages
    $('.navbar-toggler').click(function (e) {
        $('.navbar-logo').toggleClass('active');
    });

    // Extra List toggle
    $('.toggle-extra').on('click', function (e) {
        let displayElement = $($(this).data('target'));
        displayElement.toggleClass('show');
        $(this).hide();
    });
});

function changeRange(elem) {
    document.querySelector(`label[for=${elem.id}]`).textContent = elem.value;
}

function changeAreaRange(elem) {
  document.querySelector(`label[for=${elem.id}]`).textContent = elem.value + ' Km';
}

function checkAndToggle(elem) {
    $(elem).children('i').toggleClass('fa-rotate-180');
}


var url = window.location.href,
    parts = url.split("/"),
    last_part = parts[parts.length-1];
    
if (last_part == 0) {
  //  $('.blog-sidebar-js-work').css('width','100%');
}


$('#popular').css('display','none');

$('#latest-tab').click(function(){
$('#latest').css('display','block');
$('#popular').css('display','none');
});

$('#popular-tab').click(function(){
$('#latest').css('display','none');
$('#popular').css('display','block');
});

$(function () {
  // $('.multiple-items').slick({
  //     infinite: true,
  //     slidesToShow: 3,
  //     slidesToScroll: 1,
  //     arrows: false,
  //     autoplay: true,
  //     autoplayspeed: 2000,
  //     dots: false,
  //     centerMode: true,
  //     centerPadding: '0',

  // });

  $(".responsive").slick({
    dots: false,
    infinite: true,
    speed: 300,
    slidesToShow: 3,
    slidesToScroll: 1,
    arrows: false,
    autoplay: true,
    autoplayspeed: 2000,
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1,
          arrows: false,
          autoplay: true,
          autoplayspeed: 2000,
          infinite: true,
          dots: false,
          infinite: true,
        },
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows: false,
          autoplay: true,
          autoplayspeed: 2000,
          infinite: true,
          dots: false,
          infinite: true,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          arrows: false,
          autoplay: true,
          autoplayspeed: 2000,
          infinite: true,
          dots: false,
          infinite: true,
        },
      },
      // You can unslick at a given breakpoint now by adding:
      // settings: "unslick"
      // instead of a settings object
    ],
  });
});
function killnoti(x) {
  x.parentElement.style.display = "none";
}

