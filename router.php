<?php
/**
 * Local development router for PHP's built-in server.
 *
 * Reproduces the extensionless URL rewriting defined in .htaccess so that
 * links such as /about and /fishafrica work locally:
 *
 *   /about      -> about.php
 *   /fishafrica -> fishafrica.php
 *   /           -> index.php
 *
 * Usage:
 *   php -S localhost:8000 router.php
 *
 * Not used in production: Apache applies .htaccess there.
 */

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
$file = __DIR__ . $path;

// Internal folders are never served (as .htaccess does on Apache).
if (preg_match('#^/(app/(database|partials|lib|data)|docs|deploy|tools)(/|$)#i', $path)) {
    http_response_code(404);
    echo '404 Not Found';
    return true;
}

// A generated sitemap (sitemap.php), once it exists, replaces the static sitemap.xml.
if (strcasecmp($path, '/sitemap.xml') === 0 && is_file(__DIR__ . '/sitemap.php')) {
    require __DIR__ . '/sitemap.php';
    return true;
}

// Let the built-in server handle real files (CSS, JS, images, .php, etc.).
if ($path !== '/' && is_file($file)) {
    return false;
}

// Redesign routes (keep in step with .htaccess). A missing page file falls through to 404.
$routes = [
    '#^/products/brand/([a-z0-9-]+)/?$#i' => ['brand.php', 'brand'],
    '#^/products/(all|pbx|call-center|gateways|conferencing|ip-phones)/?$#i' => ['catalogue.php', 'cat'],
    '#^/products/([a-z0-9-]+)/?$#i'       => ['product.php', 'slug'],
    '#^/blog/([a-z0-9-]+)/?$#i'           => ['post.php', 'slug'],
    '#^/quote/details/?$#i'               => ['quote-details.php', null],
    '#^/quote/sent/?$#i'                  => ['quote-sent.php', null],
];
foreach ($routes as $pattern => [$target, $param]) {
    if (preg_match($pattern, $path, $m)) {
        if (is_file(__DIR__ . '/' . $target)) {
            if ($param !== null) {
                $_GET[$param] = $m[1];
            }
            require __DIR__ . '/' . $target;
            return true;
        }
        http_response_code(404);
        echo '404 Not Found';
        return true;
    }
}

// Map extensionless URLs to their .php file.
if ($path !== '/' && is_file($file . '.php')) {
    require $file . '.php';
    return true;
}

// Site root and directory indexes.
if ($path === '/') {
    require __DIR__ . '/index.php';
    return true;
}

$index = rtrim($file, '/') . '/index.php';
if (is_dir($file) && is_file($index)) {
    require $index;
    return true;
}

http_response_code(404);
echo '404 Not Found';
