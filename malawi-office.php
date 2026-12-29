<?php
$title = 'Skywave Malawi Office | Lilongwe';
$description = 'Visit or contact Skywave Technologies in Malawi: Plot 526 Songwe Street, New Area 12, Lilongwe. Tel +265 992 350 210, operations@mw.skywavetech.co.zm.';
$canonical = '/malawi-office';
$css = [
    '/public/css/fishafrica.css',
    '/public/css/offerings.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => 'Skywave Technologies Limited (Malawi)',
        'url' => 'https://mw.skywavetech.co.zm/',
        'logo' => 'https://skywavetech.co.zm/public/images/logo/skywave-tech-logo.webp',
        'telephone' => '+265992350210',
        'email' => 'operations@mw.skywavetech.co.zm',
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer support',
            'email' => 'helpdesk@mw.skywavetech.co.zm',
        ],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Plot 526 Songwe Street, New Area 12',
            'postOfficeBoxNumber' => '30269',
            'addressLocality' => 'Lilongwe',
            'addressCountry' => 'MW',
        ],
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
    <section class="hero fa-hero sw-hero--split">
      <div class="hero-content sw-office-hero">
        <div>
          <div class="fa-badge">Malawi Office</div>
          <h1>Skywave is in Lilongwe.</h1>
          <p class="fa-subheadline">Business communication solutions, supplied, installed and supported by our team in Malawi.</p>
          <div class="hero-ctas">
            <a href="tel:+265992350210" class="btn primary fa-cta-primary">Call +265 992 350 210</a>
            <a href="https://mw.skywavetech.co.zm/" class="btn alt fa-cta-secondary">Visit Skywave Malawi</a>
          </div>
        </div>
      </div>
    </section>

    <main>
      <!-- Office details -->
      <section id="office" class="section fa-products">
        <div class="section-head">
          <h2>Visit or Contact Us</h2>
          <p>Our Malawi team handles sales, installations and support across the country.</p>
        </div>

        <div class="sw-office">
          <div class="sw-office-card">
            <h3>Skywave Technologies Limited</h3>
            <dl class="sw-office-details">
              <div>
                <dt>Address</dt>
                <dd>Plot 526 Songwe Street<br>New Area 12<br>Lilongwe, Malawi</dd>
              </div>
              <div>
                <dt>Postal address</dt>
                <dd>PO Box 30269, Lilongwe</dd>
              </div>
              <div>
                <dt>Telephone</dt>
                <dd><a href="tel:+265992350210">+265 992 350 210</a></dd>
              </div>
              <div>
                <dt>Email</dt>
                <dd><a href="mailto:operations@mw.skywavetech.co.zm">operations@mw.skywavetech.co.zm</a></dd>
              </div>
              <div>
                <dt>Support</dt>
                <dd><a href="mailto:helpdesk@mw.skywavetech.co.zm">helpdesk@mw.skywavetech.co.zm</a></dd>
              </div>
              <div>
                <dt>Website</dt>
                <dd><a href="https://mw.skywavetech.co.zm/">mw.skywavetech.co.zm</a></dd>
              </div>
            </dl>
            <a class="fa-card-link" href="https://www.google.com/maps/search/?api=1&amp;query=Plot+526+Songwe+Street%2C+Area+12%2C+Lilongwe%2C+Malawi" target="_blank" rel="noopener">Get directions</a>
          </div>

          <div class="sw-office-map">
            <iframe title="Map of the Skywave Malawi office, Songwe Street, Area 12, Lilongwe"
                    src="https://www.google.com/maps?q=Songwe+Street%2C+Area+12%2C+Lilongwe%2C+Malawi&amp;output=embed"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          </div>
        </div>
      </section>

      <!-- What we offer in Malawi -->
      <section id="offer" class="section sw-process">
        <div class="section-head">
          <h2>What We Offer in Malawi</h2>
          <p>The same products and services as our Zambia office, delivered locally.</p>
        </div>
        <div class="fa-features-grid">
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="7" rx="2"/><rect x="3" y="13" width="18" height="7" rx="2"/></svg>
            </div>
            <h3>Products</h3>
            <p>VoIP PBX, call centre systems, gateways, conferencing and IP phones.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
            </div>
            <h3>Solutions</h3>
            <p>VoIP design, network maintenance, cloud migration and consultancy.</p>
          </div>
          <div class="fa-feature-card">
            <div class="fa-feature-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 14v-2a8 8 0 0116 0v2"/><rect x="2" y="14" width="5" height="6" rx="2"/><rect x="17" y="14" width="5" height="6" rx="2"/></svg>
            </div>
            <h3>Support</h3>
            <p>Installation, maintenance and remote support from our local team.</p>
          </div>
        </div>
      </section>

      <!-- CTA -->
      <section id="cta" class="section fa-cta">
        <div class="fa-cta-content">
          <h2>Talk to our Malawi team.</h2>
          <p>Call, email or visit us in Lilongwe to discuss your communication needs.</p>
          <div class="fa-cta-buttons">
            <a href="tel:+265992350210" class="btn primary fa-cta-btn">Call +265 992 350 210</a>
            <a href="mailto:operations@mw.skywavetech.co.zm" class="btn alt fa-cta-btn">Email Us</a>
            <a href="mailto:helpdesk@mw.skywavetech.co.zm" class="btn alt fa-cta-btn">Get Support</a>
            <a href="https://mw.skywavetech.co.zm/" class="btn alt fa-cta-btn">Skywave Malawi Website</a>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
