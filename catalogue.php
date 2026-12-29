<?php
/**
 * Product list page: /products/<type> (all, pbx, call-center, gateways, conferencing, ip-phones).
 * Opened from the cards and the "Show all products" button on /products.
 * Brand tabs filter in the browser (public/js/catalogue.js); the address keeps the brand: /products/ip-phones#yealink.
 */
require_once __DIR__ . '/app/lib/products.php';

$cat = strtolower((string) ($_GET['cat'] ?? ''));
$types = ['all' => 'All products'] + SW_CARDS;
if (!isset($types[$cat])) {
    http_response_code(404);
    header('Location: /products');
    exit;
}

$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$list = array_filter(sw_products(), fn($p) => $cat === 'all' || in_array($cat, $p['cards'], true));
$counts = sw_card_counts();
$brandCounts = [];
foreach ($list as $p) {
    $brandCounts[$p['brand']] = ($brandCounts[$p['brand']] ?? 0) + 1;
}

$title = $types[$cat] . ' | Skywave Technologies Zambia';
$description = $types[$cat] . ' from Yealink, Yeastar, Fanvil, Grandstream and Sangoma, supplied, installed and supported by Skywave Technologies in Zambia.';
$canonical = '/products/' . $cat;
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js', '/public/js/catalogue.js'];
$schema = [[
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://skywavetech.co.zm/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => 'https://skywavetech.co.zm/products'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $types[$cat]],
    ],
]];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <section id="catalogue" class="sw-band sw-band--light sw-product" aria-labelledby="catalogue-title">
        <div class="sw-wrap">
          <div class="sw-crumbs" role="navigation" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span>
            <a href="/products">Products</a><span aria-hidden="true">/</span>
            <span aria-current="page"><?= $e($types[$cat]) ?></span>
          </div>
          <div class="sw-head">
            <h1 id="catalogue-title"><?= $e($types[$cat]) ?> <span class="sw-count" data-cat-count>(<?= count($list) ?>)</span></h1>
            <p>Official manufacturer photos. Every product is supplied, set up and supported by our team.</p>
          </div>
          <div class="sw-chips" role="navigation" aria-label="Product type">
<?php foreach ($types as $key => $label): ?>
            <a class="sw-chip" href="/products/<?= $key ?>"<?= $key === $cat ? ' aria-current="page"' : '' ?>><?= $e($label) ?></a>
<?php endforeach; ?>
          </div>
          <div class="sw-tabs" role="tablist" aria-label="Brand" data-brand-tabs>
            <button type="button" class="sw-tab" role="tab" data-brand="" aria-selected="true">All brands <span data-brand-count>(<?= count($list) ?>)</span></button>
<?php foreach (SW_BRANDS as $key => $label): if (empty($brandCounts[$key])) continue; ?>
            <button type="button" class="sw-tab" role="tab" data-brand="<?= $key ?>" aria-selected="false"><?= $label ?> <span data-brand-count>(<?= $brandCounts[$key] ?>)</span></button>
<?php endforeach; ?>
          </div>
          <div class="sw-grid" data-catalogue>
<?php foreach ($list as $p): ?>
            <a class="sw-card" href="/products/<?= $e($p['slug']) ?>" data-brand="<?= $e($p['brand']) ?>">
              <div class="sw-card__img"><img src="<?= $e($p['photos'][0]) ?>" alt="<?= $e($p['brand_name'] . ' ' . $p['name']) ?>" loading="lazy" width="1000" height="750"></div>
              <div class="sw-card__body">
                <span class="sw-card__brand"><?= $e($p['brand_name']) ?></span>
                <h2 class="sw-card__title"><?= $e($p['name']) ?></h2>
                <p class="sw-card__text"><?= $e($p['summary']) ?></p>
                <span class="sw-card__more">View details &rarr;</span>
              </div>
            </a>
<?php endforeach; ?>
          </div>
          <p class="sw-showall"><a class="sw-btn sw-btn--alt" href="/products">&larr; Back to Products</a></p>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
