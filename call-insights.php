<?php
/**
 * /call-insights: marketing page for Call Insights, a monthly report on a company's own calls
 * (handover "Website handover: Call Insights marketing page", 31 Dec 2026).
 *   GET   the page
 *   POST  the free sample report form (app/lib/call_insights.php), then back here (303) with the result
 * Decided 31 Dec 2026: no prices on any package; enquiries to sales@; reply within two working days.
 * Must not say: customer names or quotes, real numbers or reports, ZICTA or other approval, real-time data,
 * alerts, a login or uptime promises, exact forecasts, links to Skywave's internal systems.
 */
require_once __DIR__ . '/app/lib/call_insights.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
$_SESSION['ci_token'] ??= bin2hex(random_bytes(16));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['ci_result'] = sw_ci_handle($_POST, (string) ($_SERVER['REMOTE_ADDR'] ?? ''));
    header('Location: /call-insights#enquiry', true, 303);
    exit;
}
$result = $_SESSION['ci_result'] ?? null;
unset($_SESSION['ci_result']);
$values = $result['values'] ?? [];
$errors = $result['errors'] ?? [];

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$val = fn(string $k) => $e($values[$k] ?? '');
$err = fn(string $k) => isset($errors[$k]) ? '<span class="ci-error" id="err-' . $k . '">' . $e($errors[$k]) . '</span>' : '';
$aria = fn(string $k) => isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="err-' . $k . '"' : '';
$failText = [
    'invalid' => 'Some details are missing or not valid. Please check the fields marked below.',
    'expired' => 'The page was open for a long time, so the form expired. Please send it again.',
    'limit' => 'We have already received several requests from you in the last hour. Please call or WhatsApp us instead.',
    'send' => 'Sorry, something went wrong on our side and your request was not sent.',
];

$img = '/public/images/call-insights/';
$picture = function (string $file, string $alt, string $caption, bool $eager = false) use ($img, $e) {
    $w = ['sample-report-overview' => [1792, 950], 'sample-calls-per-day' => [1760, 804], 'sample-busiest-hours' => [1760, 576],
          'sample-repeat-callers' => [1760, 460], 'sample-forecast' => [1760, 852]][$file];
    $h = round(900 * $w[1] / $w[0]);
    return '<figure class="ci-shot">'
        . '<a class="ci-shot__link" href="' . $img . $file . '.webp" data-zoom aria-label="' . $e('View larger: ' . $alt) . '">'
        . '<img src="' . $img . $file . '-900.webp" srcset="' . $img . $file . '-900.webp 900w, ' . $img . $file . '.webp ' . $w[0] . 'w"'
        . ' sizes="(max-width: 860px) 100vw, 560px" width="900" height="' . $h . '" alt="' . $e($alt) . '"'
        . ($eager ? ' fetchpriority="high"' : ' loading="lazy"') . ' decoding="async">'
        . '</a><figcaption><span class="ci-sample">Sample report</span> ' . $e($caption) . '</figcaption></figure>';
};

$report = [
    ['Answered and missed calls', 'See how many calls your team answered, day by day, and how that compares with the month before.',
     ['sample-calls-per-day', 'Line chart of answered, missed and failed calls for each day of a month']],
    ['Your busiest hours', 'Know when to have the most people on, by hour and by day.',
     ['sample-busiest-hours', 'Bar chart of average incoming calls by hour, highest at 10:00']],
    ['Repeat callers', 'Find out how many people ring again and again, so you can fix what they are calling about.',
     ['sample-repeat-callers', 'How many callers rang once, a few times or more than ten times, and which networks they use']],
    ['Outgoing calls', 'See how many of your calls are answered, and when your team dials most.', null],
    ['What to expect next', 'A 30-day forecast, included when your call pattern is steady enough to predict.',
     ['sample-forecast', 'Line chart of expected calls for the next 30 days with a likely range']],
    ['Periods of trouble', 'Any time that calls failed, with the date and how long it lasted.', null],
];
$packages = [
    ['basic', 'Basic', 'A monthly report on your calls, sent by email. Suits smaller offices.', 'Get a free sample report'],
    ['pro', 'Pro', 'Everything in Basic, plus a call-back list of missed callers and a short monthly review with us. Suits busy lines and sales teams.', 'Talk to us'],
    ['contact-centre', 'Contact Centre', 'Everything in Pro, plus staffing advice and a quarterly review meeting. Suits contact centres.', 'Talk to us'],
];

