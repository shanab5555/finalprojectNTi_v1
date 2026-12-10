(function () {
  "use strict";

  var year = document.querySelector("#displayYear");
  if (year) {
    year.textContent = new Date().getFullYear();
  }

  function refreshCartBadge(count) {
    document.querySelectorAll(".cart_link").forEach(function (link) {
      var badge = link.querySelector(".cart_count_badge");
      if (!badge) {
        badge = document.createElement("span");
        badge.className = "cart_count_badge";
        link.appendChild(badge);
      }
      badge.textContent = count;
      badge.hidden = count === 0;
    });
  }

  function readCartCount() {
    var saved = localStorage.getItem("feaneCart");
    if (!saved) {
      return 0;
    }

    var cart = JSON.parse(saved);
    return Object.keys(cart).reduce(function (count, productId) {
      var quantity = Number(cart[productId]);
      return count + (Number.isInteger(quantity) && quantity > 0 ? Math.min(99, quantity) : 0);
    }, 0);
  }

  try {
    refreshCartBadge(readCartCount());
  } catch (error) {
    console.error("Could not read the saved cart.", error);
  }

  window.addEventListener("feane:cart-updated", function (event) {
    refreshCartBadge(event.detail.count);
  });
  window.addEventListener("storage", function (event) {
    if (event.key === "feaneCart") {
      try {
        refreshCartBadge(readCartCount());
      } catch (error) {
        console.error("Could not read the saved cart.", error);
      }
    }
  });

  var header = document.querySelector(".header_section");
  if (header) {
    var updateNavbarBackground = function () {
      header.classList.toggle("is-scrolled", window.pageYOffset > 10);
    };

    updateNavbarBackground();
    window.addEventListener("scroll", updateNavbarBackground, { passive: true });
  }

  window.myMap = function () {
    var mapElement = document.getElementById("googleMap");
    if (!mapElement || !window.google || !window.google.maps) {
      return;
    }

    new window.google.maps.Map(mapElement, {
      center: new window.google.maps.LatLng(40.712775, -74.005973),
      zoom: 18
    });
  };

  if (!window.jQuery) {
    return;
  }

  var $ = window.jQuery;

  if ($.fn.isotope && $(".grid").length) {
    $(window).on("load", function () {
      var $grid = $(".grid").isotope({
        itemSelector: ".all",
        percentPosition: false,
        masonry: { columnWidth: ".all" }
      });

      $(".filters_menu li").on("click", function () {
        $(".filters_menu li").removeClass("active");
        $(this).addClass("active");
        $grid.isotope({ filter: $(this).attr("data-filter") });
      });
    });
  }

  if ($.fn.niceSelect) {
    $(function () {
      $("select").niceSelect();
    });
  }

  if ($.fn.owlCarousel && $(".client_owl-carousel").length) {
    $(".client_owl-carousel").owlCarousel({
      loop: true,
      margin: 0,
      dots: false,
      nav: true,
      autoplay: true,
      autoplayHoverPause: true,
      navText: [
        '<i class="fa fa-angle-left" aria-hidden="true"></i>',
        '<i class="fa fa-angle-right" aria-hidden="true"></i>'
      ],
      responsive: {
        0: { items: 1 },
        768: { items: 2 },
        1000: { items: 2 }
      }
    });
  }

})();
