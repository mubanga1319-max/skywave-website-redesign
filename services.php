<?php
$title = 'Skywave Services | Expert Business Communication Services';
$description = 'Skywave services: unified communications, hosted and cloud telephony, and equipment and network service and maintenance for businesses in Zambia and beyond.';
$canonical = '/services';
$css = [
    '/public/css/fishafrica.css',
    '/public/css/offerings.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Services – Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/services',
    ],
];
$bodyClass = 'sw-page';
$headerClass = 'transparent';
$js = [
    '/public/js/fishafrica.js',
];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>


    <!-- Hero -->
    <section class="hero fa-hero sw-hero--services">
      <div class="hero-content">
        <div class="fa-badge">Services</div>
        <h1>Expert services you can trust.</h1>
        <p class="fa-subheadline">Unified communications, cloud telephony and hands-on maintenance that keep your business connected every day.</p>
        <div class="hero-ctas">
          <a href="https://www.skywavetech.cloud/appointment" class="btn primary fa-cta-primary" target="_blank" rel="noopener">Schedule a Call</a>
          <a href="#services" class="btn alt fa-cta-secondary">Explore Services</a>
        </div>
      </div>
    </section>

    <main>
      <!-- Services grid -->
      <section id="services" class="section fa-products">
        <div class="section-head">
          <h2>Our Services</h2>
          <p>Practical, managed services that keep your communication running smoothly.</p>
        </div>

        <div class="fa-grid sw-grid-3">
          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/><path stroke-linecap="round" d="M8 9h8M8 13h5"/></svg>
            </div>
            <h3>Unified Communication Systems</h3>
            <p>Voice, video, messaging and collaboration combined into one platform your team can use from any device.</p>
            <ul class="fa-features">
              <li>Voice calling &amp; video conferencing</li>
              <li>Instant messaging &amp; email</li>
              <li>File sharing &amp; collaboration</li>
              <li>Accessible from any device</li>
            </ul>
            <a href="https://www.skywavetech.cloud/appointment" class="fa-card-link" target="_blank" rel="noopener">Schedule a call</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 10h-1.26A8 8 0 109 20h9a5 5 0 000-10z"/><path stroke-linecap="round" d="M10 14h4"/></svg>
            </div>
            <h3>Hosted &amp; Cloud Telephony</h3>
            <p>A full phone system delivered over the internet, with no expensive on-site PBX hardware to buy.</p>
            <ul class="fa-features">
              <li>Lower upfront costs</li>
              <li>Extensions &amp; advanced call features</li>
              <li>Supports remote work</li>
              <li>Scales easily</li>
            </ul>
            <a href="https://www.skywavetech.cloud/appointment" class="fa-card-link" target="_blank" rel="noopener">Schedule a call</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8M12 17v4M7 10l3 3 7-7"/></svg>
            </div>
            <h3>Equipment &amp; Network Service and Maintenance</h3>
            <p>Installation, monitoring, troubleshooting and repair of your communication and network infrastructure.</p>
            <ul class="fa-features">
              <li>Routers, switches &amp; servers</li>
              <li>Telephony systems &amp; IT hardware</li>
              <li>Less downtime, better security</li>
              <li>Longer equipment lifespan</li>
            </ul>
            <a href="https://www.skywavetech.cloud/appointment" class="fa-card-link" target="_blank" rel="noopener">Schedule a call</a>
          </article>

          <article class="fa-card">
            <div class="fa-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
            </div>
            <h3>Call Insights</h3>
            <p>Find out how many calls you miss, when you are busiest and who keeps calling back.</p>
            <ul class="fa-features">
              <li>Answered and missed calls</li>
              <li>Your busiest hours</li>
              <li>Repeat callers</li>
              <li>A clear monthly report</li>
            </ul>
            <a href="/call-insights" class="fa-card-link">See how it works</a>
          </article>
        </div>
      </section>

      <!-- Why Skywave -->
      <section id="why" class="section sw-process">
        <div class="section-head">
          <h2>Why Businesses Choose Skywave</h2>
          <p>Local expertise and support you can reach when it matters.</p>
        </div>
        <div class="fa-features-grid">
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path stroke-linecap="round" stroke-linejoin="round" d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"/></svg>
            </div>
            <h3>Expertise</h3>
            <p>Skilled professionals experienced in business communication solutions.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></svg>
            </div>
            <h3>Customisation</h3>
            <p>Solutions tailored to your business goals and challenges.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 14v-2a8 8 0 0116 0v2"/><rect x="2" y="14" width="5" height="6" rx="2"/><rect x="17" y="14" width="5" height="6" rx="2"/></svg>
            </div>
            <h3>Reliable Support</h3>
            <p>Ongoing support to keep your systems running smoothly.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 11.08V12a10 10 0 11-5.93-9.14"/><path stroke-linecap="round" stroke-linejoin="round" d="M22 4L12 14.01l-3-3"/></svg>
            </div>
            <h3>Proven Track Record</h3>
            <p>Trusted by businesses across Zambia and beyond.</p>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section id="cta" class="section fa-cta">
        <div class="fa-cta-content">
          <h2>Need a hand with your systems?</h2>
          <p>Talk to our team about setup, migration or ongoing maintenance.</p>
          <div class="fa-cta-buttons">
            <a href="https://www.skywavetech.cloud/appointment" class="btn primary fa-cta-btn" target="_blank" rel="noopener">Schedule a Call</a>
            <a href="https://wa.me/260765651728" class="btn alt fa-cta-btn" target="_blank" rel="noopener">WhatsApp Us</a>
            <a href="mailto:helpdesk@skywavetech.co.zm" class="btn alt fa-cta-btn">Email Support</a>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
