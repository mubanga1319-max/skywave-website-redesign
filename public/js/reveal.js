// Reveal on scroll: sections fade and slide in as they come into view (homepage)
(function () {
  if (!("IntersectionObserver" in window)) return;
  if (window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  var tag = function (sel, kind, stagger) {
    document.querySelectorAll(sel).forEach(function (el, i) {
      if (el.classList.contains("sw-reveal")) return;
      el.classList.add("sw-reveal");
      if (kind) el.setAttribute("data-reveal", kind);
      if (stagger) el.style.setProperty("--d", (i % 4) * stagger + "ms");
    });
  };
  tag(".section > .section-head");
  tag("#offerings .card:nth-child(odd) .sw-card-photo", "left");
  tag("#offerings .card:nth-child(even) .sw-card-photo", "right");
  tag("#offerings .card h3, #offerings .card p, #offerings .card .sw-btn", null, 90);
  tag("#why .card, .stat-card, .sw-brand-grid li", "scale", 110);
  tag(".contact-grid-emails .contact-card", null, 90);
  tag(".contact-office, .contact-actions");
  document.documentElement.classList.add("sw-js");
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add("is-visible"); io.unobserve(e.target); }
    });
  }, { threshold: 0.15, rootMargin: "0px 0px -60px 0px" });
  document.querySelectorAll(".sw-reveal").forEach(function (el) { io.observe(el); });
})();
