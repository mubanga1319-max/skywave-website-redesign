<?php
/** Blog post: /blog/<slug> (route in .htaccess and router.php gives $_GET['slug']). */
require_once __DIR__ . '/app/lib/blog.php';
require_once __DIR__ . '/app/lib/products.php';

$slug = strtolower((string) ($_GET['slug'] ?? ''));
$post = preg_match('/^[a-z0-9-]+$/', $slug) ? sw_blog_post($slug) : null;
if (!$post) {
    http_response_code(404);
    header('Location: /blog');
    exit;
}
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

// Related products: a card key (e.g. "pbx") or a comma list of product slugs
$related = [];
$relatedLink = null;
$rel = trim($post['related'] ?? '');
if (isset(SW_CARDS[$rel])) {
    $related = array_slice(array_filter(sw_products(), fn($p) => in_array($rel, $p['cards'], true)), 0, 4);
    $relatedLink = ['/products/' . $rel, 'See all ' . SW_CARDS[$rel]];
} elseif ($rel !== '') {
    $related = array_filter(array_map('sw_product', array_map('trim', explode(',', $rel))));
}
$others = array_slice(array_filter(sw_blog_posts(), fn($p) => $p['slug'] !== $post['slug']), 0, 3);

$title = $post['title'] . ' | Skywave Technologies';
$description = $post['summary'];
$canonical = '/blog/' . $post['slug'];
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js'];
$schema = [[
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $post['title'],
    'description' => $post['summary'],
    'datePublished' => $post['date'],
    'image' => !empty($post['cover']) ? 'https://skywavetech.co.zm' . $post['cover'] : null,
    'author' => ['@type' => 'Organization', 'name' => SW_BLOG_AUTHOR],
    'publisher' => ['@type' => 'Organization', 'name' => SW_BLOG_AUTHOR],
    'mainEntityOfPage' => 'https://skywavetech.co.zm/blog/' . $post['slug'],
]];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <article class="sw-band sw-band--white sw-product">
        <div class="sw-wrap sw-post">
          <div class="sw-crumbs" role="navigation" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span>
            <a href="/blog">Blog</a><span aria-hidden="true">/</span>
            <span aria-current="page">Post</span>
          </div>
          <h1><?= $e($post['title']) ?></h1>
          <p class="sw-post__meta"><?= SW_BLOG_AUTHOR ?> · <time datetime="<?= $e($post['date']) ?>"><?= $e(sw_blog_date($post['date'])) ?></time></p>
<?php if (!empty($post['cover'])): ?>
          <img class="sw-post__cover" src="<?= $e($post['cover']) ?>" alt="">
<?php endif; ?>
          <div class="sw-post__body">
<?= sw_markdown($post['body']) ?>
          </div>
          <aside class="sw-post__cta">
            <h2>Want to know what this means for your business?</h2>
            <p>Talk to our team. We'll explain your options in plain terms.</p>
            <div class="sw-product__ctas">
              <a class="sw-btn" href="/quote?post=<?= $e($post['slug']) ?>">Request a quote</a>
              <a class="sw-btn sw-btn--alt" href="/#contact">Contact us</a>
              <a class="sw-btn sw-btn--alt" href="https://www.skywavetech.cloud/appointment" target="_blank" rel="noopener">Book a call</a>
            </div>
          </aside>
        </div>
      </article>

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
                <p class="sw-card__text"><?= $e($r['summary']) ?></p>
              </div>
            </a>
<?php endforeach; ?>
          </div>
<?php if ($relatedLink): ?>
          <p class="sw-showall"><a class="sw-btn sw-btn--alt" href="<?= $e($relatedLink[0]) ?>"><?= $e($relatedLink[1]) ?> &rarr;</a></p>
<?php endif; ?>
        </div>
      </section>
<?php endif; ?>

<?php if ($others): ?>
      <section class="sw-band <?= $related ? 'sw-band--white' : 'sw-band--light' ?>">
        <div class="sw-wrap">
          <div class="sw-head"><h2>More from the blog</h2></div>
          <div class="sw-grid sw-grid--posts">
<?php foreach ($others as $p): ?>
            <a class="sw-card sw-postcard" href="/blog/<?= $e($p['slug']) ?>">
              <div class="sw-postcard__img"><img src="<?= $e($p['cover'] ?? '') ?>" alt="" loading="lazy"></div>
              <div class="sw-card__body">
                <span class="sw-card__brand"><?= $e(sw_blog_date($p['date'])) ?></span>
                <h3 class="sw-card__title"><?= $e($p['title']) ?></h3>
                <span class="sw-card__more">Read more &rarr;</span>
              </div>
            </a>
<?php endforeach; ?>
          </div>
        </div>
      </section>
<?php endif; ?>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
