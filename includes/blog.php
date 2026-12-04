<?php
/** Blog helpers – reads posts from includes/blog-data.php */
require_once __DIR__ . '/functions.php';

function blog_tokens($s) {
    $areas = SERVICE_AREAS;
    return strtr((string)$s, [
        '{CITY}'  => CITY,
        '{AREAS}' => areas_text(),
        '{AREA2}' => $areas[1] ?? CITY,
        '{PHONE}' => PHONE,
        '{R}'     => R,
    ]);
}

function slugify($t) {
    $t = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', html_entity_decode(strip_tags($t), ENT_QUOTES, 'UTF-8')), '-'));
    return $t !== '' ? $t : 'section';
}

/** Public URL of a post (relative to site root when $absolute = false) */
function blog_path($slug) {
    return CLEAN_URLS ? 'blog/' . rawurlencode($slug) : 'blog-post.php?slug=' . rawurlencode($slug);
}
function blog_link($slug)    { return R . blog_path($slug); }
function blog_abs_url($slug) { return url(blog_path($slug)); }

/** All posts, newest first, with tokens replaced and derived fields added */
function blog_posts() {
    static $posts = null;
    if ($posts !== null) return $posts;
    $BLOG_POSTS = [];
    include __DIR__ . '/blog-data.php';
    $posts = [];
    foreach ($BLOG_POSTS as $p) {
        foreach (['title', 'meta_title', 'meta_desc', 'excerpt', 'body', 'image_alt'] as $k) {
            $p[$k] = blog_tokens($p[$k] ?? '');
        }
        $p['meta_title'] = $p['meta_title'] !== '' ? $p['meta_title'] : $p['title'];
        // add id="" to every <h2> and collect a table of contents
        $toc = [];
        $used = [];
        $p['body'] = preg_replace_callback('#<h2>(.*?)</h2>#s', function ($m) use (&$toc, &$used) {
            $id = slugify($m[1]);
            $base = $id; $n = 2;
            while (isset($used[$id])) { $id = $base . '-' . $n++; }
            $used[$id] = true;
            $toc[] = ['id' => $id, 'text' => strip_tags($m[1])];
            return '<h2 id="' . $id . '">' . $m[1] . '</h2>';
        }, $p['body']);
        $p['toc'] = $toc;
        $p['words'] = str_word_count(strip_tags($p['body']));
        $p['reading_time'] = max(1, (int)ceil($p['words'] / 200));
        $p['category_slug'] = slugify($p['category']);
        $posts[$p['slug']] = $p;
    }
    uasort($posts, function ($a, $b) { return strcmp($b['date'], $a['date']); });
    return $posts;
}

function blog_post($slug) {
    $all = blog_posts();
    return $all[$slug] ?? null;
}

function blog_categories() {
    $cats = [];
    foreach (blog_posts() as $p) $cats[$p['category_slug']] = $p['category'];
    return $cats;
}

function blog_date($d) { return date('j F Y', strtotime($d)); }

/** Card markup used on blog.php, the home slider and related posts */
function blog_card($p, $headingTag = 'h3', $lazy = true) {
    $link = e(blog_link($p['slug']));
    $img  = e(R . $p['image']);
    $dims = img_dims($p['image']);
    ob_start(); ?>
<article class="blog-card">
    <a class="blog-card-img" href="<?= $link ?>" tabindex="-1" aria-hidden="true"><img sizes="(min-width: 768px) 430px, 100vw" src="<?= $img ?>" alt="<?= e($p['image_alt']) ?>" <?= $dims ?><?= $lazy ? ' loading="lazy"' : '' ?> decoding="async"></a>
    <div class="blog-card-body">
        <span class="blog-meta"><span class="blog-cat"><?= e($p['category']) ?></span> &middot; <time datetime="<?= e($p['date']) ?>"><?= e(blog_date($p['date'])) ?></time> &middot; <?= (int)$p['reading_time'] ?> min read</span>
        <<?= $headingTag ?>><a href="<?= $link ?>"><?= e($p['title']) ?></a></<?= $headingTag ?>>
        <p><?= e($p['excerpt']) ?></p>
        <a class="read-more" href="<?= $link ?>">Read more<span class="sr-only"> about <?= e($p['title']) ?></span> <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a>
    </div>
</article>
<?php
    return ob_get_clean();
}
