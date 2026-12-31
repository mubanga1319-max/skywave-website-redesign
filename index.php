<?php
$title = 'Skywave — Making Business Communication Simple, Easy, Relevant';
$description = 'Skywave Technologies provides reliable, secure, and scalable business communication solutions — from VoIP to contact center systems.';
$canonical = '/';
$css = [
    '/public/css/index.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'HomePage',
        'name' => 'Welcome to Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/',
    ],
];
$js = [
    '/public/js/index.js',
    '/public/js/reveal.js',
];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>

  
    <!-- SLIDING HERO -->
    <section class="sw-hero slider" id="hero">

      <div class="slides-container">

        <div class="slide slide1 sw-slide-cover">
          <div class="left">
            <div class="sw-tagline">Making business communication
              <strong>Simple</strong>, <strong>Easy</strong>, <strong>Relevant</strong>
            </div>

            <h1>Connecting businesses with communication that just works.</h1>

            <p>
              Skywave Technologies provides secure, scalable and tailored communication solutions
            from VoIP and contact center platforms to end-to-end business telephony.
            </p>
          <div class="sw-hero-btns">
            <a class="sw-btn sw-btn--light" href="/quote">Request a quote</a>
            <a class="sw-btn sw-btn--ghost" href="/products">See products</a>
          </div>
        </div>
        <img class="sw-hero-bg" src="/public/images/home/hero-office-team.webp" alt="" style="object-position:60% 5%">
        </div>

        <div class="slide slide2 sw-slide-cover">
          <div class="left">
            <h1>Authorized Yeastar Distributor</h1>
            <p>
              We provide enterprise-grade PBX, gateways, and UC solutions backed with certified support
              and expert deployment.
            </p>
          <div class="sw-hero-btns">
            <a class="sw-btn sw-btn--light" href="/quote">Request a quote</a>
            <a class="sw-btn sw-btn--ghost" href="/products">See products</a>
          </div>
        </div>
        <img class="sw-hero-bg" src="/public/images/home/hero-wallboard.webp" alt="" style="object-position:95% center" loading="lazy">
        </div>

        <div class="slide slide3 sw-slide-cover">
          <div class="left">
            <h1>End-to-End Communication Solutions</h1>
            <p>
              From cloud PBX to on-site IP telephony, our team ensures seamless deployment, integration,
              and ongoing support.
            </p>
          <div class="sw-hero-btns">
            <a class="sw-btn sw-btn--light" href="/quote">Request a quote</a>
            <a class="sw-btn sw-btn--ghost" href="/products">See products</a>
          </div>
        </div>
        <img class="sw-hero-bg" src="/public/images/home/hero-office.webp" alt="" style="object-position:45% center" loading="lazy">
        </div>

      </div>

      <div class="slider-controls">
        <button type="button" class="control prev" aria-label="Previous slide">&#10094;</button>
        <button type="button" class="control next" aria-label="Next slide">&#10095;</button>
      </div>

      <div class="slider-indicators">
        <span class="dot active"></span>
        <span class="dot"></span>
        <span class="dot"></span>
      </div>

    </section>


    <!-- ABOUT -->
    <section class="section" id="about">
      <div class="sw-split">
        <div class="sw-split-text sw-reveal" data-reveal="left">
      <div class="section-head">
        <h2>About Skywave</h2>
      </div>

      <div>
        <p>
          Skywave Technologies delivers bespoke business communication systems across Zambia and beyond. 
          We specialise in VoIP deployments, contact center solutions, and managed communication services 
          that help businesses communicate reliably and reduce costs.
        </p>
        <a class="sw-btn sw-btn--alt" href="/about">Know More</a>
      </div>
        </div>
        <div class="sw-split-photo sw-reveal" data-reveal="right"><img src="/public/images/home/people-about.webp" alt="A business team in a meeting around a laptop" width="960" height="640" loading="lazy"></div>
      </div>
    </section>

    <!-- WHAT WE DO -->
    <section class="section" id="offerings">
      <div class="section-head">
        <h2>What We Do Best</h2>
      </div>

      <div class="cards">
        <div class="card">
          <img class="sw-card-photo" src="/public/images/home/card-products.webp" alt="IP phone on an office desk" loading="lazy">
          <h3>Products</h3>
          <p>Hardware & software products including IP PBX, gateways, and endpoints from trusted brands.</p>
          <a class="sw-btn sw-btn--alt" href="/products">View Products</a>
        </div>

        <div class="card">
          <img class="sw-card-photo" src="/public/images/home/card-services.webp" alt="Engineer on a phone call on site" loading="lazy">
          <h3>Services</h3>
          <p>Installation, integration, and managed VoIP services tailored to your business.</p>
          <a class="sw-btn sw-btn--alt" href="/services">Explore Services</a>
        </div>

        <div class="card">
          <img class="sw-card-photo" src="/public/images/home/card-solutions.webp" alt="A woman on a video call on her laptop" loading="lazy">
          <h3>Solutions</h3>
          <p>Contact center, call routing, and unified communication systems for customer-focused businesses.</p>
          <a class="sw-btn sw-btn--alt" href="/solutions">See Solutions</a>
        </div>
      </div>
    </section>

    <!-- CALL INSIGHTS TEASER -->
    <section class="sw-ci-teaser" aria-labelledby="ci-teaser">
      <div class="sw-ci-teaser__box">
        <div>
          <h2 id="ci-teaser">Call Insights</h2>
          <p>Find out how many calls you miss, when you are busiest and who keeps calling back.</p>
        </div>
        <a class="sw-btn sw-btn--light" href="/call-insights">See how it works</a>
      </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="section" id="why">
      <div class="section-head">
        <h2>Why Choose Skywave</h2>
      </div>

      <div class="sw-split sw-split--flip">
        <div class="sw-split-photo sw-reveal" data-reveal="left"><img src="/public/images/home/people-why.webp" alt="Colleagues looking at a laptop together" width="960" height="640" loading="lazy"></div>
      <div class="features">
        <div class="card">
          <span class="sw-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l2.6 5.3 5.9.9-4.3 4.1 1 5.8L12 16.4 6.8 19.1l1-5.8L3.5 9.2l5.9-.9z"/></svg></span>
          <h3>Expertise</h3>
          <p>Our team of skilled professionals is experienced in diverse business communication solutions.</p>
        </div>
        <div class="card">
          <span class="sw-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/></svg></span>
          <h3>Customization</h3>
          <p>We tailor our solutions to align with your business goals and challenges.</p>
        </div>
        <div class="card">
          <span class="sw-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/></svg></span>
          <h3>Reliable Support</h3>
          <p>Ongoing support to ensure systems operate smoothly.</p>
        </div>
        <div class="card">
          <span class="sw-why-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l4 4L19 6"/></svg></span>
          <h3>Proven Track Record</h3>
          <p>Trusted by businesses across Zambia and beyond.</p>
        </div>
      </div>
    </div>
    </section>