$title = 'Call Insights: monthly call reports for your business | Skywave Technologies';
$description = 'See answered and missed calls, busy hours and repeat callers on your Skywave numbers. Get a free sample call report for your business in Zambia.';
$canonical = '/call-insights';
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css', '/public/css/call-insights.css'];
$bodyClass = 'sw-page ci-page';
$headerClass = 'transparent';
$js = ['/public/js/fishafrica.js', '/public/js/call-insights.js'];
$schema = [[
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => 'Call Insights',
    'serviceType' => 'Business call reporting and analytics',
    'description' => 'A monthly report on the calls made and received on your Skywave numbers: answered and missed calls, busiest hours, repeat callers and outgoing calls.',
    'provider' => ['@type' => 'Organization', 'name' => 'Skywave Technologies', 'url' => 'https://skywavetech.co.zm'],
    'areaServed' => ['@type' => 'Country', 'name' => 'Zambia'],
    'url' => 'https://skywavetech.co.zm/call-insights',
]];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <!-- 1. Top of the page -->
      <section class="ci-hero">
        <div class="sw-wrap ci-hero__grid">
          <div class="ci-hero__text">
            <p class="ci-kicker">Call Insights</p>
            <h1>Know what happens to every call</h1>
            <p class="ci-hero__lead">Call Insights turns the calls on your Skywave numbers into a clear monthly report: who got through, who didn’t, and when to have your team ready.</p>
            <a class="sw-btn sw-btn--light ci-cta" href="#enquiry">Get a free sample report</a>
          </div>
          <div class="ci-hero__shot">
            <?= $picture('sample-report-overview', 'Sample call report showing incoming calls, callers, outgoing calls, talk minutes and key findings', 'for an invented company', true) ?>
          </div>
        </div>
      </section>

      <!-- 2. Questions it answers -->
      <section class="sw-band sw-band--white" aria-labelledby="questions">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="questions">Questions it answers</h2>
            <p>Clear call reports for offices, sales teams and contact centres in Zambia: missed call reports and business call analytics, in plain language.</p>
          </div>
          <ul class="ci-questions">
            <li>How many callers did we miss?</li>
            <li>When are our lines busiest?</li>
            <li>Who keeps calling back, and how often?</li>
            <li>How many calls should we expect next month?</li>
            <li>Did calls fail, and when?</li>
          </ul>
        </div>
      </section>

      <!-- 3. What is in the report -->
      <section class="sw-band sw-band--light" aria-labelledby="report">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="report">What is in the report</h2>
            <p>Every month, a clear picture of your calls. The pictures below come from a sample report with invented calls.</p>
          </div>
          <div class="ci-features">
<?php foreach ($report as $i => [$heading, $text, $pic]): ?>
            <article class="ci-feature<?= $pic ? '' : ' ci-feature--text' ?>">
              <div class="ci-feature__text">
                <h3><?= $e($heading) ?></h3>
                <p><?= $e($text) ?></p>
              </div>
<?php if ($pic): ?>
              <div class="ci-feature__shot"><?= $picture($pic[0], $pic[1], 'with invented figures') ?></div>
<?php endif; ?>
            </article>
<?php endforeach; ?>
          </div>
          <p class="ci-center"><a class="sw-btn ci-cta" href="#enquiry">Get a free sample report</a></p>
        </div>
      </section>

      <!-- 4. How it works -->
      <section class="sw-band sw-band--white" aria-labelledby="how">
        <div class="sw-wrap">
          <div class="sw-head"><h2 id="how">How it works</h2></div>
          <ol class="sw-checks">
            <li>You make and take calls on your Skywave numbers as usual. There is nothing to install.</li>
            <li>We prepare your report from those calls.</li>
            <li>You get a PDF to read, print or share with your team.</li>
          </ol>
          <p class="sw-note">Call Insights works on calls made and received on Skywave numbers. Existing customers can get a report from their own calls; a new customer needs a Skywave number first.</p>
        </div>
      </section>

      <!-- 5. Your data stays yours -->
      <section class="sw-band sw-band--light" aria-labelledby="data">
        <div class="sw-wrap ci-data">
          <h2 id="data">Your data stays yours</h2>
          <p>Each report covers only the calls on your own numbers. We don’t listen to or record calls to make it. We don’t sell call records or phone numbers.</p>
        </div>
      </section>

      <!-- Packages (no prices on the page, decided 31 Dec 2026) -->
      <section class="sw-band sw-band--white" aria-labelledby="packages">
        <div class="sw-wrap">
          <div class="sw-head">
            <h2 id="packages">Packages</h2>
            <p>From small offices to contact centre reporting in Lusaka and across Zambia.</p>
          </div>
          <div class="ci-packages">
