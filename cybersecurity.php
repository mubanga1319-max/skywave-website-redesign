<?php
$title = 'Skywave — Cybersecurity (VAPT)';
$description = 'Vulnerability Assessment and Penetration Testing (VAPT) for businesses in Zambia. Find your security gaps before attackers do.';
$canonical = '/cybersecurity';
$css = [
    '/public/css/about.css',
    '/public/css/cybersecurity.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Cybersecurity (VAPT) – Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/cybersecurity',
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
    <section class="cyber-hero">
      <div class="cyber-hero-content">
        <div class="cyber-badge">Cybersecurity</div>
        <h1>Find your security gaps before attackers do</h1>
        <p>Vulnerability Assessment and Penetration Testing (VAPT) for businesses in Zambia.</p>
        <a class="hero-btn" href="https://forms.monday.com/forms/cc4a4cf99833d5baceff5301edec277d?r=use1&amp;Lead+Origin=Website-Cybersecurity-Page" target="_blank" rel="noopener">Request a VAPT assessment</a>
      </div>
    </section>

    <main class="cyber">
      <section class="cyber-block">
        <h2>What is VAPT?</h2>
        <p class="cyber-intro">VAPT combines two security checks that together show how exposed your business really is.</p>
        <div class="cyber-cards">
          <div class="cyber-card">
            <h3>Vulnerability Assessment</h3>
            <p>A systematic check of your systems for known weaknesses, such as outdated software, unsafe settings and weak passwords.</p>
          </div>
          <div class="cyber-card">
            <h3>Penetration Testing</h3>
            <p>Security specialists safely simulate a real attack to show which weaknesses can actually be used, and what an attacker could reach.</p>
          </div>
        </div>
        <p class="cyber-intro">The result is a clear picture of your risks, and of what to fix first.</p>
      </section>

      <section class="cyber-block">
        <h2>Why businesses do it</h2>
        <?php $vaptImg = 'public/images/cybersecurity/vapt.jpg'; $hasImg = file_exists(__DIR__ . '/' . $vaptImg); ?>
        <div class="cyber-why<?php echo $hasImg ? ' has-img' : ''; ?>">
          <?php if ($hasImg): ?>
          <img class="cyber-photo" src="<?php echo $vaptImg; ?>" alt="Two IT specialists reviewing code on a laptop" loading="lazy" width="960" height="641">
          <?php endif; ?>
        <div class="cyber-reasons">
          <div class="cyber-reason">
            <h3>Audits and compliance</h3>
            <p>Show regulators and auditors that your systems have been tested.</p>
          </div>
          <div class="cyber-reason">
            <h3>Tenders and clients</h3>
            <p>Many tenders and large clients ask for a recent security test.</p>
          </div>
          <div class="cyber-reason">
            <h3>Customer trust</h3>
            <p>Protect your customers&rsquo; data and your reputation.</p>
          </div>
          <div class="cyber-reason">
            <h3>New systems</h3>
            <p>Check new systems, websites and applications before they go live.</p>
          </div>
          <div class="cyber-reason">
            <h3>Act first</h3>
            <p>Fix weaknesses before someone else finds them.</p>
          </div>
        </div>
        </div>
      </section>

      <section class="cyber-cta">
        <h2>How secure are your systems?</h2>
        <p>Tell us about your systems in a short form and our team will get in touch.</p>
        <a class="hero-btn" href="https://forms.monday.com/forms/cc4a4cf99833d5baceff5301edec277d?r=use1&amp;Lead+Origin=Website-Cybersecurity-Page" target="_blank" rel="noopener">Request a VAPT assessment</a>
        <p class="cyber-note">The form opens in a new tab.</p>
      </section>
    </main>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
