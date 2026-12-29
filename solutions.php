<?php
$title = 'Skywave Solutions | VoIP and Cybersecurity';
$description = 'Skywave solutions for business: VoIP communication systems and cybersecurity testing (VAPT).';
$canonical = '/solutions';
$css = [
    '/public/css/about.css',
    '/public/css/solutions.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Solutions – Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/solutions',
        'datePublished' => '2026-12-14',
    ],
];
$js = [
    '/public/js/about.js',
];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>


    <!-- Hero Section -->
    <section class="sol-hero">
      <div class="sol-hero-content">
        <div class="sol-badge">Solutions</div>
        <h1>Technology that helps your business connect and stay secure.</h1>
        <p>Choose the solution that fits your business.</p>
      </div>
    </section>

    <main class="sol">
      <div class="sol-options">
        <a class="sol-option" href="/voip">
          <span class="sol-icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
          <span class="sol-text">
            <span class="sol-title">VoIP</span>
            <span class="sol-desc">Business phone systems and contact centres, plus the network, cloud and IT support behind them.</span>
          </span>
          <svg class="sol-arrow" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        <a class="sol-option" href="/cybersecurity">
          <span class="sol-icon"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg></span>
          <span class="sol-text">
            <span class="sol-title">Cybersecurity</span>
            <span class="sol-desc">Vulnerability assessment and penetration testing (VAPT): find your security gaps before attackers do.</span>
          </span>
          <svg class="sol-arrow" xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
      </div>
    </main>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
