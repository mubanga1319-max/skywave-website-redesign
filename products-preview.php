<?php
// TEMPORARY preview of the processed product photos in the site's style (task 1.4 check).
// Not linked from the menu, kept out of search engines. Remove when the real catalogue (task 1.7) exists.
$photos = json_decode((string) @file_get_contents(__DIR__ . '/public/images/products/photos.json'), true) ?: [];
$brands = ['yealink' => 'Yealink', 'yeastar' => 'Yeastar', 'fanvil' => 'Fanvil', 'grandstream' => 'Grandstream', 'sangoma' => 'Sangoma']; // order: decisions.md

// Names and categories from the download lists (docs/plan/raw/<brand>/MODELS.md)
$models = [];
foreach (array_keys($brands) as $b) {
    $file = __DIR__ . "/docs/plan/raw/$b/MODELS.md";
    if (!is_file($file)) continue;
    foreach (file($file) as $line) {
        $c = array_map('trim', explode('|', $line));
        if (count($c) < 6 || $c[1] === 'Category' || str_starts_with($c[1], '-')) continue;
        $slug = str_starts_with($c[3], $b) ? $c[3] : "$b-{$c[3]}";
        $name = preg_match('/^yealink-/', $c[2]) ? strtoupper(substr($c[2], 8)) : $c[2];
        $models[$slug] = ['name' => str_replace('MEETINGBAR-', 'MeetingBar ', $name), 'category' => $c[1]];
    }
}
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$title = 'Product photos preview | Skywave';
$description = 'Preview of product photos.';
$noindex = true;
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js'];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <section class="sw-band sw-band--light" style="padding-top:110px">
        <div class="sw-wrap">
          <nav class="sw-crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><a href="/products">Products</a><span aria-hidden="true">/</span>Photo preview</nav>
          <div class="sw-head">
            <span class="sw-label">Preview, not public</span>
            <h1>Product photos</h1>
            <p><?= count($photos) ?> products with official manufacturer photos, shown as they will look in the catalogue.
              Hover a card to see it lift; the number shows how many photos the product page will have.</p>
          </div>
          <div class="sw-chips">
<?php foreach ($brands as $b => $label): $n = count(array_filter(array_keys($photos), fn($k) => str_starts_with($k, $b))); ?>
            <a class="sw-chip" href="#<?= $b ?>"><?= $label ?> (<?= $n ?>)</a>
<?php endforeach; ?>
          </div>
<?php foreach ($brands as $b => $label): $items = array_filter($photos, fn($k) => str_starts_with($k, $b), ARRAY_FILTER_USE_KEY); ?>
          <h2 id="<?= $b ?>" style="color:var(--dark-blue);margin:40px 0 16px"><?= $label ?></h2>
<?php if (!$items): ?>
          <p style="color:var(--muted)">No photos yet<?= $b === 'fanvil' ? ': fanvil.com is down for maintenance.' : '.' ?></p>
<?php else: ?>
          <div class="sw-grid">
<?php foreach ($items as $slug => $imgs): $m = $models[$slug] ?? ['name' => $slug, 'category' => '']; ?>
            <a class="sw-card" href="<?= $e($imgs[0]) ?>" target="_blank" rel="noopener">
              <div class="sw-card__img"><img src="<?= $e($imgs[0]) ?>" alt="<?= $e($label . ' ' . $m['name']) ?>" loading="lazy" width="1000" height="750"></div>
              <div class="sw-card__body">
                <span class="sw-card__brand"><?= $label ?></span>
                <h3 class="sw-card__title"><?= $e($m['name']) ?></h3>
                <p class="sw-card__text"><?= $e($m['category']) ?></p>
                <span class="sw-card__more"><?= count($imgs) ?> photo<?= count($imgs) > 1 ? 's' : '' ?> &rarr;</span>
              </div>
            </a>
<?php endforeach; ?>
          </div>
<?php endif; ?>
<?php endforeach; ?>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
