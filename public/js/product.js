// Product page gallery: clicking a thumbnail shows it as the main photo.
(function () {
  "use strict";
  var gallery = document.querySelector("[data-gallery]");
  if (!gallery) return;
  var main = gallery.querySelector("[data-gallery-main]");
  gallery.addEventListener("click", function (e) {
    var thumb = e.target.closest(".sw-gallery__thumb");
    if (!thumb) return;
    main.src = thumb.dataset.src;
    gallery.querySelectorAll(".sw-gallery__thumb").forEach(function (t) {
      t.removeAttribute("aria-current");
    });
    thumb.setAttribute("aria-current", "true");
  });
})();
