(function ($, Drupal) {
  Drupal.behaviors.initSwiper = {
    attach: function (context, settings) { 
              $(document).ready(function(){
                    $('header .navbar button.navbar-toggler').on('click', function() {
                          // $(".navbar-collapse.collapse.show").hide();
                          $(".navbar-collapse.collapse.show").hide();
                    });

              });

              new Swiper(".mySwiper-reviews", {
                  loop: true,
                  spaceBetween: 30,
                  autoplay: {
                    delay: 3000,
                    disableOnInteraction: false,
                  },
                

                  // ✅ Responsive breakpoints
                  breakpoints: {
                    // when window width is >= 320px
                    320: {
                      slidesPerView: 1,
                      spaceBetween: 10
                    },
                    // when window width is >= 768px
                    768: {
                      slidesPerView: 2,
                      spaceBetween: 20
                    },
                    // when window width is >= 1024px
                    1024: {
                      slidesPerView: 3.5,
                      spaceBetween: 30
                    }
                  }
              });
              new Swiper(".mySwiper-services", {
                slidesPerView: 1,
                spaceBetween: 30,
                freeMode: true,
                pagination: {
                  el: ".swiper-pagination",
                  clickable: true,
                },
              });
              new Swiper(".mySwiper-about-us", {
                slidesPerView: 1.5,
                spaceBetween: 30,
                freeMode: true,
                pagination: {
                  el: ".swiper-pagination",
                  clickable: true,
                },
              });
              new Swiper(".mySwiper-contact-us", {
                slidesPerView: 1.5,
                spaceBetween: 30,
                freeMode: true,
                pagination: {
                  el: ".swiper-pagination",
                  clickable: true,
                },
              });
              
              new Swiper(".mySwiper-page-project", {
                slidesPerView: 1,
                spaceBetween: 10,
                freeMode: true,
                pagination: {
                  el: ".swiper-pagination",
                  clickable: true,
                },
              });

                document.addEventListener("DOMContentLoaded", function () {
                document.querySelectorAll('a.scroll-link[href^="#"]').forEach(link => {
                  link.addEventListener('click', function (e) {
                    const targetId = this.getAttribute('href').substring(1);
                    const target = document.getElementById(targetId);
                    
                    if (target) {
                      e.preventDefault();
                      target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                      });
                    }
                  });
                });
              });
              
       }
  };
})(jQuery, Drupal);          
