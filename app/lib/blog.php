<?php
/**
 * Blog posts: one Markdown file per post in app/data/blog/<slug>.md with a short header:
 *   title, date (YYYY-MM-DD), summary, cover, status (draft|published), related (card key or product slugs).
 * Only "published" posts whose date has arrived are shown, so a post can be scheduled by giving it a future date.
 * The author is always Skywave Technologies. How to write a post: docs/blog/WRITING.md.
 */
if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    http_response_code(404);
    exit;
}

const SW_BLOG_AUTHOR = 'Skywave Technologies';

function sw_blog_parse(string $file): ?array
{
    $text = (string) file_get_contents($file);
    if (!preg_match('/^---\R(.*?)\R---\R(.*)$/s', $text, $m)) {
        return null;
    }
    $post = ['slug' => basename($file, '.md'), 'body' => trim($m[2])];
    foreach (preg_split('/\R/', $m[1]) as $line) {
        if (preg_match('/^([a-z_]+):\s*(.*)$/', $line, $kv)) {
            $post[$kv[1]] = trim($kv[2], " \"'");
        }
    }
    foreach (['title', 'date', 'summary', 'status'] as $need) {
        if (empty($post[$need])) {
            return null;
        }
    }
    return $post;
}

/** Published posts, newest first. */
function sw_blog_posts(): array
{
    static $posts = null;
    if ($posts !== null) {
        return $posts;
    }
    $posts = [];
    $today = date('Y-m-d');
    foreach (glob(__DIR__ . '/../data/blog/*.md') ?: [] as $file) {
        $p = sw_blog_parse($file);
        if ($p && $p['status'] === 'published' && $p['date'] <= $today) {
            $posts[$p['slug']] = $p;
        }
    }
    uasort($posts, fn($a, $b) => strcmp($b['date'], $a['date']));
    return $posts;
}

function sw_blog_post(string $slug): ?array
{
    return sw_blog_posts()[$slug] ?? null;
}

function sw_blog_date(string $date): string
{
    return date('j F Y', strtotime($date));
}

/** Small, safe Markdown: headings, paragraphs, lists, bold, italic, links, images. All text is escaped first. */
function sw_markdown(string $md): string
{
    $inline = function (string $t): string {
        $t = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
        $t = preg_replace_callback('/!\[([^\]]*)\]\(([^)\s]+)\)/', function ($m) {
            return preg_match('#^(/|https://)#', html_entity_decode($m[2])) ? '<img src="' . $m[2] . '" alt="' . $m[1] . '" loading="lazy">' : '';
        }, $t);
        $t = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function ($m) {
            $url = html_entity_decode($m[2]);
            if (!preg_match('#^(/|https?://|mailto:|tel:|\#)#', $url)) {
                return $m[1];
            }
            $ext = preg_match('#^https?://#', $url) ? ' target="_blank" rel="noopener"' : '';
            return '<a href="' . $m[2] . '"' . $ext . '>' . $m[1] . '</a>';
        }, $t);
        $t = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $t);
        $t = preg_replace('/(?<![*\w])\*(?!\s)(.+?)(?<!\s)\*(?![*\w])/', '<em>$1</em>', $t);
        return $t;
    };

    $html = '';
    $list = null;
    $para = [];
    $flush = function () use (&$html, &$para, &$list, $inline) {
        if ($para) {
            $text = implode(' ', $para);
            $html .= preg_match('/^!\[[^\]]*\]\([^)]+\)$/', $text)
                ? '<figure>' . $inline($text) . "</figure>\n"
                : '<p>' . $inline($text) . "</p>\n";
            $para = [];
        }
        if ($list) {
            $html .= "</$list>\n";
            $list = null;
        }
    };
    foreach (preg_split('/\R/', $md) as $line) {
        $line = rtrim($line);
        if ($line === '') {
            $flush();
        } elseif (preg_match('/^(#{1,4})\s+(.+)$/', $line, $m)) {
            $flush();
            $level = max(2, min(3, strlen($m[1])));
            $html .= "<h$level>" . $inline($m[2]) . "</h$level>\n";
        } elseif (preg_match('/^\s*(?:[-*]|(\d+)\.)\s+(.+)$/', $line, $m)) {
            $type = $m[1] !== '' ? 'ol' : 'ul';
            if ($para || ($list && $list !== $type)) {
                $flush();
            }
            if (!$list) {
                $html .= "<$type>\n";
                $list = $type;
            }
            $html .= '<li>' . $inline($m[2]) . "</li>\n";
        } else {
            if ($list) {
                $flush();
            }
            $para[] = $line;
        }
    }
    $flush();
    return $html;
}
