<?php
require_once __DIR__ . '/app/lib/products.php';
$products = sw_products();
$cardCounts = sw_card_counts();
$title = 'Skywave — Products';
$description = 'Business communication products from Skywave Technologies: VoIP PBX, call center systems, gateways, conferencing systems and IP phones from trusted brands.';
$canonical = '/products';
$css = [
    '/public/css/fishafrica.css',
    '/public/css/offerings.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => 'Products – Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/products',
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
      <div class="hero-content">
        <div>
          <div class="fa-badge">Products</div>
          <h1>Quality products to power your business.</h1>
          <p class="fa-subheadline">IP PBX systems, call center platforms, gateways, conferencing and IP phones from the brands we partner with, supplied and set up by our team.</p>
          <div class="hero-ctas">
            <a href="/products/all" class="btn primary fa-cta-primary">Browse products</a>
            <a href="https://www.skywavetech.cloud/appointment" class="btn alt fa-cta-secondary" target="_blank" rel="noopener">Talk to Sales</a>
          </div>
        </div>
        <div class="sw-hero-media">
          <img src="/public/images/heroslide/hero2.png" alt="IP desk phone, headset, mobile softphone and laptop running a Yeastar phone system" width="500" height="500">
        </div>
      </div>
    </section>

    <main>
      <!-- Product range -->
      <section id="products" class="section fa-products">
        <div class="section-head">
          <h2>Our Product Range</h2>
          <p>Everything your business needs to make, route and manage calls, in the office or on the move.</p>
        </div>

        <div class="fa-grid sw-grid-3">
          <article class="fa-card">
            <a class="sw-cat-img" href="/products/pbx" tabindex="-1" aria-hidden="true"><img src="/public/images/products/yeastar/yeastar-p560-1.webp" alt="Yeastar P-Series phone system" width="1000" height="750" loading="lazy"></a>
            <h3>VoIP PBX</h3>
            <p>A modern, internet-based phone system that cuts costs and reduces your reliance on traditional phone lines.</p>
            <ul class="fa-features">
              <li>Call routing &amp; IVR menus</li>
              <li>Voicemail-to-email</li>
              <li>Remote and mobile extensions</li>
              <li>Scales as your team grows</li>
            </ul>
            <a href="/products/pbx" class="fa-card-link"><?= $cardCounts['pbx'] ?> products</a>
          </article>

          <article class="fa-card">
            <a class="sw-cat-img" href="/products/call-center" tabindex="-1" aria-hidden="true"><img src="/public/images/products/sangoma/sangoma-hc120-1.webp" alt="Call centre headset" width="1000" height="750" loading="lazy"></a>
            <h3>Call Center Systems</h3>
            <p>Call center platforms that streamline customer interactions and help your agents handle high call volumes with ease.</p>
            <ul class="fa-features">
              <li>Automatic call distribution</li>
              <li>Real-time reporting</li>
              <li>Call monitoring</li>
              <li>CRM integration</li>
            </ul>
            <a href="/products/call-center" class="fa-card-link"><?= $cardCounts['call-center'] ?> products</a>
          </article>

          <article class="fa-card">
            <a class="sw-cat-img" href="/products/gateways" tabindex="-1" aria-hidden="true"><img src="/public/images/products/yeastar/yeastar-ta1600-1.webp" alt="Yeastar analog gateway" width="1000" height="750" loading="lazy"></a>
            <h3>Analog / GSM / ISDN Gateways</h3>
            <p>Bridge traditional telephony and modern IP communication by connecting legacy lines and mobile networks to your VoIP system.</p>
            <ul class="fa-features">
              <li>Analog, GSM &amp; ISDN options</li>
              <li>Cost-effective call routing</li>
              <li>Backup routes for reliability</li>
              <li>Works with your existing lines</li>
            </ul>
            <a href="/products/gateways" class="fa-card-link"><?= $cardCounts['gateways'] ?> products</a>
          </article>

          <article class="fa-card">
            <a class="sw-cat-img" href="/products/conferencing" tabindex="-1" aria-hidden="true"><img src="/public/images/products/yealink/yealink-cp965-1.webp" alt="Yealink conference phone" width="1000" height="750" loading="lazy"></a>
            <h3>Video &amp; Audio Conferencing</h3>
            <p>Conferencing systems for clear, secure virtual meetings, presentations and training sessions from any location.</p>
            <ul class="fa-features">
              <li>Clear audio and video</li>
              <li>Secure connectivity</li>
              <li>Easy-to-use meeting tools</li>
              <li>Meeting rooms to remote teams</li>
            </ul>
            <a href="/products/conferencing" class="fa-card-link"><?= $cardCounts['conferencing'] ?> products</a>
          </article>

          <article class="fa-card">
            <a class="sw-cat-img" href="/products/ip-phones" tabindex="-1" aria-hidden="true"><img src="/public/images/products/yealink/yealink-t54w-1.webp" alt="Yealink IP desk phone" width="1000" height="750" loading="lazy"></a>
            <h3>IP Phones</h3>
            <p>Professional desk phones with high-definition voice that work seamlessly with your VoIP PBX.</p>
            <ul class="fa-features">
              <li>HD voice quality</li>
              <li>Programmable keys</li>
              <li>Multi-line support</li>
              <li>Integrates with your PBX</li>
            </ul>
            <a href="/products/ip-phones" class="fa-card-link"><?= $cardCounts['ip-phones'] ?> products</a>
          </article>
        </div>
        <p class="sw-showall"><a href="/products/all" class="sw-btn sw-btn--alt">Show all <?= count($products) ?> products &rarr;</a></p>
      </section>

      <!-- Brands -->
      <section id="brands" class="section sw-brands">
        <div class="section-head">
          <h2>Brands We Supply</h2>
          <p>We work with leading manufacturers, so you get dependable hardware backed by local support.</p>
        </div>
        <ul class="sw-brand-grid">
          <li><a href="/products/all#yealink"><img src="/public/images/brands/yealink.png" alt="Yealink" loading="lazy"></a></li>
          <li><a href="/products/all#yeastar"><img src="/public/images/brands/yeast.png" alt="Yeastar" loading="lazy"></a></li>
          <li><a href="/products/all#fanvil"><img src="/public/images/brands/Fanvil.jpeg" alt="Fanvil" loading="lazy"></a></li>
          <li><a href="/products/all#grandstream"><img src="/public/images/brands/grand.png" alt="Grandstream" loading="lazy"></a></li>
          <li><a href="/products/all#sangoma"><img src="/public/images/brands/sang.png" alt="Sangoma" loading="lazy"></a></li>
        </ul>
      </section>

      <!-- CTA -->
      <section id="cta" class="section fa-cta">
        <div class="fa-cta-content">
          <h2>Not sure which product fits?</h2>
          <p>Tell us how your team works and we'll recommend the right setup, then supply, install and support it.</p>
          <div class="fa-cta-buttons">
            <a href="https://www.skywavetech.cloud/appointment" class="btn primary fa-cta-btn" target="_blank" rel="noopener">Book a Consultation</a>
            <a href="https://wa.me/260765651728" class="btn alt fa-cta-btn" target="_blank" rel="noopener">WhatsApp Us</a>
            <a href="tel:+260971260061" class="btn alt fa-cta-btn">Call +260 971 260 061</a>
          </div>
        </div>
      </section>
    </main>

    <!-- FOOTER -->

<?php require __DIR__ . '/app/partials/footer.php'; ?>
