<?php
/**
 * Product catalogue data (app/data/products/<brand>.json, built by tools/downloads/build_products.py).
 * Brand order and the Products-page cards are fixed here so every page shows them the same way.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) { // opened directly: not a page
    http_response_code(404);
    exit;
}

// Order decided 18 Dec 2026: Yealink and Yeastar first, Fanvil third.
const SW_BRANDS = [
    'yealink' => 'Yealink',
    'yeastar' => 'Yeastar',
    'fanvil' => 'Fanvil',
    'grandstream' => 'Grandstream',
    'sangoma' => 'Sangoma',
];

// The cards on the Products page, in page order.
const SW_CARDS = [
    'pbx' => 'VoIP PBX',
    'call-center' => 'Call Center Systems',
    'gateways' => 'Gateways',
    'conferencing' => 'Video & Audio Conferencing',
    'ip-phones' => 'IP Phones',
];

/** All products, brands in SW_BRANDS order, each brand in its file's order. */
function sw_products(): array
{
    static $all = null;
    if ($all !== null) {
        return $all;
    }
    $all = [];
    foreach (array_keys(SW_BRANDS) as $brand) {
        $file = __DIR__ . "/../data/products/$brand.json";
        if (!is_file($file)) {
            continue;
        }
        foreach (json_decode((string) file_get_contents($file), true) ?: [] as $p) {
            $all[$p['slug']] = $p;
        }
    }
    // Skywave's own short texts (summary, benefits, who it is for): tools/content/product_texts.py
    $textFile = __DIR__ . '/../data/products/content.json';
    $texts = is_file($textFile) ? (json_decode((string) file_get_contents($textFile), true) ?: []) : [];
    foreach ($texts as $slug => $t) {
        if (isset($all[$slug])) {
            $all[$slug] = array_merge($all[$slug], $t);
        }
    }
    return $all;
}

function sw_product(string $slug): ?array
{
    return sw_products()[$slug] ?? null;
}

/** Number of products per card, e.g. ['ip-phones' => 29, ...]. */
function sw_card_counts(): array
{
    $counts = array_fill_keys(array_keys(SW_CARDS), 0);
    foreach (sw_products() as $p) {
        foreach ($p['cards'] as $c) {
            $counts[$c] = ($counts[$c] ?? 0) + 1;
        }
    }
    return $counts;
}
