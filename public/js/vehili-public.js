(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    if (typeof Swiper !== 'undefined') {
      document.querySelectorAll('.vehili-swiper').forEach(function (element) {
        new Swiper(element, {
          direction: 'horizontal',
          loop: true,
          pagination: {
            el: element.querySelector('.swiper-pagination')
          },
          navigation: {
            nextEl: element.querySelector('.swiper-button-next'),
            prevEl: element.querySelector('.swiper-button-prev')
          }
        });
      });

      document.querySelectorAll('.swiper_carousel').forEach(function (element) {
        new Swiper(element, {
          slidesPerView: 1,
          spaceBetween: 0,
          direction: 'horizontal',
          loop: true,
          pagination: false,
          navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
          },
          breakpoints: {
            768: { slidesPerView: 2, spaceBetween: 10 },
            1024: { slidesPerView: 3, spaceBetween: 20 }
          }
        });
      });
    }

    document.querySelectorAll('.iwp__card.iwp__close').forEach(function (element) {
      element.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
          return;
        }
        event.preventDefault();
        this.classList.toggle('iwp__open');
      });
    });
  });
})();
