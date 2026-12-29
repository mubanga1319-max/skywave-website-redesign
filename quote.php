<?php
/**
 * /quote: the guided quote journey (decided 18 Dec 2026).
 *   GET              the journey (?product=<slug> pre-selects a product, ?post=<slug> notes the blog post)
 *   POST action=suggest   JSON: the suggested setup for the answers so far (app/lib/quote.php)
 *   POST action=send      checks, saves, emails Sales and the customer, then /quote/sent
 */
require_once __DIR__ . '/app/lib/quote.php';
require_once __DIR__ . '/app/lib/blog.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
$_SESSION['quote_token'] ??= bin2hex(random_bytes(16));

$action = $_SERVER['REQUEST_METHOD'] === 'POST' ? (string) ($_POST['action'] ?? '') : '';

if ($action === 'suggest') {
    header('Content-Type: application/json');
    if (!hash_equals($_SESSION['quote_token'], (string) ($_POST['token'] ?? ''))) {
        http_response_code(403);
        echo json_encode(['error' => 'expired']);
        exit;
    }
    echo json_encode(['lines' => sw_quote_suggest(sw_quote_answers($_POST))], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'send') {
    require_once __DIR__ . '/app/lib/quote_send.php';
    $fail = function (string $why, string $log = '') {
        if ($log !== '') {
            error_log('quote: ' . $log);
        }
        $_SESSION['quote_result'] = ['ok' => false, 'why' => $why];
        header('Location: /quote/sent', true, 303);
        exit;
    };
    if (!hash_equals($_SESSION['quote_token'], (string) ($_POST['token'] ?? ''))) {
        $fail('expired', 'bad token');
    }
    if (($_POST['website'] ?? '') !== '' || (time() - (int) ($_POST['started'] ?? 0)) < 5) {
        // Spam trap or sent too fast to be a person: look normal, keep nothing
        $_SESSION['quote_result'] = ['ok' => true, 'reference' => sw_quote_reference(), 'name' => '', 'emailed' => true];
        header('Location: /quote/sent', true, 303);
        exit;
    }

    $mode = ($_POST['mode'] ?? '') === 'special' ? 'special' : 'journey';
    $name = sw_cut((string) ($_POST['name'] ?? ''), 100);
    $email = sw_cut((string) ($_POST['email'] ?? ''), 190);
    $phone = sw_cut((string) ($_POST['phone'] ?? ''), 30);
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\+?[0-9 ()-]{7,30}$/', $phone)) {
        $fail('invalid', 'invalid contact');
    }
    $answers = sw_quote_answers($_POST);
    $items = [];
    if ($mode === 'journey') {
        $answers['skywave_choose'] = !empty($_POST['skywave_choose']);
        $sent = json_decode((string) ($_POST['items'] ?? '[]'), true);
        $items = sw_quote_items(is_array($sent) ? $sent : [], sw_quote_suggest($answers));
        if (!$answers['needs'] || (!$items && !$answers['skywave_choose'])) {
            $fail('invalid', 'journey without needs or items');
        }
    } else {
        $answers['urgency'] = sw_cut((string) ($_POST['urgency'] ?? ''), 40);
    }
    $message = sw_cut((string) ($_POST[$mode === 'special' ? 'description' : 'message'] ?? ''), 4000);
    if ($mode === 'special' && preg_match_all('/./us', $message) < 10) {
        $fail('invalid', 'special request too short');
    }
    $source = '';
    if ($pp = sw_product(strtolower((string) ($_POST['from_product'] ?? '')))) {
        $source = 'Product page: ' . $pp['brand_name'] . ' ' . $pp['name'];
    } elseif ($bp = sw_blog_post(strtolower((string) ($_POST['from_post'] ?? '')))) {
        $source = 'Blog post: ' . $bp['title'];
    }

    $db = sw_db();
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
    if (sw_quote_too_many($db, $ip)) {
        $fail('limit', "rate limit $ip");
    }
    $q = [
        'reference' => sw_quote_reference(), 'mode' => $mode, 'name' => $name,
        'company' => sw_cut((string) ($_POST['company'] ?? ''), 150), 'email' => $email, 'phone' => $phone,
        'town' => sw_cut((string) ($_POST['town'] ?? ''), 80), 'answers' => $answers, 'items' => $items,
        'message' => $message, 'source' => $source, 'ip' => $ip,
    ];
    $saved = sw_quote_save($db, $q);

    $to = sw_setting('quote_email', 'QUOTE_EMAIL', 'sales@skywavetech.co.zm');
    $cc = sw_setting('quote_cc', 'QUOTE_CC', '');
    $subject = "Quote request {$q['reference']}: " . ($q['company'] ?: $name);
    $emailed = sw_mail($to, $subject, sw_quote_sales_text($q), $email);
    if ($cc !== '') {
        sw_mail($cc, $subject, sw_quote_sales_text($q), $email);
    }
    if ($emailed) {
        sw_quote_mark_emailed($db, $q['reference']);
        sw_mail($email, "Your quote request {$q['reference']} - Skywave Technologies", sw_quote_customer_text($q));
    }
    if (!$saved && !$emailed) {
        $fail('send', "not saved and not emailed: {$q['reference']}");
    }
    $_SESSION['quote_sent'][] = time();
    $_SESSION['quote_result'] = ['ok' => true, 'reference' => $q['reference'], 'name' => $name, 'emailed' => $emailed];
    header('Location: /quote/sent', true, 303);
    exit;
}

