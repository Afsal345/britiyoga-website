<?php
/*
 * Shared <head> + navigation.
 * Set these BEFORE including this file (all optional):
 *   $pageTitle, $pageDesc, $canonical (path, e.g. 'yoga.php'), $ogImage (path), $ogType ('website'|'article'),
 *   $breadcrumbs  = [['Yoga', 'yoga.php']]  -> BreadcrumbList schema (Home is added automatically)
 *   $extraHead    = string of extra tags for <head> (e.g. page-specific JSON-LD)
 *   $bodyClass    = optional class(es) for <body> (index.php sets 'home' for home-only theme rules)
 *   $activeNav    = 'home'|'about'|'way'|'glossary'|'faq'|'gallery'|'blog'|'contact'
 */
require_once __DIR__ . '/includes/functions.php';
ob_start('perf_image_filter'); // speed: serves WebP / responsive copies of images (see includes/functions.php)

$pageTitle = $pageTitle ?? (SITE_NAME . ' – Yoga Classes & Therapy in ' . CITY . ', ' . COUNTRY);
$pageDesc  = $pageDesc  ?? ('Private, group and corporate yoga classes, yoga therapy, Ayurvedic yoga and meditation in ' . areas_text() . ' with ' . TEACHER_NAME . '.');
$canonical = url($canonical ?? '');
$ogImageRel = ltrim($ogImage ?? DEFAULT_OG_IMAGE, '/');
$ogImage   = url($ogImageRel);
$ogImageAlt = $ogImageAlt ?? (SITE_NAME . ' – yoga classes, yoga therapy and meditation in ' . areas_text());
$ogSize    = @getimagesize(__DIR__ . '/' . $ogImageRel) ?: null;
$ogType    = $ogType ?? 'website';
$activeNav = $activeNav ?? '';
$nav = function ($key) use ($activeNav) { return ''; }; // kept as a hook; returns '' so the menu looks exactly as before
?>
<!doctype html>
<html class="no-js" lang="en-AE">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDesc) ?>">
    <meta name="author" content="<?= e(TEACHER_NAME) ?>">
    <meta name="robots" content="<?= !empty($noindex) ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>">
    <link rel="canonical" href="<?= e($canonical) ?>">
<?php if (GSC_VERIFICATION !== ''): ?>
    <meta name="google-site-verification" content="<?= e(GSC_VERIFICATION) ?>">
<?php endif; ?>
    <!-- Open Graph / Twitter -->
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:locale" content="en_AE">
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDesc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
<?php if ($ogSize): ?>
    <meta property="og:image:width" content="<?= (int)$ogSize[0] ?>">
    <meta property="og:image:height" content="<?= (int)$ogSize[1] ?>">
<?php endif; ?>
    <meta property="og:image:alt" content="<?= e($ogImageAlt) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@BrindaTamil">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDesc) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <meta name="twitter:image:alt" content="<?= e($ogImageAlt) ?>">
    <!-- favicon (existing file kept in images-new/fevicon/) -->
    <link rel="icon" href="<?= R ?>images-new/fevicon/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= R ?>images-new/fevicon/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= R ?>images-new/fevicon/icon-192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= R ?>images-new/fevicon/apple-touch-icon.png">
    <link rel="manifest" href="<?= R ?>site.webmanifest">
    <meta name="theme-color" content="#49b036">
    <!-- fonts: Poppins 400/500/600/700 self-hosted in fonts/poppins/ (same Google files, font-display: swap; @font-face is in the CSS bundle) -->
    <link rel="preload" href="<?= R ?>fonts/poppins/poppins-400-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= R ?>fonts/fontawesome-webfont.woff2?v=4.3.0" as="font" type="font/woff2" crossorigin>
    <!-- styles: ONE minified file built from the original sheets in their original order by tmp/speedbuild/build.js
         (the originals stay in css/ for editing – re-run the build after changing any of them; see CHANGES.md §12).
         bundle-home  = + owl carousel + hero slider CSS (home only); bundle-lightbox = + magnific-popup (About, Gallery) -->
<?php $cssBundle = !empty($useHeroSlider) ? 'home' : (!empty($useLightbox) ? 'lightbox' : 'site'); ?>
    <link rel="stylesheet" href="<?= R ?>css/bundle-<?= $cssBundle ?>.min.css?v=<?= @filemtime(__DIR__ . '/css/bundle-' . $cssBundle . '.min.css') ?>" />
<?php if (GA4_ID !== ''): ?>
    <!-- Google Analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA4_ID) ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e(GA4_ID) ?>');</script>
<?php endif; ?>
<?php
site_schema(($bodyClass ?? '') === 'home');
if (!empty($breadcrumbs)) breadcrumb_schema($breadcrumbs);
if (!empty($extraHead)) echo $extraHead;
?>
</head>

