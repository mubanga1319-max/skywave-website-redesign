<?php
/**
 * Product page: /products/<slug> (route in .htaccess and router.php gives $_GET['slug']).
 * First version (task 1.10): gallery, summary, quote and WhatsApp buttons, official datasheet, related models.
 * Summary, benefits and "Good for" come from app/data/products/content.json (merged in app/lib/products.php).
 */
require_once __DIR__ . '/app/lib/products.php';

$slug = strtolower((string) ($_GET['slug'] ?? ''));
$p = preg_match('/^[a-z0-9-]+$/', $slug) ? sw_product($slug) : null;
if (!$p) {
    http_response_code(404);
    $title = 'Product not found | Skywave';
    $description = 'This product could not be found.';
    $noindex = true;
    $css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
    $bodyClass = 'sw-page';
    $js = ['/public/js/fishafrica.js'];
    require __DIR__ . '/app/partials/head.php';
    require __DIR__ . '/app/partials/header.php';
    echo '<main><section class="sw-band sw-band--light" style="padding-top:120px"><div class="sw-wrap sw-head">'
       . '<h1>Product not found</h1><p>It may have moved. <a href="/products/all">See all products</a>.</p></div></section></main>';
    require __DIR__ . '/app/partials/footer.php';
    exit;
}

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$full = $p['brand_name'] . ' ' . $p['name'];
$typeNames = ['pbx' => 'Phone system (IP PBX)', 'gateway' => 'VoIP gateway', 'conference' => 'Conferencing',
              'headset' => 'Headset', 'cordless' => 'Cordless phone', 'desk-phone' => 'IP desk phone'];
$mainCard = $p['cards'][0];

// Related: same card, same brand first, then other brands; at most 4
$related = array_filter(sw_products(), fn($o) => $o['slug'] !== $p['slug'] && in_array($mainCard, $o['cards'], true));
usort($related, fn($a, $b) => ($b['brand'] === $p['brand']) <=> ($a['brand'] === $p['brand']));
$related = array_slice($related, 0, 4);


$title = "$full | Skywave Technologies Zambia";
$description = "$full: " . $p['summary'] . ' Supplied, installed and supported by Skywave Technologies in Zambia.';
$canonical = '/products/' . $p['slug'];
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js', '/public/js/product.js'];
$schema = [
    [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $full,
        'brand' => ['@type' => 'Brand', 'name' => $p['brand_name']],
        'description' => $p['summary'],
        'image' => array_map(fn($u) => 'https://skywavetech.co.zm' . $u, $p['photos']),
        'url' => 'https://skywavetech.co.zm/products/' . $p['slug'],
    ],
    [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://skywavetech.co.zm/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => 'https://skywavetech.co.zm/products'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $p['brand_name'], 'item' => 'https://skywavetech.co.zm/products/all#' . $p['brand']],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $p['name']],
        ],
    ],
];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <section class="sw-band sw-band--light sw-product">
        <div class="sw-wrap">
          <div class="sw-crumbs" role="navigation" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span>
            <a href="/products">Products</a><span aria-hidden="true">/</span>
            <a href="/products/<?= $e($mainCard) ?>#<?= $e($p['brand']) ?>"><?= $e($p['brand_name']) ?></a><span aria-hidden="true">/</span>
            <span aria-current="page"><?= $e($p['name']) ?></span>
          </div>

          <div class="sw-product__top">
            <div class="sw-gallery" data-gallery>
              <div class="sw-gallery__main">
                <img src="<?= $e($p['photos'][0]) ?>" alt="<?= $e($full) ?>" width="1000" height="750" data-gallery-main>
              </div>
<?php if (count($p['photos']) > 1): ?>
              <div class="sw-gallery__thumbs">
<?php foreach ($p['photos'] as $i => $src): ?>
                <button type="button" class="sw-gallery__thumb" data-src="<?= $e($src) ?>" aria-label="Photo <?= $i + 1 ?> of <?= count($p['photos']) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>>
                  <img src="<?= $e($src) ?>" alt="" width="1000" height="750" loading="lazy">
                </button>
<?php endforeach; ?>
              </div>
<?php endif; ?>
            </div>

            <div class="sw-product__info">
              <span class="sw-card__brand"><?= $e($p['brand_name']) ?> · <?= $e($typeNames[$p['type']] ?? '') ?></span>
              <h1><?= $e($full) ?></h1>
              <p class="sw-product__summary"><?= $e($p['summary']) ?></p>
<?php if (!empty($p['benefits'])): ?>
              <ul class="sw-product__benefits">
<?php foreach ($p['benefits'] as $b): ?>
                <li><?= $e($b) ?></li>
<?php endforeach; ?>
              </ul>
<?php endif; ?>
<?php if (!empty($p['for'])): ?>
              <p class="sw-product__for"><strong>Good for:</strong> <?= $e(ucfirst($p['for'])) ?>.</p>
<?php endif; ?>
              <div class="sw-product__ctas">
                <a class="sw-btn" href="/quote?product=<?= $e($p['slug']) ?>">Request a quote</a>
                <a class="sw-btn sw-btn--alt" href="https://www.skywavetech.cloud/appointment" target="_blank" rel="noopener">Talk to Sales</a>
              </div>
              <ul class="sw-product__links">
<?php if ($p['datasheet']): ?>
                <li><a href="<?= $e($p['datasheet']) ?>" target="_blank" rel="noopener">Datasheet (PDF, <?= $e($p['brand_name']) ?>)</a></li>
<?php endif; ?>
                <li><a href="<?= $e($p['page']) ?>" target="_blank" rel="noopener">Full specifications on <?= $e($p['brand_name']) ?>'s website</a></li>
              </ul>
            </div>
          </div>
        </div>
      </section>


<?php if ($related): ?>
      <section class="sw-band sw-band--light">
        <div class="sw-wrap">
          <div class="sw-head"><h2>Related products</h2></div>
          <div class="sw-grid">
<?php foreach ($related as $r): ?>
            <a class="sw-card" href="/products/<?= $e($r['slug']) ?>">
              <div class="sw-card__img"><img src="<?= $e($r['photos'][0]) ?>" alt="<?= $e($r['brand_name'] . ' ' . $r['name']) ?>" loading="lazy" width="1000" height="750"></div>
              <div class="sw-card__body">
                <span class="sw-card__brand"><?= $e($r['brand_name']) ?></span>
                <h3 class="sw-card__title"><?= $e($r['name']) ?></h3>
                <span class="sw-card__more">View details &rarr;</span>
              </div>
            </a>
<?php endforeach; ?>
          </div>
          <p style="text-align:center;margin-top:28px"><a class="sw-btn sw-btn--alt" href="/products/<?= $e($mainCard) ?>">See all <?= $e(SW_CARDS[$mainCard]) ?></a></p>
        </div>
      </section>
<?php endif; ?>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
