<?php
/**
 * Support page: /support. Contacts, the support we offer, priorities and response, self-checks, FAQ.
 * Answers flagged true in $faq still need management to confirm; they are highlighted on the page.
 * Email: tickets go to helpdesk@ (decided 31 Dec 2026).
 */
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$tbc = fn(string $text, string $note = 'to confirm') => '<span class="sw-tbc" title="' . $e($note) . '">' . $e($text) . '</span>';

$phone = '+260 971 260 061';
$phoneHref = 'tel:+260971260061';
$whatsapp = '+260 765 651 728';
$whatsappHref = 'https://wa.me/260765651728?text=' . rawurlencode('Hello Skywave Support, ');
$email = 'helpdesk@skywavetech.co.zm';
$emailHref = 'mailto:' . $email . '?subject=' . rawurlencode('Support request: ') . '&body=' . rawurlencode(
    "Company:\nYour name and phone number:\nWhat is wrong (one line, all users, one site?):\nWhen did it start:\nAnything on the phone screen:\n");

$faq = [
    ['How do I log a support ticket?', 'Send an email to ' . $email . '. It goes straight into our ticket system, so nothing gets lost. For anything urgent, call or WhatsApp us as well.', false],
    ['What counts as urgent?', 'When nobody can make or receive calls, or a whole system or site is down. Call or WhatsApp us straight away; please do not only send an email.', false],
    ['Can you add a new user, phone or extension, or change our call menu?', 'Yes. These are normal requests: email us with the details and we will schedule the change.', false],
    ['Do you offer support contracts?', 'Yes. Support contracts are available across our range of solutions, shaped around how your business works. Talk to our team about the level of cover you need.', false],
    ['Do you support phones and systems you did not supply?', 'Support for equipment bought elsewhere is available across our range of solutions. Send us the make and model and our team will confirm the level of cover.', false],
];