<body<?= !empty($bodyClass) ? ' class="' . e($bodyClass) . '"' : '' ?>>
    <a class="skip-link" href="#main">Skip to content</a>
    <!-- navigation panel -->
    <nav class="navbar navbar-default navbar-fixed-top nav-transparent overlay-nav sticky-nav nav-white nav-border-bottom" role="navigation" aria-label="Main">
        <section class="top-bar hidden-xs">
            <div class="container">
                <div class="row">
                    <div class="col-md-2 col-xs-12 col-sm-3">
                        <div class="left-location text-left">
                            <span class="sc-icon"><i class="fa fa-phone green-icon" aria-hidden="true"></i></span>
                            <span class="sc-text grey-text"><a class="grey-text" href="tel:<?= e(PHONE) ?>"><?= e(PHONE_DISPLAY) ?></a></span>
                        </div>
                    </div>
                    <div class="col-md-3 col-xs-12 col-sm-4">
                        <div class="left-location text-left">
                            <span class="sc-icon"><i class="fa fa-envelope green-icon" aria-hidden="true"></i></span>
                            <span class="sc-text grey-text"><a class="grey-text" href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></span>
                        </div>
                    </div>
                    <div class="col-md-3 hidden-sm">
                        <div class="left-location text-left">
                            <span class="sc-icon"><i class="fa fa-map-marker green-icon" aria-hidden="true"></i></span>
                            <span class="sc-text grey-text"><?= e(areas_text()) ?>, <?= e(COUNTRY) ?></span>
                        </div>
                    </div>
                    <div class="col-md-2 col-xs-12 col-sm-3 pull-right">
                        <div class="left-location text-center">
                            <span class="sc-icon"><a href="<?= e(SOCIAL['instagram']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on Instagram"><i class="fa fa-instagram grey-text" aria-hidden="true"></i></a></span>
                            <span class="sc-icon"><a href="<?= e(SOCIAL['facebook']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on Facebook"><i class="fa fa-facebook grey-text" aria-hidden="true"></i></a></span>
                            <span class="sc-icon"><a href="<?= e(SOCIAL['youtube']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on YouTube"><i class="fa fa-youtube grey-text" aria-hidden="true"></i></a></span>
                            <span class="sc-icon"><a href="<?= e(SOCIAL['twitter']) ?>" target="_blank" rel="noopener" aria-label="Brinda Tamilarasan on X (Twitter)"><i class="fa fa-twitter grey-text" aria-hidden="true"></i></a></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section style="padding: 0px;">
            <div class="container">
                <div class="row no-margin">
                    <!-- logo -->
                    <div class="col-md-3 col-lg-3 col-sm-6 col-xs-10 pull-left"><a class="logo-light" href="<?= R ?>" aria-label="Briti Yoga home">
                            <img alt="Briti Yoga logo" src="<?= R ?>images-new/logo1.jpg" width="480" height="96" /></a><a class="logo-dark" href="<?= R ?>" aria-label="Briti Yoga home">
                            <img alt="Briti Yoga logo" src="<?= R ?>images-new/logo1.jpg" width="480" height="96" /></a></div>

                    <div class="navbar-header col-sm-2 col-xs-2 pull-right">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse" aria-label="Toggle navigation">
                            <span class="sr-only">Toggle navigation</span> <span class="icon-bar"></span> <span class="icon-bar"></span> <span class="icon-bar"></span> </button>
                    </div>
                    <!-- main menu -->
                    <div class="col-md-9 col-lg-9 col-sm-2 col-xs-2 no-padding-right accordion-menu text-right">
                        <div class="navbar-collapse collapse">
                            <ul id="accordion" class="nav navbar-nav navbar-right panel-group">
                                <li<?= $nav('home') ?>><a href="<?= R ?>">Home</a></li>
                                <li<?= $nav('about') ?>><a href="<?= R ?>aboutus.php">About Briti</a></li>
                                <li class="dropdown panel simple-dropdown">
                                    <a href="<?= R ?>classes.php" class="dropdown-toggle" data-toggle="dropdown" data-parent="#accordion" data-hover="dropdown">The Briti Way <i class="fa fa-angle-down" aria-hidden="true"></i></a>
                                    <ul id="collapse7" class="dropdown-menu panel-collapse collapse" role="menu">
                                        <li><a href="<?= R ?>yoga.php">Yoga</a></li>
                                        <li><a href="<?= R ?>meditation.php">Meditation</a></li>
                                        <li><a href="<?= R ?>therapy.php">Therapy &amp; Healing</a></li>
                                        <li><a href="<?= R ?>ayurvedic.php">Ayurvedic Yoga</a></li>
                                        <li><a href="<?= R ?>customized.php">Customized Programs</a></li>
                                        <li><a href="<?= R ?>classes.php">Classes</a></li>
                                    </ul>
                                </li>
                                <li<?= $nav('glossary') ?>><a href="<?= R ?>yoga-terms.php">Glossary Of Yoga Terms</a></li>
                                <li<?= $nav('faq') ?>><a href="<?= R ?>faq.php">FAQ's</a></li>
                                <li<?= $nav('gallery') ?>><a href="<?= R ?>gallery.php">Our Gallery</a></li>
                                <li<?= $nav('blog') ?>><a href="<?= R ?>blog.php">Blog</a></li>
                                <li class="contact-icon"><a class="white-text" href="<?= R ?>contact.php">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                    <!-- end main menu -->
                </div>
            </div>
        </section>
    </nav>
    <!-- end navigation panel -->
    <main id="main">
