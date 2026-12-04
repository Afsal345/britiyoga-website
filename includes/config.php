<?php
/**
 * Briti Yoga – site-wide settings.
 * Change a value here and it updates every page (titles, H1s, footer, schema, blog posts).
 */
if (!defined('SITE_NAME')) {
    date_default_timezone_set('Asia/Dubai');
    define('SITE_NAME', 'Briti Yoga');
    define('BASE_URL', 'https://www.britiyoga.com');      // no trailing slash
    define('PHONE', '+971501469453');                      // used in tel: links
    define('PHONE_DISPLAY', '+971 50 146 9453');
    define('WHATSAPP_NUMBER', '971501469453');             // digits only, derived from PHONE; change this if WhatsApp is ever a different number
    define('EMAIL', 'britiyoga@gmail.com');               // where enquiries/newsletter sign-ups are sent
    define('MAIL_FROM', 'no-reply@britiyoga.com');        // sender for form emails – must be an address on the britiyoga.com domain
    define('TEACHER_NAME', 'Brinda Tamilarasan');

    // ---- Location (local SEO) ----
    define('CITY', 'Abu Dhabi');                           // primary city – used in titles, H1s and schema addressLocality
    define('SERVICE_AREAS', ['Abu Dhabi', 'Al Ain']);      // every city served – used in copy, footer and schema areaServed
    define('REGION', 'Abu Dhabi Emirate');
    define('COUNTRY', 'UAE');
    define('COUNTRY_CODE', 'AE');
    define('STREET_ADDRESS', '');                          // optional, e.g. 'Villa 12, Street 5, Khalifa City' – leave '' to hide
    define('POSTAL_CODE', '');                             // optional
    define('GOOGLE_MAPS_EMBED', '');                       // optional: the src="" URL from Google Maps > Share > Embed a map

    // ---- Tracking (leave '' until you have them; nothing is output while empty) ----
    define('GA4_ID', '');                                  // e.g. 'G-XXXXXXXXXX'
    define('GSC_VERIFICATION', '');                        // the content="" value of the google-site-verification meta tag

    // ---- Social profiles ----
    define('SOCIAL', [
        'instagram' => 'https://www.instagram.com/britiyoga/',
        'facebook'  => 'https://www.facebook.com/brinda.tamilarasan',
        'youtube'   => 'https://www.youtube.com/channel/UCns7BbPnYI8lAEa83BAwrbg',
        'twitter'   => 'https://twitter.com/BrindaTamil',
    ]);

    // Blog links use /blog/post-slug when true (needs the .htaccess rewrite on Apache); false = blog-post.php?slug=post-slug
    define('CLEAN_URLS', true);

    define('DEFAULT_OG_IMAGE', '/images-new/og-image.jpg');
}
