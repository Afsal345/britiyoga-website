<?php
/**
 * Regenerate sitemap.xml after adding a blog post or page:
 *     php includes/generate-sitemap.php > sitemap.xml
 * (run from the site folder; this folder is blocked from the web by .htaccess)
 */
require_once __DIR__ . '/blog.php';
$root = dirname(__DIR__);
$pages = [
    ''                   => ['index.php', '1.0', 'weekly'],
    'aboutus.php'        => ['aboutus.php', '0.8', 'monthly'],
    'classes.php'        => ['classes.php', '0.9', 'monthly'],
    'yoga.php'           => ['yoga.php', '0.9', 'monthly'],
    'therapy.php'        => ['therapy.php', '0.9', 'monthly'],
    'ayurvedic.php'      => ['ayurvedic.php', '0.9', 'monthly'],
    'meditation.php'     => ['meditation.php', '0.9', 'monthly'],
    'customized.php'     => ['customized.php', '0.8', 'monthly'],
    'faq.php'            => ['faq.php', '0.7', 'monthly'],
    'gallery.php'        => ['gallery.php', '0.6', 'monthly'],
    'yoga-terms.php'     => ['yoga-terms.php', '0.6', 'yearly'],
    'contact.php'        => ['contact.php', '0.8', 'yearly'],
    'blog.php'           => ['blog.php', '0.8', 'weekly'],
    'privacy-policy.php' => ['privacy-policy.php', '0.2', 'yearly'],
    'terms.php'          => ['terms.php', '0.2', 'yearly'],
    'disclaimer.php'     => ['disclaimer.php', '0.2', 'yearly'],
];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
foreach ($pages as $path => [$file, $prio, $freq]) {
    $mod = date('Y-m-d', filemtime($root . '/' . $file));
    echo "  <url>\n    <loc>" . e(url($path)) . "</loc>\n    <lastmod>$mod</lastmod>\n    <changefreq>$freq</changefreq>\n    <priority>$prio</priority>\n  </url>\n";
}
foreach (blog_posts() as $p) {
    echo "  <url>\n    <loc>" . e(blog_abs_url($p['slug'])) . "</loc>\n    <lastmod>" . e($p['updated'] ?? $p['date']) . "</lastmod>\n    <changefreq>yearly</changefreq>\n    <priority>0.7</priority>\n"
       . "    <image:image><image:loc>" . e(url($p['image'])) . "</image:loc></image:image>\n  </url>\n";
}
echo "</urlset>\n";
