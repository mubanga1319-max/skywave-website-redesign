<?php
/**
 * Shared document start: <!doctype>, <head> and the opening <body> tag.
 *
 * Set these before including it (only $title is required):
 *   $title        page title
 *   $description  meta description
 *   $canonical    path of the page, e.g. '/about' ('/' for the homepage)
 *   $css          page stylesheets, e.g. ['/public/css/about.css']
 *   $schema       page JSON-LD blocks as PHP arrays (the Organization block is always added)
 *   $bodyClass    class for <body>, e.g. 'sw-page'
 *   $noindex      true to keep the page out of search engines (previews)
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { // opened directly: not a page
    http_response_code(404);
    exit;
}
$siteUrl = 'https://skywavetech.co.zm';
$css = $css ?? [];
$schema = $schema ?? [];
$organization = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'Skywave Technologies',
    'url' => $siteUrl,
    'logo' => $siteUrl . '/public/images/logo/skywave-tech-logo.webp',
];
$e = fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ld = fn(array $block) => json_encode($block, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $e($title) ?></title>
<?php if (!empty($description)): ?>
  <meta name="description" content="<?= $e($description) ?>">
<?php endif; ?>
<?php if (!empty($noindex)): ?>
  <meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?php if (isset($canonical)): ?>
  <link rel="canonical" href="<?= $e($siteUrl . $canonical) ?>">
<?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="/public/css/site.css">
<?php foreach ($css as $href): ?>
  <link rel="stylesheet" href="<?= $e($href) ?>">
<?php endforeach; ?>
  <link rel="icon" type="image/png" href="/public/images/logo/favicon.png">
  <link rel="apple-touch-icon" href="/apple-touch-icon.png">
  <script type="application/ld+json">
<?= $ld($organization) ?>

  </script>
<?php foreach ($schema as $block): ?>
  <script type="application/ld+json">
<?= $ld($block) ?>

  </script>
<?php endforeach; ?>
</head>

<body<?= !empty($bodyClass) ? ' class="' . $e($bodyClass) . '"' : '' ?>>