<?php foreach ($packages as [$key, $name, $text, $button]): ?>
            <article class="ci-package">
              <h3><?= $e($name) ?></h3>
              <p class="ci-package__price">Ask us for a price</p>
              <p><?= $e($text) ?></p>
              <a class="sw-btn<?= $key === 'basic' ? '' : ' sw-btn--alt' ?>" href="#enquiry" data-package="<?= $e($key) ?>"><?= $e($button) ?></a>
            </article>
<?php endforeach; ?>
          </div>
        </div>
      </section>

      <!-- 6. Last call to action, with the form -->
      <section class="ci-final" id="enquiry" aria-labelledby="final">
        <div class="sw-wrap ci-final__grid">
          <div class="ci-final__text">
            <h2 id="final">See what your calls are telling you</h2>
            <p>Ask for a free sample report. If you already use Skywave numbers, we can prepare one from your own calls.</p>
          </div>
          <div class="ci-formbox">
<?php if ($result && $result['ok']): ?>
            <div class="ci-thanks" role="status" tabindex="-1">
              <div class="ci-thanks__icon" aria-hidden="true">&#10003;</div>
              <p>Thank you. We will reply within two working days.</p>
            </div>
<?php else: ?>
<?php if ($result): ?>
            <p class="ci-alert" role="alert" tabindex="-1"><?= $e($failText[$result['why']] ?? $failText['send']) ?>
<?php if (in_array($result['why'], ['limit', 'send'], true)): ?>
              Call <a href="tel:+260971260061">+260 971 260 061</a> or WhatsApp <a href="https://wa.me/260765651728" target="_blank" rel="noopener">+260 765 651 728</a>.
<?php endif; ?>
            </p>
<?php endif; ?>
            <form class="ci-form" method="post" action="/call-insights" novalidate>
              <input type="hidden" name="token" value="<?= $e($_SESSION['ci_token']) ?>">
              <input type="hidden" name="started" value="<?= time() ?>">
              <input type="hidden" name="package" value="<?= $val('package') ?>">
              <div class="ci-trap" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
              <div class="sw-fields sw-fields--2">
                <label>Name<input type="text" name="name" required maxlength="100" autocomplete="name" value="<?= $val('name') ?>"<?= $aria('name') ?>><?= $err('name') ?></label>
                <label>Company<input type="text" name="company" required maxlength="150" autocomplete="organization" value="<?= $val('company') ?>"<?= $aria('company') ?>><?= $err('company') ?></label>
                <label>Work email<input type="email" name="email" required maxlength="190" autocomplete="email" value="<?= $val('email') ?>"<?= $aria('email') ?>><?= $err('email') ?></label>
                <label><span>Phone <small>(optional)</small></span><input type="tel" name="phone" maxlength="30" autocomplete="tel" value="<?= $val('phone') ?>"<?= $aria('phone') ?>><?= $err('phone') ?></label>
              </div>
              <fieldset class="ci-choice"<?= $aria('uses_skywave') ?>>
                <legend>Do you use Skywave numbers today?</legend>
<?php foreach (SW_CI_USES as $k => $label): ?>
                <label><input type="radio" name="uses_skywave" value="<?= $k ?>" required<?= ($values['uses_skywave'] ?? '') === $k ? ' checked' : '' ?>> <?= $e($label) ?></label>
<?php endforeach; ?>
                <?= $err('uses_skywave') ?>
              </fieldset>
              <fieldset class="ci-choice">
                <legend>Calls a day, roughly <small>(optional)</small></legend>
<?php foreach (array_slice(SW_CI_VOLUME, 1, null, true) as $k => $label): ?>
                <label><input type="radio" name="calls_per_day" value="<?= $k ?>"<?= ($values['calls_per_day'] ?? '') === $k ? ' checked' : '' ?>> <?= $e($label) ?></label>
<?php endforeach; ?>
              </fieldset>
              <div class="sw-fields">
                <label><span>Message <small>(optional)</small></span><textarea name="message" rows="4" maxlength="4000"><?= $val('message') ?></textarea></label>
              </div>
              <button type="submit" class="sw-btn ci-submit">Get a free sample report</button>
              <p class="ci-privacy">We use these details only to reply to you. <a href="/privacy-policy#website-enquiries">Privacy notice</a></p>
            </form>
<?php endif; ?>
          </div>
        </div>
      </section>
    </main>

    <!-- Tap a picture to see it larger -->
    <dialog class="ci-zoom" aria-label="Larger picture">
      <form method="dialog"><button class="ci-zoom__close" aria-label="Close">&times;</button></form>
      <img alt="">
    </dialog>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