// ---- The journey page --------------------------------------------------------------------------------
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$fromProduct = sw_product(strtolower((string) ($_GET['product'] ?? '')));
$fromPost = sw_blog_post(strtolower((string) ($_GET['post'] ?? '')));
$cardToNeed = ['pbx' => 'system', 'ip-phones' => 'phones', 'call-center' => 'callcentre', 'gateways' => 'lines', 'conferencing' => 'meeting'];
$preNeed = $fromProduct ? ($cardToNeed[$fromProduct['cards'][0]] ?? '') : '';

$title = 'Request a quote | Skywave Technologies Zambia';
$description = 'Tell us what your business needs in a few quick steps and get a quote for a phone system, phones, call centre, gateways or meeting rooms.';
$canonical = '/quote';
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js', '/public/js/quote.js'];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <section class="sw-band sw-band--light sw-product sw-quote">
        <div class="sw-wrap">
          <div class="sw-head">
            <h1 class="sw-page-title">Request a quote</h1>
            <p>A few quick questions so we can suggest the right setup for your business.</p>
          </div>

          <div class="sw-progress" aria-hidden="true"><span data-progress></span></div>
          <p class="sw-progress__label" data-progress-label></p>

          <form id="quoteForm" class="sw-qform" method="post" action="/quote" novalidate
                data-catalogue="<?= $e(json_encode(sw_quote_catalogue(), JSON_UNESCAPED_UNICODE)) ?>"
                data-product="<?= $e($fromProduct['slug'] ?? '') ?>">
            <input type="hidden" name="action" value="send">
            <input type="hidden" name="token" value="<?= $e($_SESSION['quote_token']) ?>">
            <input type="hidden" name="started" value="<?= time() ?>">
            <input type="hidden" name="mode" value="journey">
            <input type="hidden" name="items" value="[]">
            <input type="hidden" name="from_product" value="<?= $e($fromProduct['slug'] ?? '') ?>">
            <input type="hidden" name="from_post" value="<?= $e($fromPost['slug'] ?? '') ?>">
            <div class="sw-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

            <!-- Step 1 -->
            <fieldset class="sw-step" data-step="need" data-mode="journey">
              <legend>What do you need? <small>Pick all that apply.</small></legend>
              <div class="sw-choices">
<?php foreach (SW_QUOTE_NEEDS as $key => $label): ?>
                <label class="sw-choice"><input type="checkbox" name="needs[]" value="<?= $key ?>"<?= $key === $preNeed ? ' checked' : '' ?>><span><?= $e($label) ?></span></label>
<?php endforeach; ?>
              </div>
              <button type="button" class="sw-special-link" data-go-special>Something else? Describe what you need or the problem you have &rarr;</button>
