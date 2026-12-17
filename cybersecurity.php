<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Skywave — Cybersecurity (VAPT)</title>
  <meta name="description" content="Vulnerability Assessment and Penetration Testing (VAPT) for businesses in Zambia. Find your security gaps before attackers do.">
  <link rel="canonical" href="https://skywavetech.co.zm/cybersecurity">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="public/css/about.css" type="text/css" media="all">
  <link rel="stylesheet" href="public/css/cybersecurity.css" type="text/css" media="all">
  <link rel="icon" type="image/png" href="public/images/logo/favicon.png">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">

    <!-- Organization Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Skywave Technologies Limited",
            "url": "https://skywavetech.co.zm",
            "logo": "https://skywavetech.co.zm/public/images/logo/skywave-tech-logo.webp",
            "email": "info@skywavetech.co.zm"
        }
    </script>

    <!-- Cybersecurity Page Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Cybersecurity (VAPT) – Skywave Technologies",
            "url": "https://skywavetech.co.zm/cybersecurity",
            "datePublished": "2026-12-14"
        }
    </script>
</head>

<body>
    <!-- Navbar -->
    <header id="navbar">
        <div class="logo">
        <img src="public/images/logo/skywave-tech-logo.webp" alt="Skywave Technologies">
        </div>
        <nav id="navMenu">
        <a href="index">Home</a>
        <a href="about">About</a>
        <a href="products">Products</a>
        <a href="solutions">Solutions</a>
        <a href="services">Services</a>
        <a href="index#why">Why Us</a>
        <a href="https://www.skywavetech.cloud/blog/our-blog-1">Resources</a>
        </nav>
        <button class="hamburger" id="menuBtn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        </button>
    </header>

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
    <footer>
      <div class="footer-grid">
        <div style="font-weight:700;">SKYWAVE</div>
        <div class="footer-links">
          <a href="about">About</a>
          <a href="products">Products</a>
          <a href="solutions">Solutions</a>
          <a href="services">Services</a>
          <a href="index#why">Why Us</a>
          <a href="https://www.skywavetech.cloud/blog/our-blog-1">Resources</a>
          <a href="malawi-office">Malawi Office</a>
          <a href="privacy-policy">Privacy Policy</a>
        </div>
        <div class="footer-right">
          <a href="index#contact">Contact Us</a>
          <div>&copy; <?php echo date('Y'); ?> Skywave Technologies</div>
        </div>
      </div>
    </footer>

    <script src="public/js/about.js" type="text/javascript"></script>
    <script src="public/js/nav.js" type="text/javascript"></script>
    <script defer="defer" type="text/javascript" src="https://skywavetechzm.odoo.com/im_livechat/loader/1"></script>
    <script defer="defer" type="text/javascript" src="https://skywavetechzm.odoo.com/im_livechat/assets_embed.js"></script>
    <script defer="defer" src="public/js/click-to-call.js"></script>
</body>
</html>
