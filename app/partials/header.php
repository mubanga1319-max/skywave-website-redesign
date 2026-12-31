<?php
/**
 * Shared site header and menu.
 *   $headerClass  optional class for <header>; 'transparent' also shows the white logo
 *                 (used over a dark photo banner).
 * The ids navbar, navMenu and menuBtn are used by nav.js and the page scripts.
 * nav.js marks the current tab; /voip, /fishafrica and /cybersecurity highlight Solutions; /call-insights highlights Services.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { // opened directly: not a page
    http_response_code(404);
    exit;
}
$headerClass = $headerClass ?? '';
$overPhoto = strpos($headerClass, 'transparent') !== false;
?>
    <!-- Navbar -->
    <header<?= $headerClass !== '' ? ' class="' . htmlspecialchars($headerClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?> id="navbar">
      <div class="logo">
<?php if ($overPhoto): ?>
        <img class="logo-dark" src="/public/images/logo/skywave-tech-logo.webp" alt="Skywave Technologies">
        <img class="logo-white" src="/public/images/logo/skywave-logo-white.png" alt="Skywave Technologies">
<?php else: ?>
        <img src="/public/images/logo/skywave-tech-logo.webp" alt="Skywave Technologies">
<?php endif; ?>
      </div>
      <nav id="navMenu">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/products">Products</a>
        <a href="/solutions">Solutions</a>
        <a href="/services">Services</a>
        <a href="/blog">Blog</a>
        <a href="/support">Support</a>
      </nav>
      <button class="hamburger" id="menuBtn" aria-label="Open menu" aria-controls="navMenu">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </header>
