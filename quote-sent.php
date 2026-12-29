<?php
/** /quote/sent: result of a quote request (set by quote.php in the session, shown once). */
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();
$r = $_SESSION['quote_result'] ?? null;
unset($_SESSION['quote_result']);
if (!$r) {
    header('Location: /quote', true, 302);
    exit;
}
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$messages = [
    'invalid' => 'Some details were missing or not valid. Please go back and check your name, phone and email.',
    'expired' => 'The page was open for too long. Please start again; it only takes a minute.',
    'limit' => 'We have received several requests from you in the last hour. Please call or WhatsApp us instead.',
    'send' => 'Sorry, something went wrong on our side and your request was not sent.',
];

$title = ($r['ok'] ? 'Thank you' : 'Request not sent') . ' | Skywave Technologies';
$description = 'Quote request.';
$noindex = true;
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js'];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <section class="sw-band sw-band--light sw-product">
        <div class="sw-wrap sw-sent">
<?php if ($r['ok']): ?>
          <div class="sw-sent__icon" aria-hidden="true">&#10003;</div>
          <h1>Thank you<?= $r['name'] !== '' ? ', ' . $e($r['name']) : '' ?>. We have your request.</h1>
          <p class="sw-sent__ref">Your reference: <strong><?= $e($r['reference']) ?></strong></p>
          <p>Our sales team will look at what you need and get back to you with a quote.<?= !empty($r['emailed']) ? ' We have also sent a copy to your email.' : '' ?></p>
          <p>Anything urgent? Call <a href="tel:+260971260061">+260 971 260 061</a> or <a href="https://wa.me/260765651728?text=<?= rawurlencode('Hello Skywave, about my quote request ' . $r['reference']) ?>" target="_blank" rel="noopener">WhatsApp us</a> and quote your reference.</p>
          <p class="sw-sent__links"><a class="sw-btn sw-btn--alt" href="/products">Back to products</a> <a class="sw-btn sw-btn--alt" href="/blog">Read our blog</a></p>
<?php else: ?>
          <div class="sw-sent__icon sw-sent__icon--bad" aria-hidden="true">!</div>
          <h1>Your request was not sent</h1>
          <p><?= $e($messages[$r['why']] ?? $messages['send']) ?></p>
          <p>You can reach us straight away: call <a href="tel:+260971260061">+260 971 260 061</a> or WhatsApp <a href="https://wa.me/260765651728?text=<?= rawurlencode('Hello Skywave, I would like a quote.') ?>" target="_blank" rel="noopener">+260 765 651 728</a>.</p>
          <p class="sw-sent__links"><a class="sw-btn" href="/quote">Try again</a></p>
<?php endif; ?>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
