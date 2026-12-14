<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Skywave — About Us</title>
  <meta name="description" content="Skywave Technologies provides reliable, secure, and scalable business communication solutions — from VoIP to contact center systems.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="public/css/about.css" type="text/css" media="all">
   <link rel="icon" type="image/png" href="public/images/logo/favicon.png">
   <link rel="apple-touch-icon" href="apple-touch-icon.png">

    <!-- Organization Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Company",
            "name": "Skywave Technologies",
            "url": "https://skywave.com",
            "logo": "https://skywave.com/public/images/logo/skywave-tech-logo.webp",
            "sameAs": [
                "https://www.facebook.com/profile.php?id="
            ]
        }
    </script>

    <!-- ProductsPage Schema -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "AboutPage",
            "name": "About – Skywave Technologies",
            "url": "https://skywave.com/products.php"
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
        <a href="fishafrica">Fish Africa</a>
        <a href="https://forms.monday.com/forms/cc4a4cf99833d5baceff5301edec277d?r=use1&amp;Lead+Origin=Website" target="_blank" rel="noopener">VAPT</a>
        </nav>
        <button class="hamburger" id="menuBtn">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        </button>
    </header>

    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-content">
        <h1>Get to Know Us Better</h1>
        <p>We are a Zambian-based technology company dedicated to providing custom-tailed business communication solutions.</p>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="section" id="about">
      <div class="section-head">
        <h2>About Skywave</h2>
      </div>

      <div>
        <p>
          Skywave Technologies Limited is a Zambian-based technology company dedicated to providing
          custom-tailored business communication solution.
        </p>
        <p>
          We support businesses across Zambia with reliable <b>VoIP, unified communications, 
          cloud telephony, and contact centre solutions</b> designed for today’s digital and 
          customer-centric environment. Our approach focuses on removing complexity from 
          technology and delivering communication systems that are easy to use, dependable, 
          and aligned with real business needs.
        </p>
      </div>
    </section>

    <!-- WHAT WE DO -->
    <section class="section" id="offerings">
      <div class="section-head">
        <h2>What We Do</h2>
        <p>We deliver end-to-end enterprise communication solutions that enable organizations to communicate without limits. Our core service areas include:</p>
      </div>

      <div class="cards">
        <div class="card">
          <h3>VoIP & Unified Communications</h3>
          <p>Hardware & software products including IP PBX, gateways, and endpoints from trusted brands.</p>
        </div>

        <div class="card">
          <h3>Cloud & Hosted Telephony</h3>
          <p>Secure, scalable communication platforms with minimal infrastructure and IT overhead.</p>
        </div>

        <div class="card">
          <h3>Call & Contact Centre Solutions</h3>
          <p>Intelligent systems that improve customer engagement, agent productivity, and operational visibility.</p>
        </div>

        <div class="card">
          <h3>Managed Services, Support & Consultancy</h3>
          <p>Proactive support, system management, and expert advisory services to maximize technology value.</p>
        </div>
      </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="section" id="why">
      <div class="section-head">
        <h2>Why Choose Skywave Technologies</h2>
      </div>

      <div class="features">
        <div class="card">
          <h3>Local Expertise with Global Standards</h3>
          <p>Zambian-led solutions built on internationally proven technologies.</p>
        </div>
        <div class="card">
          <h3>Secure and Scalable by Design</h3>
          <p>Enterprise-grade systems that grow with your business.</p>
        </div>
        <div class="card">
          <h3>Custom-Tailored Solutions</h3>
          <p>We design around your needs — never one-size-fits-all.</p>
        </div>
        <div class="card">
          <h3>Human-Centered Technology</h3>
          <p>Simple, intuitive systems that empower users.</p>
        </div>
        <div class="card">
          <h3>Reliable Long-Term Support</h3>
          <p>A committed partner beyond deployment.</p>
        </div>
        <div class="card">
          <h3>Proven Experience in Zambia</h3>
          <p>Trusted by organizations across multiple industries.</p>
        </div>
      </div>
    </section>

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
          <a href="fishafrica">Fish Africa</a>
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
</body>
</html>