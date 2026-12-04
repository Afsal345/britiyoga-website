<?php
require_once __DIR__ . '/includes/blog.php';
$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'])) : '';
$post = $slug !== '' ? blog_post($slug) : null;

if (!$post) {
    http_response_code(404);
    include __DIR__ . '/404.php';
    exit;
}

$postUrl   = blog_abs_url($post['slug']);
$pageTitle = $post['meta_title'];
$pageDesc  = $post['meta_desc'];
$canonical = blog_path($post['slug']);
$ogImage   = $post['image'];
$ogImageAlt = $post['image_alt'];
$ogType    = 'article';
$activeNav = 'blog';
$breadcrumbs = [['Blog', 'blog.php'], [$post['title'], blog_path($post['slug'])]];

ob_start();
json_ld([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $postUrl],
    'headline' => $post['title'],
    'description' => $post['meta_desc'],
    'image' => [url($post['image'])],
    'datePublished' => $post['date'] . 'T09:00:00+04:00',
    'dateModified' => ($post['updated'] ?? $post['date']) . 'T09:00:00+04:00',
    'wordCount' => $post['words'],
    'articleSection' => $post['category'],
    'inLanguage' => 'en',
    'author' => ['@type' => 'Person', '@id' => url('#brinda'), 'name' => TEACHER_NAME, 'url' => url('aboutus.php')],
    'publisher' => ['@type' => 'Organization', 'name' => SITE_NAME, 'url' => url(), 'logo' => ['@type' => 'ImageObject', 'url' => url('images-new/logo1.jpg')]],
]);
echo '<meta property="article:published_time" content="' . e($post['date']) . 'T09:00:00+04:00">' . "\n";
echo '<meta property="article:section" content="' . e($post['category']) . '">' . "\n";
$extraHead = ob_get_clean();

// related posts: same category first, then newest
$related = [];
foreach (blog_posts() as $p) if ($p['slug'] !== $post['slug'] && $p['category'] === $post['category']) $related[] = $p;
foreach (blog_posts() as $p) if ($p['slug'] !== $post['slug'] && $p['category'] !== $post['category']) $related[] = $p;
$related = array_slice($related, 0, 3);

$shareText = rawurlencode($post['title']);
$shareUrl  = rawurlencode($postUrl);
include 'header.php';
?>
    <div class="post-hero">
        <img sizes="100vw" src="<?= e(R . $post['image']) ?>" alt="<?= e($post['image_alt']) ?>" <?= img_dims($post['image']) ?> fetchpriority="high">
    </div>

    <article class="blog-article">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-12">
                    <header class="post-header">
                        <?= breadcrumb_html([['Blog', R . 'blog.php'], [$post['title'], '']]) ?>
                        <span class="page-eyebrow" style="margin-top:15px;"><a href="<?= R ?>blog.php?category=<?= e($post['category_slug']) ?>" style="color:#49b036;"><?= e($post['category']) ?></a></span>
                        <h1><?= e($post['title']) ?></h1>
                        <div class="post-meta">
                            <span><i class="fa fa-user" aria-hidden="true"></i> By <a href="<?= R ?>aboutus.php"><?= e(TEACHER_NAME) ?></a></span>
                            <span><i class="fa fa-calendar" aria-hidden="true"></i> <time datetime="<?= e($post['date']) ?>"><?= e(blog_date($post['date'])) ?></time></span>
                            <span><i class="fa fa-clock-o" aria-hidden="true"></i> <?= (int)$post['reading_time'] ?> min read</span>
                        </div>
                    </header>

<?php if (count($post['toc']) > 2): ?>
                    <div class="toc" role="navigation" aria-label="Table of contents">
                        <p>In this article</p>
                        <ol>
<?php foreach ($post['toc'] as $t): ?>
                            <li><a href="#<?= e($t['id']) ?>"><?= e($t['text']) ?></a></li>
<?php endforeach; ?>
                        </ol>
                    </div>
<?php endif; ?>

                    <div class="post-body">
