<?php
require_once __DIR__ . '/includes/blog.php';
http_response_code(404);
$pageTitle = 'Page Not Found | ' . SITE_NAME;
$pageDesc  = 'Sorry, this page could not be found. Explore yoga classes, therapy, meditation and the Briti Yoga blog.';
$canonical = '404.php';
$noindex   = true;
include __DIR__ . '/header.php';
?>
    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light" style="margin-top:110px;">
        <div class="container">
            <span class="page-eyebrow">Error 404</span>
            <h1>Sorry, we couldn’t find that page</h1>
        </div>
    </section>
    <section class="welcome-area">
        <div class="container legal-content">
            <p>The page may have moved or the link may be mistyped. These pages may help:</p>
            <ul>
                <li><a href="<?= R ?>">Home</a></li>
                <li><a href="<?= R ?>classes.php">Yoga classes in <?= e(areas_text()) ?></a></li>
                <li><a href="<?= R ?>therapy.php">Yoga therapy &amp; healing</a></li>
                <li><a href="<?= R ?>blog.php">Blog</a></li>
                <li><a href="<?= R ?>contact.php">Contact</a></li>
            </ul>
            <h2>Latest from the blog</h2>
            <ul>
<?php foreach (array_slice(blog_posts(), 0, 3) as $p): ?>
                <li><a href="<?= e(blog_link($p['slug'])) ?>"><?= e($p['title']) ?></a></li>
<?php endforeach; ?>
            </ul>
        </div>
    </section>
<?php include __DIR__ . '/footer.php'; ?>
</body>

</html>
