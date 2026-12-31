/* Call Insights page: tap a picture to see it larger; package buttons note the package in the form. */
(function () {
  "use strict";

  // Larger picture in a dialog (the link still opens the image where <dialog> is not supported)
  var zoom = document.querySelector(".ci-zoom");
  if (zoom && typeof zoom.showModal === "function") {
    var zoomImg = zoom.querySelector("img");
    document.querySelectorAll("[data-zoom]").forEach(function (link) {
      link.addEventListener("click", function (ev) {
        ev.preventDefault();
        var img = link.querySelector("img");
        zoomImg.src = link.getAttribute("href");
        zoomImg.alt = img ? img.alt : "";
        zoom.showModal();
      });
    });
    zoom.addEventListener("click", function (ev) {
      if (ev.target === zoom) { zoom.close(); }     // click outside the picture
    });
    zoom.addEventListener("close", function () { zoomImg.removeAttribute("src"); });
  }

  // "Talk to us" / "Get a free sample report" on a package: remember which package
  var form = document.querySelector(".ci-form");
  if (form) {
    var names = { basic: "Basic", pro: "Pro", "contact-centre": "Contact Centre" };
    document.querySelectorAll("[data-package]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        var key = btn.getAttribute("data-package");
        form.elements.package.value = key;
        var msg = form.elements.message;
        if (msg && !msg.value.trim()) {
          msg.value = "I'd like to know more about the " + names[key] + " package.";
        }
      });
    });
  }

  // After sending, move focus to the result so screen readers announce it
  var result = document.querySelector(".ci-thanks, .ci-alert");
  if (result) {
    var invalid = document.querySelector('.ci-form [aria-invalid="true"]');
    (invalid && invalid.focus ? invalid : result).focus({ preventScroll: true });
  }
})();