<?php if ($fromProduct): ?>
              <p class="sw-from">You came from the <strong><?= $e($fromProduct['brand_name'] . ' ' . $fromProduct['name']) ?></strong>. It will be in your suggested setup.</p>
<?php endif; ?>
            </fieldset>

            <!-- Step 2 -->
            <fieldset class="sw-step" data-step="business" data-mode="journey" hidden>
              <legend>About your business</legend>
              <div class="sw-fields sw-fields--2">
                <label>How many staff need a phone? <input type="number" name="users" min="1" max="5000" inputmode="numeric" required></label>
                <label>How many offices or sites? <input type="number" name="sites" min="1" max="100" value="1" inputmode="numeric"></label>
                <label data-if="system phones callcentre">Of these, how many are managers? <small>(premium phone)</small><input type="number" name="managers" min="0" max="500" value="0" inputmode="numeric"></label>
                <label data-if="system phones callcentre">How many move around the building? <small>(cordless phone)</small><input type="number" name="mobile" min="0" max="500" value="0" inputmode="numeric"></label>
                <label data-if="callcentre">How many call centre agents? <input type="number" name="agents" min="1" max="2000" inputmode="numeric" required></label>
                <label data-if="phones">Which phone system do you have today? <small>(if you know)</small><input type="text" name="existing_system" maxlength="120" placeholder="e.g. Yeastar P550"></label>
                <label data-if="callcentre" class="sw-check sw-span2"><input type="checkbox" name="recording" value="1"> We need call recording and reports</label>
              </div>
              <div class="sw-fields" data-if="system callcentre">
                <div class="sw-radio-row"><span>Where should the phone system run?</span>
<?php foreach (SW_QUOTE_DEPLOY as $k => $v): ?>
                  <label><input type="radio" name="deploy" value="<?= $k ?>"<?= $k === 'unsure' ? ' checked' : '' ?>> <?= $e($v) ?></label>
<?php endforeach; ?>
                </div>
                <div class="sw-radio-row"><span>What do you have today?</span>
<?php foreach (SW_QUOTE_CURRENT as $k => $v): ?>
                  <label><input type="radio" name="current" value="<?= $k ?>"<?= $k === 'unsure' ? ' checked' : '' ?>> <?= $e($v) ?></label>
<?php endforeach; ?>
                </div>
              </div>
              <div class="sw-fields" data-if="system callcentre lines">
                <div class="sw-radio-row"><span>Which phone lines do you use or want?</span>
<?php foreach (SW_QUOTE_LINES as $k => $v): ?>
                  <label><input type="checkbox" name="lines[]" value="<?= $k ?>"> <?= $e($v) ?></label>
<?php endforeach; ?>
                </div>
                <div class="sw-fields--2 sw-fields">
                  <label data-if-line="sim">How many SIM lines? <input type="number" name="sim_count" min="1" max="64" value="2" inputmode="numeric"></label>
                  <label>Analog phones or fax machines to keep <small>(0 if none)</small><input type="number" name="analog_keep" min="0" max="500" value="0" inputmode="numeric"></label>
                </div>
              </div>
              <div class="sw-fields" data-if="meeting">
                <label>How many meeting rooms? <input type="number" name="rooms" min="1" max="50" value="1" inputmode="numeric"></label>
                <div class="sw-radio-row"><span>Room size</span>
                  <label><input type="radio" name="room_size" value="small" checked> Small or medium (up to about 10 people)</label>
                  <label><input type="radio" name="room_size" value="large"> Large room or boardroom</label>
                </div>
                <label class="sw-check"><input type="checkbox" name="video" value="1"> We want video meetings too</label>
              </div>
              <div class="sw-fields sw-fields--2">
                <div class="sw-radio-row"><span>Do you need installation?</span>
<?php foreach (SW_QUOTE_INSTALL as $k => $v): ?>
                  <label><input type="radio" name="install" value="<?= $k ?>"<?= $k === 'yes' ? ' checked' : '' ?>> <?= $e($v) ?></label>
<?php endforeach; ?>
                </div>
                <label>When do you need it?
                  <select name="timeline">
