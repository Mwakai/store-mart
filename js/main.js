(function ($) {
  "use strict";

  $(document).ready(function () {
    initMobileNavigation();
    initSmoothScrolling();
    enhanceSearchForm();
    initBackToTop();
    optimizeImageLoading();
  });

  /**
   * Mobile Navigation
   */
  function initMobileNavigation() {
    if ($(".main-navigation").length && !$(".mobile-menu-toggle").length) {
      $(".main-navigation").prepend(
        '<button class="mobile-menu-toggle" aria-label="Toggle Menu"><span></span><span></span><span></span></button>'
      );
    }

    $(document).on("click", ".mobile-menu-toggle", function () {
      $(this).toggleClass("active");
      $(this).siblings("ul").slideToggle();
    });

    $(window).on("resize", function () {
      if ($(window).width() > 768) {
        $(".main-navigation ul").removeAttr("style");
        $(".mobile-menu-toggle").removeClass("active");
      }
    });
  }

  /**
   * Smooth Scrolling for Anchor Links
   */
  function initSmoothScrolling() {
    $('a[href*="#"]:not([href="#"])').click(function () {
      if (
        location.pathname.replace(/^\//, "") ===
          this.pathname.replace(/^\//, "") &&
        location.hostname === this.hostname
      ) {
        var target = $(this.hash);
        target = target.length
          ? target
          : $("[name=" + this.hash.slice(1) + "]");
        if (target.length) {
          $("html, body").animate(
            {
              scrollTop: target.offset().top - 80,
            },
            1000
          );
          return false;
        }
      }
    });
  }

  /**
   *  Search Form
   */
  function enhanceSearchForm() {
    $('.search-form input[type="search"]').attr("placeholder", "Search...");
    $('.search-form input[type="search"]')
      .on("focus", function () {
        $(this).parent().addClass("focused");
      })
      .on("blur", function () {
        $(this).parent().removeClass("focused");
      });
  }

  /**
   * Back to Top Button
   */
  function initBackToTop() {
    $("body").append(
      '<button id="back-to-top" class="back-to-top" aria-label="Back to Top">↑</button>'
    );

    $(window).scroll(function () {
      if ($(this).scrollTop() > 100) {
        $("#back-to-top").fadeIn();
      } else {
        $("#back-to-top").fadeOut();
      }
    });

    $("#back-to-top").click(function () {
      $("html, body").animate({ scrollTop: 0 }, 800);
      return false;
    });
  }

  /**
   * Image Loading Optimization
   */
  function optimizeImageLoading() {
    // Add loading class to images
    $("img").on("load", function () {
      $(this).addClass("loaded");
    });
    $("img").each(function () {
      if (this.complete) {
        $(this).addClass("loaded");
      }
    });
  }

  /**
   * Accessibility
   */
  function initAccessibility() {
    // Skip link functionality
    $(".skip-link").click(function () {
      var target = $($(this).attr("href"));
      if (target.length) {
        target.focus();
      }
    });

    $(".main-navigation a").on("focus blur", function () {
      $(this).parents("ul, li").toggleClass("focus");
    });
  }

  initAccessibility();

  /**
   * Form Validation
   */
  function enhanceFormValidation() {
    $("form").on("submit", function (e) {
      var isValid = true;

      $(this)
        .find("[required]")
        .each(function () {
          if (!$(this).val()) {
            $(this).addClass("error");
            isValid = false;
          } else {
            $(this).removeClass("error");
          }
        });

      if (!isValid) {
        e.preventDefault();
        alert("Please fill in all required fields.");
      }
    });

    $("[required]").on("input", function () {
      $(this).removeClass("error");
    });
  }
  enhanceFormValidation();
})(jQuery);
