    </main>
    <footer>
        <div class="footer-top footer-first">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3 col-lg-3 col-sm-3 col-xs-12">
                        <img src="<?= R ?>images-new/footer-logo.png" class="footer-logo img-responsive" alt="Briti Yoga logo" width="284" height="108" loading="lazy" style="width: 50%;margin: 0 auto;"><br>
                        <ul class="footer-contact bl-pera text-extra-small grey-text">
                            <li><i class="fa fa-mobile white-text" aria-hidden="true"></i><a class="grey-text" href="tel:<?= e(PHONE) ?>"><?= e(PHONE_DISPLAY) ?></a></li>
                            <li><i class="fa fa-envelope white-text" aria-hidden="true"></i><a class="grey-text" href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></li>
                            <li><i class="fa fa-map-marker white-text" aria-hidden="true"></i><span><?= e(location_line()) ?></span></li>
                        </ul>
                    </div>

                    <div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
                        <p class="footer-heading">Briti Yoga</p>
                        <ul class="list-unstyled footer-list-menu">
                            <li><a href="<?= R ?>">Home</a></li>
                            <li><a href="<?= R ?>aboutus.php">About</a></li>
                            <li><a href="<?= R ?>blog.php">Blog</a></li>
                            <li><a href="<?= R ?>faq.php">FAQ</a></li>
                            <li><a href="<?= R ?>gallery.php">Gallery</a></li>
                            <li><a href="<?= R ?>yoga-terms.php">Glossary of Yoga Terms</a></li>
                            <li><a href="<?= R ?>contact.php">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
                        <p class="footer-heading">Services</p>
                        <ul class="list-unstyled footer-list-menu">
                            <li><a href="<?= R ?>yoga.php">Yoga Classes</a></li>
                            <li><a href="<?= R ?>classes.php">Private &amp; Group Classes</a></li>
                            <li><a href="<?= R ?>meditation.php">Meditation</a></li>
                            <li><a href="<?= R ?>therapy.php">Yoga Therapy &amp; Healing</a></li>
                            <li><a href="<?= R ?>ayurvedic.php">Ayurvedic Yoga</a></li>
                            <li><a href="<?= R ?>customized.php">Customized Programs</a></li>
                        </ul>
                    </div>
                    <div class="col-md-2 col-lg-2 col-sm-2 col-xs-12">
                        <p class="footer-heading">Legal</p>
                        <ul class="list-unstyled footer-list-menu">
                            <li><a href="<?= R ?>terms.php">Terms &amp; Conditions</a></li>
                            <li><a href="<?= R ?>privacy-policy.php">Privacy Policy</a></li>
                            <li><a href="<?= R ?>disclaimer.php">Disclaimer</a></li>
                        </ul>
                    </div>
                    <div class="col-md-3 col-lg-3 col-sm-12 col-xs-12">
                        <p class="footer-heading text-center">Yoga in <?= e(areas_text()) ?></p>
                        <div class="left-location text-center">
                            <span class="sc-icon bg-black padding-three" style="border-radius: 50px;"><a href="<?= e(SOCIAL['instagram']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on Instagram"><i class="fa fa-instagram white-text" aria-hidden="true"></i></a></span>
                            <span class="sc-icon bg-black padding-three" style="border-radius: 50px;"><a href="<?= e(SOCIAL['facebook']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on Facebook"><i class="fa fa-facebook white-text" style="height: 20px; width: 15px;" aria-hidden="true"></i></a></span>
                            <span class="sc-icon bg-black padding-three" style="border-radius: 50px;"><a href="<?= e(SOCIAL['youtube']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on YouTube"><i class="fa fa-youtube white-text" aria-hidden="true"></i></a></span>
                            <span class="sc-icon bg-black padding-three" style="border-radius: 50px;"><a href="<?= e(SOCIAL['twitter']) ?>" target="_blank" rel="noopener" aria-label="Brinda Tamilarasan on X (Twitter)"><i class="fa fa-twitter white-text" aria-hidden="true"></i></a></span>
                        </div>
                        <p class="text-center footer-cta"><a class="icon-btn btn-success contact-icon padding-one" href="<?= e(whatsapp_url('Hi Briti Yoga, I would like to book a demo class.')) ?>" target="_blank" rel="noopener">Book a demo class</a></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom-bar text-center">
            &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved. &middot; Yoga classes, yoga therapy and meditation in <?= e(areas_text()) ?>, <?= e(COUNTRY) ?>.
        </div>
        <!-- floating WhatsApp (raised, fixed slot) and back-to-top below it, with a clear gap -->
        <a href="<?= e(whatsapp_url("Hi Brinda, I'd like to know more about yoga classes.")) ?>" class="wa-float" target="_blank" rel="noopener" aria-label="Chat with Brinda on WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="30" height="30" aria-hidden="true" focusable="false">
                <path fill="#fff" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982 1-3.648-.235-.374A9.86 9.86 0 0 1 2.11 12.03C2.118 6.58 6.56 2.14 12.015 2.14c2.624.002 5.09 1.025 6.947 2.885a9.76 9.76 0 0 1 2.888 6.954c-.003 5.45-4.445 9.89-9.799 9.89m8.313-18.204A11.82 11.82 0 0 0 12.017.001C5.453.002.057 5.397.05 12.03a11.82 11.82 0 0 0 1.582 5.945L.057 24l6.174-1.62a11.88 11.88 0 0 0 5.78 1.47h.005c6.563 0 11.96-5.395 11.965-12.027a11.82 11.82 0 0 0-3.49-8.41z"/>
            </svg>
        </a>
        <a href="#main" class="scrollToTop" aria-label="Back to top">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" fill="none" aria-hidden="true" focusable="false">
                <path d="M12 19.25V6.4M6.6 11.7 12 5.5l5.4 6.2" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </a>
    </footer>
    <!-- end footer -->

    <!-- javascript: only the libraries each page uses, minified copies (*.min.js), loaded with defer (order is preserved).
         Owl Carousel / WOW load only when the page has an .owl-carousel / .wow element; plugin-stubs.js covers the rest. -->
<?php
$__page = ob_get_level() ? (string)ob_get_contents() : '';
$__v = function ($f) { return $f . '?v=' . @filemtime(__DIR__ . '/' . $f); };
?>
    <script defer src="<?= R ?>js/jquery.min.js"></script>
<?php if (!empty($useHeroSlider)): ?>
    <script defer src="<?= R . $__v('slider/src/slider.min.js') ?>"></script>
<?php endif; ?>
    <script defer src="<?= R . $__v('js/bootstrap.min.js') ?>"></script>
    <script defer src="<?= R . $__v('js/jquery.easing.1.3.min.js') ?>"></script>
<?php if (preg_match('/class="[^"]*\bwow\b/', $__page)): ?>
    <script defer src="<?= R ?>js/wow.min.js"></script>
<?php endif; ?>
<?php if (preg_match('/class="[^"]*\bowl-carousel\b/', $__page)): ?>
    <script defer src="<?= R ?>js/owl.carousel.min.js"></script>
<?php endif; ?>
<?php if (!empty($useLightbox)): ?>
    <script defer src="<?= R ?>js/jquery.magnific-popup.min.js"></script>
    <script defer src="<?= R . $__v('js/popup-gallery.min.js') ?>"></script>
<?php endif; ?>
    <script defer src="<?= R . $__v('js/plugin-stubs.min.js') ?>"></script>
    <script defer src="<?= R . $__v('js/main.min.js') ?>"></script>
    <script defer src="<?= R . $__v('js/site.min.js') ?>"></script>
<?php if (!empty($footerScripts)) echo $footerScripts; ?>