<!-- STATISTICS -->
<section class="section stats-section" id="stats">
  <div class="section-head">
    <h2>Our Impact in Numbers</h2>
  </div>

  <div class="sw-split">
  <div class="stats-grid">
    <div class="stat-card">
      <h3><span class="counter" data-target="200">0</span>+</h3>
      <p>Customers</p>
    </div>

    <div class="stat-card">
      <h3><span class="counter" data-target="2000">0</span>+</h3>
      <p>Users</p>
    </div>

    <div class="stat-card">
      <h3><span class="counter" data-target="20">0</span>+</h3>
      <p>Partners</p>
    </div>

    <div class="stat-card">
      <h3><span class="counter" data-target="300">0</span>+</h3>
      <p>Projects Delivered</p>
    </div>
  </div>
  <div class="sw-split-photo sw-reveal" data-reveal="right"><img src="/public/images/home/people-numbers.webp" alt="A team celebrating a result in the office" width="960" height="640" loading="lazy"></div>
  </div>
</section>

<!-- CUSTOMERS -->
<section class="section" id="customers">
  <div class="section-head">
    <h2>Our Customers</h2>
  </div>

  <div class="logos-slider">
    <div class="logos-row">

      <img class="large-logo" src="/public/images/logo/customers/proflight_zambia.jpeg" alt="Proflight Zambia">
      <img src="/public/images/logo/customers/salor_panda.jpeg" alt="Solar Panda">
      <img src="/public/images/logo/customers/ihm.png" alt="IHM">
      <img class="large-logo" src="/public/images/logo/customers/jlr.png" alt="JLR">
      <img class="large-logo" src="/public/images/logo/customers/afriseed.jpg" alt="Afriseed">
      <img class="large-logo" src="/public/images/logo/customers/alpha direct.png" alt="Alpha Direct">
      <img class="large-logo" src="/public/images/logo/customers/cgc.png" alt="Consolidated Gold Company of Zambia">
      <img src="/public/images/logo/customers/continuum.png" alt="Continuum">
      <img class="large-logo" src="/public/images/logo/customers/tiz.png" alt="TIZ">
      <img class="large-logo" src="/public/images/logo/customers/Infratel_email_logo.png" alt="Infratel">
      <img class="large-logo2" src="/public/images/logo/customers/canterbury.png" alt="Canterbury">
      <img src="/public/images/logo/customers/yango.jpg" alt="Yango">
      <img class="large-logo" src="/public/images/logo/customers/wg.webp" alt="Wonderfulgroup">
      <img class="large-logo2" src="/public/images/logo/customers/chaminuka.jpg" alt="Chaminuka">
      <img class="large-logo" src="/public/images/logo/customers/Kwacha Loans Limited.png" alt="Kwacha Loans Limited">
      <img class="large-logo2" src="/public/images/logo/customers/fremlex.jpg" alt="FREMLEX">
      <img class="large-logo2" src="/public/images/logo/customers/amz.jpg" alt="AMZ">
      <img class="large-logo2" src="/public/images/logo/customers/ecobank.jpg" alt="EcoBank">
      <img class="large-logo2" src="/public/images/logo/customers/vitalite.jpg" alt="Vitalite">
      <img class="large-logo2" src="/public/images/logo/customers/general.jpg" alt="general">
      <img class="large-logo2" src="/public/images/logo/customers/cfu.png" alt="cfu">
      <img class="large-logo2" src="/public/images/logo/customers/titan.png" alt="Titan">
      <img class="large-logo2" src="/public/images/logo/customers/nico.webp" alt="NICO">
      <img class="large-logo2" src="/public/images/logo/customers/simba.jpg" alt="SIMBA">
      <img class="large-logo2" src="/public/images/logo/customers/dlp.jpg" alt="DLP">
      <img class="large-logo2" src="/public/images/logo/customers/status.png" alt="STATUS">
      <img class="large-logo2" src="/public/images/logo/customers/Pioneer.jpg" alt="PIONEER">
      <img class="large-logo" src="/public/images/logo/customers/lolc.jpg" alt="LOLC">
      <img class="large-logo2" src="/public/images/logo/customers/sda.png" alt="SDA">
      <img class="large-logo" src="/public/images/logo/customers/shreeji.png" alt="SHREEJI">
      <img class="large-logo2" src="/public/images/logo/customers/uniflex.png" alt="UNIFLEX">
      

      <!-- duplicate logos for smooth looping -->
      <img class="large-logo" src="/public/images/logo/customers/proflight_zambia.jpeg" alt="Proflight Zambia">
      <img src="/public/images/logo/customers/salor_panda.jpeg" alt="Solar Panda">
      <img src="/public/images/logo/customers/ihm.png" alt="IHM">
      <img class="large-logo" src="/public/images/logo/customers/jlr.png" alt="JLR">
      <img class="large-logo" src="/public/images/logo/customers/afriseed.jpg" alt="Afriseed">
      <img class="large-logo" src="/public/images/logo/customers/alpha direct.png" alt="Alpha Direct">
      <img class="large-logo" src="/public/images/logo/customers/cgc.png" alt="Consolidated Gold Company of Zambia">
      <img src="/public/images/logo/customers/continuum.png" alt="Continuum">
      <img class="large-logo" src="/public/images/logo/customers/tiz.png" alt="TIZ">
      <img class="large-logo" src="/public/images/logo/customers/Infratel_email_logo.png" alt="Infratel">
      <img class="large-logo2" src="/public/images/logo/customers/canterbury.png" alt="Canterbury">
      <img src="/public/images/logo/customers/yango.jpg" alt="Yango">
      <img class="large-logo" src="/public/images/logo/customers/wg.webp" alt="Wonderfulgroup">
      <img class="large-logo2" src="/public/images/logo/customers/chaminuka.jpg" alt="Chaminuka">
      <img class="large-logo" src="/public/images/logo/customers/Kwacha Loans Limited.png" alt="Kwacha Loans Limited">
      <img class="large-logo2" src="/public/images/logo/customers/fremlex.jpg" alt="FREMLEX">
      <img class="large-logo2" src="/public/images/logo/customers/amz.jpg" alt="AMZ">
      <img class="large-logo2" src="/public/images/logo/customers/ecobank.jpg" alt="EcoBank">
      <img class="large-logo2" src="/public/images/logo/customers/vitalite.jpg" alt="Vitalite">
      <img class="large-logo2" src="/public/images/logo/customers/general.jpg" alt="general">
      <img class="large-logo2" src="/public/images/logo/customers/cfu.png" alt="cfu">
      <img class="large-logo2" src="/public/images/logo/customers/titan.png" alt="Titan">
      <img class="large-logo2" src="/public/images/logo/customers/nico.webp" alt="NICO">
      <img class="large-logo2" src="/public/images/logo/customers/simba.jpg" alt="SIMBA">
      <img class="large-logo2" src="/public/images/logo/customers/dlp.jpg" alt="DLP">
      <img class="large-logo2" src="/public/images/logo/customers/status.png" alt="STATUS">
      <img class="large-logo2" src="/public/images/logo/customers/Pioneer.jpg" alt="PIONEER">
      <img class="large-logo" src="/public/images/logo/customers/lolc.jpg" alt="LOLC">
      <img class="large-logo2" src="/public/images/logo/customers/sda.png" alt="SDA">
      <img class="large-logo" src="/public/images/logo/customers/shreeji.png" alt="SHREEJI">
      <img class="large-logo2" src="/public/images/logo/customers/uniflex.png" alt="UNIFLEX">
      

    </div>
  </div>
