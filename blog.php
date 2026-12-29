<?php
/** Blog list: /blog. Posts come from app/data/blog/*.md (app/lib/blog.php). */
require_once __DIR__ . '/app/lib/blog.php';
$posts = sw_blog_posts();
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

$title = 'Blog | Skywave Technologies Zambia';
$description = 'News, guides and ideas on business phone systems, SIP trunking, call centres and telecoms in Zambia from Skywave Technologies.';
$canonical = '/blog';
$css = ['/public/css/fishafrica.css', '/public/css/offerings.css'];
$bodyClass = 'sw-page';
$js = ['/public/js/fishafrica.js'];
$schema = [[
    '@context' => 'https://schema.org',
    '@type' => 'Blog',
    'name' => 'Skywave Technologies Blog',
    'url' => 'https://skywavetech.co.zm/blog',
    'publisher' => ['@type' => 'Organization', 'name' => SW_BLOG_AUTHOR],
]];
require __DIR__ . '/app/partials/head.php';
require __DIR__ . '/app/partials/header.php';
?>
    <main>
      <section class="sw-band sw-band--light sw-product">
        <div class="sw-wrap">
          <div class="sw-crumbs" role="navigation" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Blog</span>
          </div>
          <div class="sw-head">
            <h1 class="sw-page-title">Blog</h1>
            <p>Guides and news on business phone systems, call centres and telecoms in Zambia.</p>
          </div>
<?php if (!$posts): ?>
          <p class="sw-empty">No posts yet. Please check back soon.</p>
<?php else: ?>
          <div class="sw-grid sw-grid--posts">
<?php foreach ($posts as $p): ?>
            <a class="sw-card sw-postcard" href="/blog/<?= $e($p['slug']) ?>">
              <div class="sw-postcard__img"><img src="<?= $e($p['cover'] ?? '') ?>" alt="" loading="lazy"></div>
              <div class="sw-card__body">
                <span class="sw-card__brand"><time datetime="<?= $e($p['date']) ?>"><?= $e(sw_blog_date($p['date'])) ?></time></span>
                <h2 class="sw-card__title"><?= $e($p['title']) ?></h2>
                <p class="sw-card__text"><?= $e($p['summary']) ?></p>
                <span class="sw-card__more">Read more &rarr;</span>
              </div>
            </a>
<?php endforeach; ?>
          </div>
<?php endif; ?>
        </div>
      </section>
    </main>

<?php require __DIR__ . '/app/partials/footer.php'; ?>
