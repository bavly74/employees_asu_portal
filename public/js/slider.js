/******/ (() => { // webpackBootstrap
var __webpack_exports__ = {};
/*!********************************!*\
  !*** ./resources/js/slider.js ***!
  \********************************/
var newsSlider = new Swiper(".news-slider", {
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev"
  },
  slidesPerView: 3,
  spaceBetween: 30,
  autoplay: {
    delay: 5000
  },
  speed: 2000,
  breakpoints: {
    0: {
      slidesPerView: 1
    },
    400: {
      slidesPerView: 1
    },
    650: {
      slidesPerView: 2
    },
    990: {
      slidesPerView: 3
    },
    1024: {
      slidesPerView: 3
    }
  }
});
new Swiper(".events-slider", {
  pagination: {
    el: '.swiper-pagination',
    type: 'bullets',
    clickable: true
  },
  slidesPerView: 3,
  spaceBetween: 30,
  autoplay: {
    delay: 5000
  },
  speed: 2000,
  breakpoints: {
    0: {
      slidesPerView: 1
    },
    400: {
      slidesPerView: 1
    },
    650: {
      slidesPerView: 1
    },
    990: {
      slidesPerView: 2
    },
    1024: {
      slidesPerView: 2
    },
    1201: {
      slidesPerView: 3
    }
  }
});
var serviceSlider = new Swiper(".service-slider", {
  pagination: {
    el: '.swiper-pagination',
    type: 'bullets',
    clickable: true
  },
  slidesPerView: 3,
  spaceBetween: 30,
  autoplay: {
    delay: 2000
  },
  speed: 2000,
  breakpoints: {
    0: {
      slidesPerView: 1
    },
    400: {
      slidesPerView: 1
    },
    650: {
      slidesPerView: 2
    },
    990: {
      slidesPerView: 3
    },
    1024: {
      slidesPerView: 3
    }
  }
});
var centersSlider = new Swiper(".centersSlider", {
  pagination: {
    el: '.swiper-pagination',
    type: 'bullets',
    clickable: true
  },
  slidesPerView: 3,
  spaceBetween: 30,
  autoplay: {
    delay: 2000
  },
  speed: 2000,
  breakpoints: {
    0: {
      slidesPerView: 1
    },
    400: {
      slidesPerView: 1
    },
    650: {
      slidesPerView: 2
    },
    990: {
      slidesPerView: 3
    },
    1024: {
      slidesPerView: 3
    }
  }
});
/******/ })()
;