</section>

    <!-- TESTIMONIALS
    <section class="section" id="testimonials">
      <h2>What Our Customers Say</h2>
      <div class="testimonials" id="testimonial-wrap">
        <div class="slide active">
          <blockquote>"Skywave’s contact center solution improved our response times and reduced call costs."</blockquote>
          <div class="testimonial-author">
            <div>
              <strong>Paul K.</strong><br><small>Operations Manager — TecSolutions</small>
            </div>
          </div>
        </div>

        <div class="slide">
          <blockquote>"Professional team, excellent support during deployment and after. Highly recommended!"</blockquote>
          <div class="testimonial-author">
            <div>
              <strong>Mary T.</strong><br><small>IT Lead — GlobaNet</small>
            </div>
          </div>
        </div>

        <div style="margin-top:1rem;text-align:center;">
          <button class="btn alt" onclick="prevTestimonial()">Prev</button>
          <button class="btn primary" onclick="nextTestimonial()">Next</button>
        </div>
      </div>
    </section>-->

    <!-- PARTNERS -->
    <section class="section" id="partners">
      <div class="section-head">
        <h2>Partners & Brands</h2>
      </div>
      <ul class="sw-brand-grid">
        <li><a href="/products/all#yealink"><img src="/public/images/brands/yealink.png" alt="Yealink" loading="lazy"></a></li>
        <li><a href="/products/all#yeastar"><img src="/public/images/brands/yeast.png" alt="Yeastar" loading="lazy"></a></li>
        <li><a href="/products/all#fanvil"><img src="/public/images/brands/Fanvil.jpeg" alt="Fanvil" loading="lazy"></a></li>
        <li><a href="/products/all#grandstream"><img src="/public/images/brands/grand.png" alt="Grandstream" loading="lazy"></a></li>
      </ul>
    </section>

    <!-- CONTACT -->
    <section class="section contact-section" id="contact">
      <div class="sw-split sw-split--contact">
      <div class="sw-split-text sw-reveal" data-reveal="left">
      <div class="section-head">
        <h2>Get in Touch</h2>
        <p class="contact-intro">
          Have a question or a project in mind? Reach us through any of the channels below —
          we reply to every enquiry.
        </p>
      </div>

      <div class="contact-grid contact-grid-phones">
        <div class="contact-card">
          <span class="contact-label">Call us</span>
          <a href="tel:+260971260061">+260 971 260 061</a>
        </div>

        <div class="contact-card">
          <span class="contact-label">WhatsApp</span>
          <a href="https://wa.me/260765651728" target="_blank" rel="noopener">+260 765 651 728</a>
        </div>
      </div>
      </div>
      <div class="sw-split-photo sw-reveal" data-reveal="right"><img src="/public/images/home/people-contact.webp" alt="A man talking on his phone while working on a laptop" width="960" height="640" loading="lazy"></div>
      </div>

      <div class="contact-grid contact-grid-emails">
        <div class="contact-card">
          <span class="contact-label">Helpdesk</span>
          <a href="mailto:helpdesk@skywavetech.co.zm">helpdesk@skywavetech.co.zm</a>
        </div>

        <div class="contact-card">
          <span class="contact-label">Support</span>
          <a href="mailto:support@skywavetech.co.zm">support@skywavetech.co.zm</a>
        </div>

        <div class="contact-card">
          <span class="contact-label">Sales</span>
          <a href="mailto:sales@skywavetech.co.zm">sales@skywavetech.co.zm</a>
        </div>
      </div>

      <p class="contact-office">
        Looking for our Malawi team? <a href="/malawi-office">Skywave Malawi office, Lilongwe &rarr;</a>
      </p>

      <div class="contact-actions">
        <a class="btn primary contact-chat" href="https://www.skywavetech.cloud/" target="_blank" rel="noopener">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 0 1-4-.8L3 21l1.8-5A7.5 7.5 0 0 1 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z"/>
          </svg>
          Chat with Us
        </a>
      </div>
    </section>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
