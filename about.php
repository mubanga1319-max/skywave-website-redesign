<?php
$title = 'Skywave — About Us';
$description = 'Skywave Technologies provides reliable, secure, and scalable business communication solutions — from VoIP to contact center systems.';
$canonical = '/about';
$css = [
    '/public/css/about.css',
];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'AboutPage',
        'name' => 'About – Skywave Technologies',
        'url' => 'https://skywavetech.co.zm/about',
    ],
];
$js = [
    '/public/js/about.js',
];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>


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

<?php require __DIR__ . '/app/partials/footer.php'; ?>