<?= $post['body'] ?>
                    </div>

                    <div class="share-box">
                        <strong>Share this article:</strong>
                        <a class="share-wa" href="https://wa.me/?text=<?= $shareText ?>%20<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="fa fa-whatsapp" aria-hidden="true"></i> WhatsApp</a>
                        <a class="share-fb" href="https://www.facebook.com/sharer/sharer.php?u=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="fa fa-facebook" aria-hidden="true"></i> Facebook</a>
                        <a class="share-x" href="https://twitter.com/intent/tweet?text=<?= $shareText ?>&amp;url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on X"><i class="fa fa-twitter" aria-hidden="true"></i> X</a>
                        <a class="share-li" href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $shareUrl ?>" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="fa fa-linkedin" aria-hidden="true"></i> LinkedIn</a>
                        <a class="share-mail" href="mailto:?subject=<?= $shareText ?>&amp;body=<?= $shareUrl ?>" aria-label="Share by email"><i class="fa fa-envelope" aria-hidden="true"></i> Email</a>
                        <a class="share-copy" href="<?= e($postUrl) ?>" data-url="<?= e($postUrl) ?>" aria-label="Copy link"><i class="fa fa-link" aria-hidden="true"></i> <span class="share-label">Copy link</span></a>
                    </div>

                    <div class="author-box">
                        <img src="<?= R ?>images-new/welcome-img.jpg" alt="<?= e(TEACHER_NAME) ?>, founder of Briti Yoga" width="90" height="90" loading="lazy">
                        <p><strong>About the author:</strong> <?= e(TEACHER_NAME) ?> is the yoga teacher and therapist behind Briti Yoga in <?= e(areas_text()) ?>. Her training includes 300 hours of advanced yoga teacher training with Kaya Yoga, studies with S-VYASA, Bangalore, and Advanced Pranic Healing. <a href="<?= R ?>aboutus.php">Read more about Brinda</a>.</p>
                    </div>

                    <div class="post-cta">
                        <h2>Book a class with Briti Yoga</h2>
                        <p>Private, group, corporate and therapeutic yoga in <?= e(areas_text()) ?> – at home, at work or online. Start with a demo class.</p>
                        <a class="btn-cta btn-wa" href="<?= e(whatsapp_url('Hi Briti Yoga, I read "' . $post['title'] . '" and would like to book a class.')) ?>" target="_blank" rel="noopener"><i class="fa fa-whatsapp" aria-hidden="true"></i> WhatsApp <?= e(PHONE_DISPLAY) ?></a>
                        <a class="btn-cta btn-contact" href="<?= R ?>contact.php">Send an enquiry</a>
                    </div>
                </div>

                <aside class="col-md-4 col-sm-12 post-sidebar" style="padding-top:30px;">
                    <div class="sidebar-box">
                        <h3>Latest articles</h3>
                        <ul>
<?php foreach (array_slice(blog_posts(), 0, 5) as $p): if ($p['slug'] === $post['slug']) continue; ?>
                            <li><a href="<?= e(blog_link($p['slug'])) ?>"><?= e($p['title']) ?></a></li>
<?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="sidebar-box">
                        <h3>Our services</h3>
                        <ul>
                            <li><a href="<?= R ?>classes.php">Private, group &amp; corporate classes</a></li>
                            <li><a href="<?= R ?>therapy.php">Yoga therapy &amp; healing</a></li>
                            <li><a href="<?= R ?>ayurvedic.php">Ayurvedic yoga</a></li>
                            <li><a href="<?= R ?>meditation.php">Meditation</a></li>
                            <li><a href="<?= R ?>customized.php">Customized programs</a></li>
                        </ul>
                    </div>
                    <div class="sidebar-box">
                        <h3>Categories</h3>
                        <ul>
<?php foreach (blog_categories() as $cs => $cn): ?>
                            <li><a href="<?= R ?>blog.php?category=<?= e($cs) ?>"><?= e($cn) ?></a></li>
<?php endforeach; ?>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </article>

<?php if ($related): ?>
    <section class="related-posts">
        <div class="container">
            <h2 class="section-h2">Related articles</h2>
            <div class="row blog-grid">
<?php foreach ($related as $p): ?>
                <div class="col-md-4 col-sm-6 col-xs-12 blog-card-col"><?= blog_card($p, 'h3') ?></div>
<?php endforeach; ?>
            </div>
            <p class="text-center"><a class="read-more" href="<?= R ?>blog.php">View all articles <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a></p>
        </div>
    </section>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>

</html>
