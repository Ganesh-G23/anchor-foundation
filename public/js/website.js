(function () {
  function initStickyHeader() {
    var $ = window.jQuery;
    if (!$ || !$.fn) return;
    var onScroll = function () {
      var sticky = $(".sticky");
      var scroll = $(window).scrollTop();
      if (scroll >= 50) sticky.addClass("fixed");
      else sticky.removeClass("fixed");
    };
    $(window).off("scroll.anchorSticky").on("scroll.anchorSticky", onScroll);
    onScroll();
  }

  function initSwipers() {
    var Swiper = window.Swiper;
    if (!Swiper) return;

    if (document.querySelector(".testimonialSwiper")) {
      document.querySelectorAll(".testimonialSwiper").forEach(function (el) {
        if (el.swiper) el.swiper.destroy(true, true);
      });
      new Swiper(".testimonialSwiper", {
        loop: true,
        spaceBetween: 30,
        speed: 800,
        autoplay: { delay: 4000, disableOnInteraction: false },
        navigation: { nextEl: ".testimonial-next", prevEl: ".testimonial-prev" },
        pagination: { el: ".testimonialSwiper .swiper-pagination", clickable: true },
        breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1200: { slidesPerView: 2 } },
      });
    }

    if (document.querySelector(".partnerSwiper")) {
      document.querySelectorAll(".partnerSwiper").forEach(function (el) {
        if (el.swiper) el.swiper.destroy(true, true);
      });
      new Swiper(".partnerSwiper", {
        loop: true,
        speed: 3000,
        autoplay: { delay: 0, disableOnInteraction: false },
        freeMode: true,
        allowTouchMove: false,
        breakpoints: {
          0: { slidesPerView: 2, spaceBetween: 15 },
          576: { slidesPerView: 3, spaceBetween: 20 },
          768: { slidesPerView: 4, spaceBetween: 20 },
          992: { slidesPerView: 5, spaceBetween: 25 },
          1200: { slidesPerView: 5, spaceBetween: 25 },
        },
      });
    }

    if (document.querySelector(".testimonialSlider")) {
      document.querySelectorAll(".testimonialSlider").forEach(function (el) {
        if (el.swiper) el.swiper.destroy(true, true);
      });
      new Swiper(".testimonialSlider", {
        loop: true,
        spaceBetween: 30,
        autoplay: { delay: 3500, disableOnInteraction: false },
        pagination: { el: ".swiper-pagination", clickable: true },
        navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
        breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1200: { slidesPerView: 3 } },
      });
    }

    if (document.querySelector(".initiativeProjectSlider")) {
      document.querySelectorAll(".initiativeProjectSlider").forEach(function (el) {
        if (el.swiper) el.swiper.destroy(true, true);
      });
      new Swiper(".initiativeProjectSlider", {
        loop: true,
        spaceBetween: 25,
        speed: 700,
        slidesPerView: 3,
        navigation: { nextEl: ".initiative-next", prevEl: ".initiative-prev" },
        autoplay: { delay: 3000, disableOnInteraction: false },
        breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1200: { slidesPerView: 3 } },
      });
    }

    if (document.querySelector(".beforeSwiper")) {
      document.querySelectorAll(".beforeSwiper").forEach(function (el) {
        if (el.swiper) el.swiper.destroy(true, true);
      });
      new Swiper(".beforeSwiper", {
        slidesPerView: 3,
        spaceBetween: 16,
        navigation: { nextEl: ".before-nav .gallery-next", prevEl: ".before-nav .gallery-prev" },
        breakpoints: {
          0: { slidesPerView: 1, spaceBetween: 15 },
          576: { slidesPerView: 2, spaceBetween: 15 },
          992: { slidesPerView: 3, spaceBetween: 16 },
        },
      });
    }

    if (document.querySelector(".afterSwiper")) {
      document.querySelectorAll(".afterSwiper").forEach(function (el) {
        if (el.swiper) el.swiper.destroy(true, true);
      });
      new Swiper(".afterSwiper", {
        slidesPerView: 3,
        spaceBetween: 16,
        navigation: { nextEl: ".after-nav .gallery-next", prevEl: ".after-nav .gallery-prev" },
        breakpoints: {
          0: { slidesPerView: 1, spaceBetween: 15 },
          576: { slidesPerView: 2, spaceBetween: 15 },
          992: { slidesPerView: 3, spaceBetween: 16 },
        },
      });
    }
  }

  function initFancybox() {
    var Fancybox = window.Fancybox;
    if (!Fancybox) return;
    try {
      Fancybox.unbind("[data-fancybox]");
      Fancybox.bind("[data-fancybox]", {
        Thumbs: { autoStart: true },
        Toolbar: {
          display: { left: [], middle: [], right: ["slideshow", "thumbs", "close"] },
        },
        Images: { zoom: true },
      });
    } catch (e) {
      console.warn(e);
    }
  }

  function init() {
    initStickyHeader();
    initSwipers();
    initFancybox();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
