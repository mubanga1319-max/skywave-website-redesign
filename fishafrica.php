<?php
// Fish Africa is hidden temporarily: visitors are sent to Solutions.
// To bring the page back, delete these lines (and restore its links).
header('Location: solutions', true, 302);
exit;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Skywave — Fish Africa Partner</title>
  <meta name="description" content="Fish Africa by Skywave Technologies — Every customer conversation in one place. Text messaging (SMS) and voice messaging for meaningful customer connections.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="public/css/fishafrica.css" type="text/css" media="all">
  <link rel="icon" type="image/png" href="public/images/logo/favicon.png">
  <link rel="apple-touch-icon" href="apple-touch-icon.png">

  <!-- Organization Schema -->
  <script type="application/ld+json">
      {
          "@context": "https://schema.org",
          "@type": "Company",
          "name": "Skywave Technologies",
          "url": "https://skywavetech.co.zm",
          "logo": "https://skywavetech.co.zm/public/images/logo/skywave-tech-logo.webp",
          "sameAs": [
              "https://www.facebook.com/profile.php?id="
          ]
      }
  </script>

  <!-- Partner Page Schema -->
  <script type="application/ld+json">
      {
          "@context": "https://schema.org",
          "@type": "WebPage",
          "name": "Fish Africa Partner – Skywave Technologies",
          "url": "https://skywavetech.co.zm/fishafrica.php",
          "description": "Fish Africa by Skywave Technologies — Messaging platform for text messaging (SMS) and voice messaging across supported mobile networks."
      }
  </script>
</head>