$title = 'Support | Skywave Technologies Zambia';
$description = 'Get help with your Skywave phone system, call centre or network: call, WhatsApp or email our support team. Response times and quick checks.';
$canonical = '/support';
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js'];
$schema = [[
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(fn($q) => [
        '@type' => 'Question', 'name' => $q[0],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]],
    ], array_values(array_filter($faq, fn($q) => !$q[2]))),
]];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <!-- Banner with the three fastest ways to reach us -->
      <section class="sw-band sw-support-hero">
        <div class="sw-wrap">
          <h1>Need help? We're here.</h1>
          <p>For anything urgent, call or WhatsApp our support team. For everything else, email us and we'll pick it up.</p>
          <div class="sw-support-hero__ctas">
            <a class="sw-btn sw-btn--light" href="<?= $phoneHref ?>">Call <?= $e($phone) ?></a>
            <a class="sw-btn sw-btn--light" href="<?= $e($whatsappHref) ?>" target="_blank" rel="noopener">WhatsApp <?= $e($whatsapp) ?></a>
            <a class="sw-btn sw-btn--ghost" href="<?= $e($emailHref) ?>">Email <?= $e($email) ?></a>
          </div>
        </div>
      </section>

      <!-- How to reach us -->
      <section class="sw-band sw-band--light" aria-labelledby="reach">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="reach">How to reach us</h2>
            <p>Pick the way that fits how urgent it is.</p>
          </div>
          <div class="sw-reach">
            <a class="sw-reach__card" href="<?= $phoneHref ?>">
              <h3>Call</h3>
              <p class="sw-reach__value"><?= $e($phone) ?></p>
              <p>Best when calls are down or it can't wait.</p>
            </a>
            <a class="sw-reach__card" href="<?= $e($whatsappHref) ?>" target="_blank" rel="noopener">
              <h3>WhatsApp</h3>
              <p class="sw-reach__value"><?= $e($whatsapp) ?></p>
              <p>Urgent problems, or to send us a photo of an error.</p>
            </a>
            <a class="sw-reach__card" href="<?= $e($emailHref) ?>">
              <h3>Email</h3>
              <p class="sw-reach__value"><?= $e($email) ?></p>
              <p>Questions, changes and non-urgent faults. It opens a ticket automatically, so nothing gets lost.</p>
            </a>
          </div>
        </div>
      </section>

      <!-- What support covers -->
      <section class="sw-band sw-band--white" aria-labelledby="covers">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="covers">The support we provide</h2>
            <p>From the day we install your system, our local team looks after it.</p>
          </div>
          <div class="sw-covers">
            <div><h3>Installation and setup</h3><p>New phone systems, call centres and phones, set up and tested, plus moves to a new office.</p></div>
            <div><h3>Troubleshooting and repair</h3><p>We find and fix faults on phones, phone systems, lines and gateways, by phone or on site.</p></div>
            <div><h3>Changes and updates</h3><p>New users and extensions, call menus, opening hours, voicemail and call queues changed for you.</p></div>
            <div><h3>Monitoring and maintenance</h3><p>We keep systems updated and checked to cut downtime and make equipment last longer.</p></div>
            <div><h3>Network support</h3><p>Routers, switches and servers that your phones depend on.</p></div>
            <div><h3>Training</h3><p>We show your staff and receptionists how to use the phones and the system.</p></div>
          </div>
        </div>
      </section>

      <!-- Priorities and response -->
      <section class="sw-band sw-band--light" aria-labelledby="response">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="response">How fast we respond</h2>
            <p>A first response means a person from our support team replies and takes charge of your problem.</p>
          </div>
          <div class="sw-table-wrap">
            <table class="sw-table">
              <thead><tr><th>Priority</th><th>For example</th><th>Best way to reach us</th><th>First response</th></tr></thead>
              <tbody>
                <tr><td><span class="sw-pill sw-pill--urgent">Urgent</span></td><td>No calls in or out. The whole system or a site is down.</td><td>Call or WhatsApp</td><td>Within 30 minutes</td></tr>
                <tr><td><span class="sw-pill sw-pill--high">High</span></td><td>Part of the system is down: some users, one line or one site.</td><td>Call, WhatsApp or email</td><td>Within 30 minutes</td></tr>
                <tr><td><span class="sw-pill">Normal</span></td><td>A question, a change (add a user, change the call menu) or one faulty phone.</td><td>Email</td><td>Within 30 minutes</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Before you call -->
      <section class="sw-band sw-band--white" aria-labelledby="checks">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="checks">Before you call: 5 quick checks</h2>
            <p>These solve many common problems in a minute, and if they don't, they help us fix it faster.</p>
          </div>
          <ol class="sw-checks">
            <li><strong>Is it one phone or everyone?</strong> If only one phone is affected, the problem is usually that phone or its cable. If everyone is affected, it is more likely the internet, the phone system or the line. Tell us which when you contact us.</li>
            <li><strong>Is the phone's screen on?</strong> If it is dark, check the network cable is firmly plugged in at both ends (most phones get their power through that cable), and the power adapter if it has one.</li>
            <li><strong>Is the internet working?</strong> Open a website on a computer in the same office. If that fails too, restart your internet router and wait a few minutes.</li>
            <li><strong>Restart the phone.</strong> Unplug it (power or network cable) for 10 seconds, plug it back in and give it a minute or two to start up.</li>
            <li><strong>Note what you see.</strong> Any message on the screen, which extension, what you were doing and when it started. A photo of the screen on WhatsApp helps a lot.</li>
          </ol>
          <p class="sw-note">After a power cut, give the phone system a few minutes to start up fully before testing.</p>
        </div>
      </section>

      <!-- FAQ -->
      <section class="sw-band sw-band--light" aria-labelledby="faq">
        <div class="sw-wrap">
          <div class="sw-head"><h2 id="faq">Questions</h2></div>
          <div class="sw-faq">
<?php foreach ($faq as [$q, $a, $isTbc]): ?>
            <details>
              <summary><?= $e($q) ?></summary>
              <p><?= $isTbc ? $tbc($a) : $e($a) ?></p>
            </details>
<?php endforeach; ?>
          </div>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
