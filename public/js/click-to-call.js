/*
 * Click to call (WebRTC), from the Skywave cloud PBX web trunk.
 *
 * Loads the PBX's widget script, which adds a floating button that opens a
 * browser call to Skywave in a popup. The widget puts its button bottom-right,
 * where the Odoo live chat bubble already is, so this file moves it to the
 * bottom-left and labels it "Call us".
 *
 * To change the trunk, replace WIDGET_URL. To remove click to call, delete the
 * <script src="public/js/click-to-call.js"> line from each page.
 */
(function () {
  "use strict";

  var WIDGET_URL =
    "https://skywave.cloudpbx.voip.co.zm/webtrunk/webtrunk_template.js?code=bjZvZ25VNXN1YldBMzdxMnVyZlRuWWl1UzhXMWs2RjQ=";
  var LABEL = "Call us";
  var BUTTON_ID = "ysWebrtcTrunk"; // id the widget gives its button

  // Position and label, applied as soon as the widget adds its button.
  var style = document.createElement("style");
  style.textContent =
    "#" + BUTTON_ID + "{left:24px!important;right:auto!important;bottom:24px!important;" +
    "font-family:inherit!important;box-shadow:0 6px 18px rgba(0,0,0,.18)!important}" +
    "@media (max-width:600px){#" + BUTTON_ID + "{left:16px!important;bottom:16px!important}}";
  document.head.appendChild(style);

  function relabel(button) {
    button.setAttribute("aria-label", "Call Skywave from your browser");
    button.setAttribute("title", "Call Skywave from your browser");
    for (var i = 0; i < button.childNodes.length; i++) {
      var node = button.childNodes[i];
      if (node.nodeType === 3 && node.nodeValue.trim()) {
        node.nodeValue = " " + LABEL;
        return;
      }
    }
  }

  function watch() {
    var existing = document.getElementById(BUTTON_ID);
    if (existing) {
      relabel(existing);
      return;
    }
    var observer = new MutationObserver(function () {
      var button = document.getElementById(BUTTON_ID);
      if (button) {
        relabel(button);
        observer.disconnect();
      }
    });
    observer.observe(document.body, { childList: true });
    // Stop watching if the widget never appears (e.g. the PBX is unreachable).
    setTimeout(function () { observer.disconnect(); }, 30000);
  }

  var script = document.createElement("script");
  script.src = WIDGET_URL;
  script.async = true;
  document.body.appendChild(script);
  watch();
})();