<?php foreach (SW_QUOTE_TIMELINE as $k => $v): ?>
                    <option value="<?= $k ?>"<?= $k === '1m' ? ' selected' : '' ?>><?= $e($v) ?></option>
<?php endforeach; ?>
                  </select>
                </label>
              </div>
            </fieldset>

            <!-- Step 3 -->
            <fieldset class="sw-step" data-step="products" data-mode="journey" hidden>
              <legend>Your suggested setup</legend>
              <p class="sw-step__intro">Based on your answers. Our first choice is selected; tap another option to switch, change a number, or remove a line.</p>
              <div class="sw-lines" data-lines></div>
              <div class="sw-addline">
                <label>Add something else
                  <select data-add-product><option value="">Choose a product&hellip;</option></select>
                </label>
              </div>
              <label class="sw-check"><input type="checkbox" name="skywave_choose" value="1"> I'm not sure: let Skywave choose the right products for me</label>
            </fieldset>

            <!-- Special request -->
            <fieldset class="sw-step" data-step="special" data-mode="special" hidden>
              <legend>Describe your request</legend>
              <div class="sw-fields sw-fields--2">
                <label class="sw-span2">What do you need, or what problem do you have?
                  <textarea name="description" rows="6" maxlength="4000" required minlength="10" placeholder="e.g. We have 3 branches and want them to call each other for free, and our calls keep dropping."></textarea></label>
                <label>How many staff? <small>(optional)</small><input type="number" name="users" min="0" max="5000" inputmode="numeric"></label>
                <label>How many sites? <small>(optional)</small><input type="number" name="sites" min="0" max="100" inputmode="numeric"></label>
                <label>How urgent is it?
                  <select name="urgency"><option>Not urgent</option><option>Within a month</option><option>As soon as possible</option><option>Our system is down now</option></select>
                </label>
              </div>
              <button type="button" class="sw-special-link" data-go-journey>&larr; Back to the guided questions</button>
            </fieldset>

            <!-- Step 4 -->
            <fieldset class="sw-step" data-step="contact" data-mode="both" hidden>
              <legend>Your details</legend>
              <div class="sw-fields sw-fields--2">
                <label>Your name <input type="text" name="name" maxlength="100" autocomplete="name" required></label>
                <label>Company <small>(optional)</small><input type="text" name="company" maxlength="150" autocomplete="organization"></label>
                <label>Phone or WhatsApp <input type="tel" name="phone" maxlength="30" autocomplete="tel" required placeholder="+260 ..." pattern="\+?[0-9 ()\-]{7,30}"></label>
                <label>Email <input type="email" name="email" maxlength="190" autocomplete="email" required></label>
                <label>Town <small>(optional)</small><input type="text" name="town" maxlength="80" placeholder="e.g. Lusaka"></label>
                <label class="sw-span2" data-only-mode="journey">Anything else we should know? <small>(optional)</small><textarea name="message" rows="3" maxlength="4000"></textarea></label>
              </div>
              <p class="sw-small">We use these details only to prepare and discuss your quote. See our <a href="/privacy-policy">privacy policy</a>.</p>
            </fieldset>

            <!-- Step 5 -->
            <fieldset class="sw-step" data-step="review" data-mode="both" hidden>
              <legend>Check and send</legend>
              <div class="sw-review" data-review></div>
            </fieldset>

            <p class="sw-error" data-error role="alert" hidden></p>
            <div class="sw-qnav">
              <button type="button" class="sw-btn sw-btn--alt" data-back hidden>&larr; Back</button>
              <button type="button" class="sw-btn" data-next>Next &rarr;</button>
              <button type="submit" class="sw-btn" data-submit hidden>Send my request</button>
            </div>
            <p class="sw-qcancel"><button type="button" data-cancel>Cancel request</button></p>
          </form>
          <noscript><p class="sw-error">This form needs JavaScript. Please call +260 971 260 061 or WhatsApp +260 765 651 728.</p></noscript>

          <p class="sw-quote__alt">Prefer to talk? Call <a href="tel:+260971260061">+260 971 260 061</a> or <a href="https://wa.me/260765651728" target="_blank" rel="noopener">WhatsApp us</a>.</p>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
