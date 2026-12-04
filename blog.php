<?php
require_once __DIR__ . '/includes/blog.php';
$posts = blog_posts();
$cats  = blog_categories();
$activeCat = isset($_GET['category']) && isset($cats[$_GET['category']]) ? $_GET['category'] : 'all';

$pageTitle = 'Yoga Blog – Yoga, Meditation & Wellness Tips | ' . SITE_NAME;
$pageDesc  = 'Practical articles on yoga therapy, meditation, Ayurvedic yoga, back care and corporate wellness from ' . TEACHER_NAME . ', yoga teacher in ' . areas_text() . '.';
$canonical = 'blog.php';
$activeNav = 'blog';
$breadcrumbs = [['Blog', 'blog.php']];
if ($activeCat !== 'all') { $noindex = true; } // filtered views are not separate pages for Google

$items = [];
$i = 1;
foreach ($posts as $p) {
    $items[] = ['@type' => 'ListItem', 'position' => $i++, 'url' => blog_abs_url($p['slug']), 'name' => $p['title']];
}
ob_start();
json_ld([
    '@context' => 'https://schema.org',
    '@type' => 'Blog',
    'name' => SITE_NAME . ' Blog',
    'url' => url('blog.php'),
    'description' => $pageDesc,
    'publisher' => ['@id' => url('#business')],
    'blogPost' => array_values(array_map(function ($p) {
        return ['@type' => 'BlogPosting', 'headline' => $p['title'], 'url' => blog_abs_url($p['slug']), 'datePublished' => $p['date'] . 'T09:00:00+04:00'];
    }, $posts)),
]);
$extraHead = ob_get_clean();
include 'header.php';
$first = reset($posts);
?>
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>

    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-8 col-xs-12">
                    <span class="page-eyebrow">The Briti Yoga Blog</span>
                    <h1>Yoga, Meditation &amp; Wellness Blog</h1>
                    <?= breadcrumb_html([['Blog', 'blog.php']]) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="welcome-area">
        <div class="container">
            <p class="blog-intro">Simple, practical guidance on yoga, breathing, meditation and holistic living from <?= e(TEACHER_NAME) ?> – written for students in <?= e(areas_text()) ?> and anyone who wants to practise wisely.</p>

            <div class="blog-filter" role="navigation" aria-label="Blog categories">
                <a href="blog.php" data-cat="all" class="<?= $activeCat === 'all' ? 'active' : '' ?>">All posts</a>
<?php foreach ($cats as $slug => $name): ?>
                <a href="blog.php?category=<?= e($slug) ?>" data-cat="<?= e($slug) ?>" class="<?= $activeCat === $slug ? 'active' : '' ?>"><?= e($name) ?></a>
<?php endforeach; ?>
            </div>

            <div class="row blog-grid">
<?php $n = 0; foreach ($posts as $p): $n++; ?>
                <div class="col-md-4 col-sm-6 col-xs-12 blog-card-col" data-cat="<?= e($p['category_slug']) ?>"<?= ($activeCat !== 'all' && $activeCat !== $p['category_slug']) ? ' style="display:none"' : '' ?>>
                    <?= blog_card($p, 'h2', $n > 3) ?>
                </div>
<?php endforeach; ?>
            </div>

            <div class="post-cta">
                <h2>Ready to start your practice?</h2>
                <p>Book a demo class – private, group, corporate or at home in <?= e(areas_text()) ?>.</p>
                <a class="btn-cta btn-wa" href="<?= e(whatsapp_url('Hi Briti Yoga, I would like to book a demo class.')) ?>" target="_blank" rel="noopener"><i class="fa fa-whatsapp" aria-hidden="true"></i> WhatsApp us</a>
                <a class="btn-cta btn-contact" href="contact.php">Send an enquiry</a>
            </div>
        </div>
    </section>

<?php include 'footer.php'; ?>
</body>

</html>
