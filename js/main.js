let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.header .navbar');

if (menu) {
  menu.onclick = () => {
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
  };

  window.onscroll = () => {
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
  };
}

// Initialiser les sliders après chargement du DOM
document.addEventListener('DOMContentLoaded', function () {

  // Home slider (uniquement si présent sur la page)
  if (document.querySelector('.home-slider')) {
    const homeSwiper = new Swiper('.home-slider', {
      loop: true,
      spaceBetween: 20,
      grabCursor: true,
      effect: 'fade',
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.home-slider .swiper-pagination',
        clickable: true,
      },
    });
  }

  // Services slider (uniquement si présent)
  if (document.querySelector('.service-slider')) {
    const serviceSwiper = new Swiper('.service-slider', {
      loop: true,
      spaceBetween: 20,
      grabCursor: true,
      pagination: {
        el: '.service-slider .swiper-pagination',
        clickable: true,
      },
      breakpoints: {
        450: {
          slidesPerView: 1,
        },
        768: {
          slidesPerView: 2,
        },
        1000: {
          slidesPerView: 3,
        },
      },
    });
  }

  // Reviews slider (page tarifs)
  if (document.querySelector('.reviews-slider')) {
    const reviewsSwiper = new Swiper('.reviews-slider', {
      loop: true,
      spaceBetween: 20,
      grabCursor: true,
      pagination: {
        el: '.reviews-pagination',
        clickable: true,
      },
      breakpoints: {
        450: {
          slidesPerView: 1,
        },
        768: {
          slidesPerView: 2,
        },
        1000: {
          slidesPerView: 3,
        },
      },
    });
  }

});
