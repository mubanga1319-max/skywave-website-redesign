// Quote journey (/quote): one step at a time, suggestions from the server (app/lib/quote.php), review, send.
(function () {
  "use strict";
  var form = document.getElementById("quoteForm");
  if (!form) return;

  var $ = function (sel, root) { return (root || form).querySelector(sel); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || form).querySelectorAll(sel)); };
  var PATHS = { journey: ["need", "business", "products", "contact", "review"], special: ["special", "contact", "review"] };
  var TITLES = { need: "What you need", business: "Your business", products: "Suggested setup", special: "Your request", contact: "Your details", review: "Check and send" };
  var mode = "journey", pos = 0, lines = [], lastSig = "";
  var errorBox = $("[data-error]"), btnBack = $("[data-back]"), btnNext = $("[data-next]"), btnSubmit = $("[data-submit]");
  var esc = function (s) { var d = document.createElement("div"); d.textContent = s == null ? "" : String(s); return d.innerHTML; };

  // ---- Showing steps ----------------------------------------------------------------------------
  function step(name) { return $('[data-step="' + name + '"]'); }
  function needs() { return $$('input[name="needs[]"]:checked').map(function (i) { return i.value; }); }

  function applyConditions() {
    var n = needs();
    var linesOn = $$('input[name="lines[]"]:checked').map(function (i) { return i.value; });
    $$("[data-if]").forEach(function (el) {
      var show = el.dataset.if.split(" ").some(function (k) { return n.indexOf(k) !== -1; });
      el.hidden = !show;
      $$("input,select,textarea", el).forEach(function (i) { i.disabled = !show; });
    });
    $$("[data-if-line]").forEach(function (el) {
      var show = linesOn.indexOf(el.dataset.ifLine) !== -1;
      el.hidden = !show;
      $$("input", el).forEach(function (i) { i.disabled = !show; });
    });
    $$("[data-only-mode]").forEach(function (el) {
      var show = el.dataset.onlyMode === mode;
      el.hidden = !show;
      $$("input,textarea", el).forEach(function (i) { i.disabled = !show; });
    });
  }

  function show() {
    var path = PATHS[mode];
    $$(".sw-step").forEach(function (fs) { fs.hidden = fs.dataset.step !== path[pos]; });
    btnBack.hidden = pos === 0;
    btnNext.hidden = pos === path.length - 1;
    btnSubmit.hidden = pos !== path.length - 1;
    $("[data-progress]", document).style.width = Math.round(((pos + 1) / path.length) * 100) + "%";
    $("[data-progress-label]", document).textContent = "Step " + (pos + 1) + " of " + path.length + ": " + TITLES[path[pos]];
    errorBox.hidden = true;
    applyConditions();
    var top = document.querySelector(".sw-quote");
    if (top && window.scrollY > top.offsetTop) top.scrollIntoView({ block: "start" });
  }

  function fail(msg) { errorBox.textContent = msg; errorBox.hidden = false; }

  // ---- Checking a step ---------------------------------------------------------------------------
  function valid(name) {
    if (name === "need" && !needs().length) { fail("Please pick at least one, or describe your request."); return false; }
    if (name === "products" && !lines.length && !$('input[name="skywave_choose"]').checked) {
      fail("Please keep at least one product, or tick 'let Skywave choose'."); return false;
    }
    var bad = $$("input,select,textarea", step(name)).filter(function (i) { return !i.disabled && !i.checkValidity(); })[0];
    if (bad) {
      var label = bad.closest("label");
      fail("Please check: " + (label ? label.childNodes[0].textContent.trim() : "this field") + ".");
      bad.focus();
      return false;
    }
    return true;
  }

  // ---- Suggestions (step 3) ----------------------------------------------------------------------
  function answersData() {
    var fd = new FormData();
    fd.append("action", "suggest");
    fd.append("token", $('input[name="token"]').value);
    $$("input,select", step("need")).concat($$("input,select", step("business"))).forEach(function (i) {
      if (i.disabled || !i.name) return;
      if ((i.type === "checkbox" || i.type === "radio") && !i.checked) return;
      fd.append(i.name, i.value);
    });
    return fd;
  }

  function loadSuggestions() {
    var fd = answersData();
    var sig = Array.from(fd.entries()).filter(function (e) { return e[0] !== "token"; }).join("|");
    if (sig === lastSig && lines.length) return Promise.resolve();
    var box = $("[data-lines]");
    box.innerHTML = '<p class="sw-empty">Preparing your suggestion&hellip;</p>';
    // XMLHttpRequest, not fetch: the Odoo live-chat script replaces window.fetch and breaks relative URLs
    return new Promise(function (resolve, reject) {
      var xhr = new XMLHttpRequest();
      xhr.open("POST", location.origin + "/quote");
      xhr.responseType = "json";
      xhr.onload = function () { xhr.status === 200 && xhr.response ? resolve(xhr.response) : reject(new Error(xhr.status)); };
      xhr.onerror = function () { reject(new Error("network")); };
      xhr.send(fd);
    })
      .then(function (data) {
        lastSig = sig;
        lines = data.lines.map(function (l) { l.choice = l.options.length ? l.options[0].slug : ""; return l; });
        var pre = form.dataset.product;
        if (pre) {
          var hit = lines.filter(function (l) { return l.options.some(function (o) { return o.slug === pre; }); })[0];
          if (hit) hit.choice = pre; else addExtra(pre, 1, false);
        }
        render();
      })
      .catch(function (err) {
        if (window.console) console.error("quote suggestions:", err);
        box.innerHTML = "";
        fail("Sorry, we could not prepare suggestions. Please reload the page, or call or WhatsApp us.");
      });
  }

  var catalogue = JSON.parse(form.dataset.catalogue || "{}");
  var names = {};
  (function fillAdd() {
    var sel = $("[data-add-product]");
    Object.keys(catalogue).forEach(function (group) {
      var og = document.createElement("optgroup");
      og.label = group;
      catalogue[group].forEach(function (p) {
        names[p.slug] = p.name;
        var o = document.createElement("option");
        o.value = p.slug; o.textContent = p.name; og.appendChild(o);
      });
      sel.appendChild(og);
    });
    sel.addEventListener("change", function () {
      if (sel.value) addExtra(sel.value, 1, true);
      sel.value = "";
    });
  })();

  function addExtra(slug, qty, draw) {
    lines.push({ slot: "extra", label: names[slug] || slug, qty: qty, reason: "Added by you", note: "", options: [], service: false, choice: slug, extra: true });
    if (draw) render();
  }

  function render() {
    var box = $("[data-lines]");
    if (!lines.length) { box.innerHTML = '<p class="sw-empty">No products selected. Add one below, or tick \'let Skywave choose\'.</p>'; return; }
    box.innerHTML = lines.map(function (l, i) {
      var opts = l.options.map(function (o) {
        return '<label class="sw-opt' + (o.slug === l.choice ? " is-on" : "") + '">' +
          '<input type="radio" name="opt' + i + '" value="' + esc(o.slug) + '"' + (o.slug === l.choice ? " checked" : "") + ' data-line="' + i + '">' +
          '<img src="' + esc(o.photo) + '" alt="" loading="lazy">' +
          '<span class="sw-opt__tag' + (o.tag === "Recommended" ? " is-rec" : "") + '">' + esc(o.tag) + "</span>" +
          '<strong>' + esc(o.name) + "</strong><small>" + esc(o.summary) + "</small></label>";
      }).join("");
      var qtyField = l.slot === "install" ? "" :
        '<label class="sw-line__qty">Quantity <input type="number" min="1" max="5000" value="' + l.qty + '" data-qty="' + i + '"></label>';
      return '<div class="sw-line">' +
        '<div class="sw-line__head"><div><h3>' + esc(l.label) + '</h3><p>' + esc(l.reason) + "</p></div>" + qtyField +
        '<button type="button" class="sw-line__remove" data-remove="' + i + '" aria-label="Remove ' + esc(l.label) + '">Remove</button></div>' +
        (opts ? '<div class="sw-opts">' + opts + "</div>" : "") + "</div>";
    }).join("");
  }

  form.addEventListener("change", function (ev) {
    var t = ev.target;
    if (t.dataset.line !== undefined) { lines[+t.dataset.line].choice = t.value; render(); }
    if (t.dataset.qty !== undefined) { lines[+t.dataset.qty].qty = Math.max(1, Math.min(5000, parseInt(t.value, 10) || 1)); }
    if (t.name === "needs[]" || t.name === "lines[]") applyConditions();
  });
  form.addEventListener("click", function (ev) {
    var r = ev.target.closest("[data-remove]");
    if (r) { lines.splice(+r.dataset.remove, 1); render(); }
  });

  // ---- Review (step 5) ---------------------------------------------------------------------------
  function val(name) { var i = form.elements[name]; return i ? (i.value || "").trim() : ""; }
  function checkedLabel(name) {
    var i = $('input[name="' + name + '"]:checked');
    return i ? i.parentNode.textContent.trim() : "";
  }
  function review() {
    var rows = [];
    if (mode === "special") {
      rows.push(["Your request", val("description")]);
      rows.push(["Urgency", val("urgency")]);
    } else {
      rows.push(["You need", $$('input[name="needs[]"]:checked').map(function (i) { return i.parentNode.textContent.trim(); }).join("; ")]);
      var staff = $('[data-step="business"] input[name="users"]').value;
      rows.push(["Staff and sites", staff + " staff, " + ($('[data-step="business"] input[name="sites"]').value || 1) + " site(s)"]);
      if (!$('input[name="install"]').disabled) rows.push(["Installation", checkedLabel("install")]);
      var items = lines.map(function (l) {
        var name = l.service ? l.label : (l.options.filter(function (o) { return o.slug === l.choice; })[0] || {}).name || l.label;
        return "<li>" + esc(name) + (l.slot === "install" ? "" : " &times; " + l.qty) + "</li>";
      }).join("");
      rows.push(["Products", (items ? "<ul>" + items + "</ul>" : "") + ($('input[name="skywave_choose"]').checked ? "<p>Skywave to choose the right products.</p>" : ""), true]);
    }
    rows.push(["Contact", [val("name"), val("company"), val("phone"), val("email"), val("town")].filter(Boolean).join(" · ")]);
    $("[data-review]").innerHTML = "<dl>" + rows.map(function (r) {
      return "<div><dt>" + esc(r[0]) + "</dt><dd>" + (r[2] ? r[1] : esc(r[1])) + "</dd></div>";
    }).join("") + "</dl><p class=\"sw-small\">Press <strong>Send my request</strong> and you will get a reference number straight away.</p>";
  }

  // ---- Moving ------------------------------------------------------------------------------------
  btnNext.addEventListener("click", function () {
    var path = PATHS[mode], cur = path[pos];
    applyConditions();
    if (!valid(cur)) return;
    var next = path[pos + 1];
    if (next === "products") {
      pos++; show();
      loadSuggestions();
      return;
    }
    if (cur === "products") {
      form.elements.items.value = JSON.stringify(lines.map(function (l) { return { slot: l.slot, slug: l.choice, qty: l.qty }; }));
    }
    if (next === "review") review();
    pos++; show();
  });
  btnBack.addEventListener("click", function () { if (pos > 0) { pos--; show(); } });
  $("[data-go-special]").addEventListener("click", function () { mode = "special"; form.elements.mode.value = "special"; pos = 0; show(); });
  $("[data-go-journey]").addEventListener("click", function () { mode = "journey"; form.elements.mode.value = "journey"; pos = 0; show(); });

  form.addEventListener("submit", function (ev) {
    // Only the fields of the chosen path are sent (both paths have "users" and "sites")
    $$(".sw-step").forEach(function (fs) {
      var used = fs.dataset.mode === "both" || fs.dataset.mode === mode;
      $$("input,select,textarea", fs).forEach(function (i) { if (!used) i.disabled = true; });
    });
    if (form.dataset.sending) { ev.preventDefault(); return; }
    form.dataset.sending = "1";
    btnSubmit.disabled = true;
    btnSubmit.textContent = "Sending…";
  });

  // Cancel: nothing is saved before "Send", so just leave (back to where they came from, else Products)
  $("[data-cancel]").addEventListener("click", function () {
    if (!window.confirm("Cancel your request? Your answers will not be sent.")) return;
    var back = "/products";
    try {
      var ref = new URL(document.referrer);
      if (ref.origin === location.origin && ref.pathname.indexOf("/quote") !== 0) back = ref.pathname + ref.search + ref.hash;
    } catch (e) { /* no referrer */ }
    form.dataset.sending = "1"; // stop any submit
    form.reset();
    location.href = back;
  });

  // Enter in a field goes to the next step, not straight to sending
  form.addEventListener("keydown", function (ev) {
    if (ev.key === "Enter" && ev.target.tagName !== "TEXTAREA" && !btnNext.hidden) { ev.preventDefault(); btnNext.click(); }
  });

  show();
})();
