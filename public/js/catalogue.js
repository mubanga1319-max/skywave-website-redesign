// Product list pages (/products/<type>): brand tabs show one brand's products.
// The brand stays in the address so it can be shared: /products/ip-phones#yealink.
(function () {
  "use strict";

  var tabs = Array.prototype.slice.call(document.querySelectorAll(".sw-tab[data-brand]"));
  var cards = Array.prototype.slice.call(document.querySelectorAll("[data-catalogue] .sw-card"));
  var count = document.querySelector("[data-cat-count]");
  if (!tabs.length) return;

  function brandFromHash() {
    var b = location.hash.replace(/^#/, "");
    return tabs.some(function (t) { return t.dataset.brand === b; }) ? b : "";
  }

  function apply(brand) {
    var shown = 0;
    cards.forEach(function (card) {
      card.hidden = !!brand && card.dataset.brand !== brand;
      if (!card.hidden) shown++;
    });
    tabs.forEach(function (tab) {
      tab.setAttribute("aria-selected", tab.dataset.brand === brand ? "true" : "false");
    });
    count.textContent = "(" + shown + ")";
  }

  tabs.forEach(function (tab) {
    tab.addEventListener("click", function () {
      var b = tab.dataset.brand;
      history.replaceState(null, "", b ? "#" + b : location.pathname);
      apply(b);
    });
  });

  window.addEventListener("hashchange", function () { apply(brandFromHash()); });
  apply(brandFromHash());
})();