<body>
    <!-- Navbar -->
    <header class="transparent" id="navbar">
      <div class="logo">
        <img class="logo-dark" src="public/images/logo/skywave-tech-logo.webp" alt="Skywave Technologies">
        <img class="logo-white" src="public/images/logo/skywave-logo-white.png" alt="Skywave Technologies">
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
    <section class="hero fa-hero">
      <div class="hero-content">
        <div class="fa-badge">Partner Platform</div>
        <h1>Every customer conversation, in one place.</h1>
        <p class="fa-subheadline">Built for meaningful customer connections with Text Messaging (SMS) and Voice Messaging across supported mobile networks.</p>
        <div class="hero-ctas">
          <a href="https://skywave.letsfish.africa/register" class="btn primary fa-cta-primary">Start For Free</a>
          <a href="https://skywave.letsfish.africa/login" class="btn alt fa-cta-secondary">Sign In</a>
        </div>
        <div class="fa-portal-link">
          <a href="https://skywave.letsfish.africa/" target="_blank" rel="noopener">Visit Fish Africa Portal →</a>
        </div>
      </div>
    </section>

    <!-- Products Grid -->
    <main>
      <section id="products" class="section fa-products">
        <div class="section-head">
          <h2>Our Communication Solutions</h2>
          <p class="fa-solutions-intro">Fish Africa gives your business two powerful ways to connect with your audience: Text Messaging (SMS) and Voice Messaging, all managed from one easy-to-use platform. Create and manage messaging campaigns, organise your contacts and keep your customer lists up to date, all in one place. Track message delivery, monitor campaign performance and access clear reports to understand how your campaigns are performing and make informed decisions. With API integration, you can also connect Fish Africa to your existing business systems, allowing you to automate messages and make customer communication part of your everyday operations. One platform. Two powerful ways to connect. More opportunities to reach your customers.</p>
        </div>

        <div class="fa-grid">
          <!-- Text Messaging (SMS) -->
          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h4M8 12l2-2m-2 2l2 2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
            </div>
            <h3>Text Messaging (SMS)</h3>
            <p>Reach thousands of customers in seconds. Send messages to customers, employees and business contacts with ease, from marketing campaigns to reminders and important announcements.</p>
            <ul class="fa-features">
              <li>Text Messaging (SMS) across supported networks</li>
              <li>Marketing &amp; promotional campaigns</li>
              <li>Appointment reminders &amp; notifications</li>
              <li>Business updates &amp; announcements</li>
              <li>Contact &amp; campaign management</li>
              <li>Delivery &amp; performance monitoring</li>
            </ul>
          </article>

          <!-- Voice Messaging -->
          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            <h3>Voice Messaging</h3>
            <p>Let your message be heard. Reach your audience through pre-recorded voice messages delivered directly to mobile phones.</p>
            <ul class="fa-features">
              <li>Recorded voice broadcasts</li>
              <li>Announcements &amp; important alerts</li>
              <li>Promotional voice messages</li>
              <li>Local languages: Bemba, Nyanja, Tonga, Lozi &amp; English</li>
              <li>Reach across supported networks</li>
              <li>Campaign performance monitoring</li>
            </ul>
          </article>

        </div>
      </section>

      <!-- Why Choose Fish Africa -->
      <section id="features" class="section fa-features-section">
        <div class="section-head">
          <h2>Why Choose Fish Africa?</h2>
          <p>Simple, far-reaching messaging built for businesses that need to connect at scale.</p>
        </div>

        <div class="fa-features-grid">
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 4L12 14.01l-3-3"/></svg>
            </div>
            <h3>Simple to Use</h3>
            <p>Manage your messaging campaigns from one platform.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M2 12h20M12 2a15.3 15.3 0 010 20M12 2a15.3 15.3 0 000 20"/></svg>
            </div>
            <h3>Wider Reach</h3>
            <p>Connect with audiences across supported mobile networks.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
            </div>
            <h3>Local Languages</h3>
            <p>Communicate through voice messaging in familiar local languages.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
            </div>
            <h3>Time Saving</h3>
            <p>Reach large audiences without contacting people individually.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            </div>
            <h3>Campaign Insights</h3>
            <p>Monitor delivery and measure campaign performance.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path stroke-linecap="round" stroke-linejoin="round" d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
            </div>
            <h3>Business Integration</h3>
            <p>Connect communication services to your existing business systems through APIs.</p>
          </div>
        </div>
      </section>

      <!-- Who Can Benefit -->
      <section id="industries" class="section fa-audience">
        <div class="section-head">
          <h2>Who Can Benefit?</h2>
          <p>Fish Africa is ideal for businesses and organisations that need to communicate with large audiences.</p>
        </div>

        <ul class="fa-audience-grid">
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Banks and financial institutions
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Betting and gaming companies
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Schools and educational institutions
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            NGOs and development organisations
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Healthcare providers
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Retailers and businesses
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Government institutions
          </li>
          <li class="fa-audience-item">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/></svg>
            Agriculture and farming organisations
          </li>
        </ul>
      </section>

      <!-- Call to Action -->
      <section id="cta" class="section fa-cta">
        <div class="fa-cta-content">
          <h2>Ready to connect with your customers?</h2>
          <p>Join businesses using Fish Africa to build meaningful customer relationships with text messaging and voice messaging.</p>
          <div class="fa-cta-buttons">
            <a href="https://skywave.letsfish.africa/register" class="btn primary fa-cta-btn" target="_blank" rel="noopener">Start For Free</a>
            <a href="https://skywave.letsfish.africa/login" class="btn alt fa-cta-btn" target="_blank" rel="noopener">Sign In</a>
            <a href="https://skywave.letsfish.africa/" class="btn alt fa-cta-btn" target="_blank" rel="noopener">Visit Fish Africa Portal →</a>
          </div>
        </div>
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
          <a href="fishafrica">Fish Africa</a>
          <a href="malawi-office">Malawi Office</a>
          <a href="privacy-policy">Privacy Policy</a>
        </div>
        <div class="footer-right">
          <a href="index#contact">Contact Us</a>
          <div>&copy; <?php echo date('Y'); ?> Skywave Technologies</div>
        </div>
      </div>
    </footer>

    <script src="public/js/fishafrica.js" type="text/javascript"></script>
    <script src="public/js/nav.js" type="text/javascript"></script>
    <script defer="defer" type="text/javascript" src="https://skywavetechzm.odoo.com/im_livechat/loader/1"></script>        
    <script defer="defer" type="text/javascript" src="https://skywavetechzm.odoo.com/im_livechat/assets_embed.js"></script>
</body>
</html>