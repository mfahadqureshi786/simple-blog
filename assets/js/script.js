document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.querySelector('.menu-toggle');
  const navbars = document.querySelectorAll('header ul');
  menuToggle.addEventListener('click', function () {
    navbars.forEach(navbar => {
      navbar.classList.toggle('showing');
    });
  });

  // if (menuToggle) {
  //     menuToggle.addEventListener('click', function () {
  //         //navbar.classList.toggle('menu-toggle-hide');
  //         navbars.classList.toggle('showing');
  //     });
  // }
});

$(document).ready(function () {

  $('.post-wrapper').slick({
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 2000,
    nextArrow: $('.next'),
    prevArrow: $('.prev'),
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 3,
          infinite: true,
          dots: true
        }
      },
      {
        breakpoint: 795,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2
        }
      },
      {
        breakpoint: 580,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1
        }
      }
    ]
  });
});
