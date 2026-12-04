<?php
require_once __DIR__ . '/config.php';

/** Web path of the site root ('/' on the live server, '/britiyoga-seo/' if run from a sub-folder locally).
 *  All PHP pages live in the root folder, so the folder of the running script is the root. */
if (!defined('R')) {
    $__dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    define('R', rtrim($__dir, '/') . '/');
}

/** HTML-escape helper */
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/** Absolute URL for a site path, e.g. url('blog.php') */
function url($path = '') { return BASE_URL . '/' . ltrim($path, '/'); }

/** "Abu Dhabi & Al Ain" (or "Abu Dhabi, Al Ain & Dubai" for 3+) */
function areas_text($glue = ' & ') {
    $a = SERVICE_AREAS;
    if (count($a) <= 1) return $a ? $a[0] : CITY;
    $last = array_pop($a);
    return implode(', ', $a) . $glue . $last;
}

/** Text used where an address would go – reads well even when STREET_ADDRESS is empty */
function location_line() {
    if (STREET_ADDRESS !== '') {
        return STREET_ADDRESS . ', ' . CITY . ', ' . COUNTRY;
    }
    return 'Serving ' . areas_text() . ', ' . COUNTRY . ' – at home, at your workplace and online';
}

function whatsapp_url($text = '') {
    $n = preg_replace('/\D/', '', defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : PHONE);
    return 'https://wa.me/' . $n . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}

/** Build a wa.me link with a short greeting plus the enquiry fields (never includes captcha). Limited to ~1000 characters. */
function enquiry_whatsapp_url(array $fields) {
    $lines = ["Hi Brinda, I'd like to know more about yoga classes."];
    foreach (['name' => 'Name', 'phone' => 'Phone', 'email' => 'Email', 'subject' => 'Interest', 'message' => 'Message'] as $k => $label) {
        $v = trim((string)($fields[$k] ?? ''));
        if ($v !== '') $lines[] = $label . ': ' . $v;
    }
    $text = implode("\n", $lines);
    if (function_exists('mb_strlen') && mb_strlen($text) > 1000) {
        $text = mb_substr($text, 0, 997) . '...';
    } elseif (strlen($text) > 1000) {
        $text = substr($text, 0, 997) . '...';
    }
    return whatsapp_url($text);
}

/** Print a JSON-LD block */
function json_ld(array $data) {
    echo '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "</script>\n";
}

/** Site-wide LocalBusiness + Person graph */
function site_schema($withWebSite = false) {
    $address = ['@type' => 'PostalAddress', 'addressLocality' => CITY, 'addressRegion' => REGION, 'addressCountry' => COUNTRY_CODE];
    if (STREET_ADDRESS !== '') $address['streetAddress'] = STREET_ADDRESS;
    if (POSTAL_CODE !== '')    $address['postalCode'] = POSTAL_CODE;
    $areas = array_map(function ($c) { return ['@type' => 'City', 'name' => $c]; }, SERVICE_AREAS);
    $graph = [
            [
                '@type' => ['HealthAndBeautyBusiness', 'SportsActivityLocation'],
                '@id' => url('#business'),
                'name' => SITE_NAME,
                'url' => url(),
                'logo' => url('images-new/logo1.jpg'),
                'image' => url(ltrim(DEFAULT_OG_IMAGE, '/')),
                'description' => 'Private, group and corporate yoga classes, yoga therapy, Ayurvedic yoga and meditation in ' . areas_text() . ', ' . COUNTRY . ' with ' . TEACHER_NAME . '.',
                'telephone' => PHONE,
                'email' => EMAIL,
                'address' => $address,
                'areaServed' => $areas,
                'founder' => ['@id' => url('#brinda')],
                'sameAs' => array_values(SOCIAL),
            ],
            [
                '@type' => 'Person',
                '@id' => url('#brinda'),
                'name' => TEACHER_NAME,
                'jobTitle' => 'Yoga Teacher and Therapist',
                'url' => url('aboutus.php'),
                'image' => url('images-new/welcome-img.jpg'),
                'worksFor' => ['@id' => url('#business')],
                'knowsAbout' => ['Yoga', 'Yoga therapy', 'Ayurvedic yoga', 'Meditation', 'Pranayama', 'Pranic healing', 'Sound healing'],
                'sameAs' => [SOCIAL['instagram'], SOCIAL['youtube'], SOCIAL['twitter']],
            ],
    ];
    // WebSite node (home page only): tells Google the site name
    if ($withWebSite) {
        $graph[] = [
            '@type' => 'WebSite',
            '@id' => url('#website'),
            'url' => url(),
            'name' => SITE_NAME,
            'inLanguage' => 'en-AE',
            'publisher' => ['@id' => url('#business')],
        ];
    }
    json_ld(['@context' => 'https://schema.org', '@graph' => $graph]);
}

/** BreadcrumbList; $items = [['Name','path'], ...] (Home is added automatically) */
function breadcrumb_schema(array $items) {
    $list = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url()]];
    $i = 2;
    foreach ($items as $it) {
        $list[] = ['@type' => 'ListItem', 'position' => $i++, 'name' => $it[0], 'item' => url($it[1])];
    }
    json_ld(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $list]);
}

/** Visible breadcrumb trail matching the schema */
function breadcrumb_html(array $items) {
    $out = '<div class="briti-breadcrumb" role="navigation" aria-label="Breadcrumb"><ol><li><a href="' . R . '">Home</a></li>';
    $n = count($items);
    foreach ($items as $k => $it) {
        if ($k === $n - 1) {
            $out .= '<li aria-current="page">' . e($it[0]) . '</li>';
        } else {
            $out .= '<li><a href="' . e($it[1]) . '">' . e($it[0]) . '</a></li>';
        }
    }
    return $out . '</ol></div>';
}

/** Dimensions attribute string for a local image (width/height), cached */
function img_dims($path) {
    static $cache = [];
    if (!isset($cache[$path])) {
        $f = dirname(__DIR__) . '/' . ltrim($path, '/');
        $s = is_file($f) ? @getimagesize($f) : false;
        $cache[$path] = $s ? 'width="' . $s[0] . '" height="' . $s[1] . '"' : '';
    }
    return $cache[$path];
}

/** Remove characters that could inject extra mail headers */
function clean_header_value($s) { return trim(str_replace(["\r", "\n", "%0a", "%0d"], '', (string)$s)); }

/**
 * Send an HTML email to the site owner (EMAIL) with correct headers.
 * From is always on the britiyoga.com domain (MAIL_FROM) so it passes SPF; Reply-To is the visitor.
 */
function send_site_mail($subject, $htmlBody, $replyEmail = '', $replyName = '') {
    $replyEmail = filter_var(clean_header_value($replyEmail), FILTER_VALIDATE_EMAIL) ?: '';
    $replyName  = preg_replace('/[^\p{L}\p{N} .\'-]/u', '', clean_header_value($replyName));
    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= 'From: ' . SITE_NAME . ' Website <' . MAIL_FROM . ">\r\n";
    if ($replyEmail !== '') {
        $headers .= 'Reply-To: ' . ($replyName !== '' ? '"' . $replyName . '" ' : '') . '<' . $replyEmail . ">\r\n";
    }
    $headers .= 'X-Mailer: PHP/' . phpversion() . "\r\n";
    $subject = '=?UTF-8?B?' . base64_encode(clean_header_value($subject)) . '?=';
    // -f sets the envelope sender (Return-Path) to the same domain address
    return @mail(EMAIL, $subject, $htmlBody, $headers, '-f' . MAIL_FROM);
}

/** Simple session-based arithmetic captcha (the answer never goes to the browser) */
function captcha_new($key = 'captcha') {
    if (session_status() !== PHP_SESSION_ACTIVE) @session_start();
    $a = random_int(1, 12); $b = random_int(1, 12);
    $_SESSION[$key] = $a + $b;
    return "$a + $b";
}
function captcha_check($answer, $key = 'captcha') {
    if (session_status() !== PHP_SESSION_ACTIVE) @session_start();
    $ok = isset($_SESSION[$key]) && trim((string)$answer) !== '' && (int)$answer === (int)$_SESSION[$key];
    unset($_SESSION[$key]);
    return $ok;
}

/** Per-session CSRF token (the same token is reused for the life of the session so multiple tabs keep working). */
function csrf_token($key = 'csrf') {
    if (session_status() !== PHP_SESSION_ACTIVE) @session_start();
    if (empty($_SESSION[$key]) || !is_string($_SESSION[$key])) {
        $_SESSION[$key] = bin2hex(random_bytes(16));
    }
    return $_SESSION[$key];
}
function csrf_check($token, $key = 'csrf') {
    if (session_status() !== PHP_SESSION_ACTIVE) @session_start();
    return isset($_SESSION[$key]) && is_string($token) && $token !== '' && hash_equals($_SESSION[$key], $token);
}

/* ------------------------------------------------------------------------------------------------
 * Speed (Nov 2026): WebP + responsive images without touching the page markup.
 * header.php starts an output buffer with perf_image_filter(). Every local <img> whose .webp copy
 * exists is wrapped in <picture class="wp"> (css/perf.css sets display:contents, so layout is unchanged):
 *   - <source type="image/webp"> with the .webp copy (plus -480w/-800w/... copies when the <img> has a
 *     sizes="" attribute; the <img> then also gets a JPEG srcset of the same widths)
 *   - Bootstrap-hidden images (hidden-xs, or hidden-sm+md+lg) get a 1x1 placeholder <source> for the
 *     screen sizes where they are hidden, so phones no longer download the 1920px desktop banners.
 * Add data-nopic to an <img> to leave it alone. Regenerate images with tmp/mkimages.py (see CHANGES.md §12).
 * ---------------------------------------------------------------------------------------------- */
function perf_image_filter($html) {
    return preg_replace_callback('#<!--.*?-->|<picture\b.*?</picture>|<script\b.*?</script>|<noscript\b.*?</noscript>|<img\b[^>]*>#is', 'perf_picture_tag', $html);
}

function perf_picture_tag($m) {
    $tag = $m[0];
    if (strncasecmp($tag, '<img', 4) !== 0 || stripos($tag, 'data-nopic') !== false) return $tag;
    if (!preg_match('#\ssrc="([^"]+)"#i', $tag, $s)) return $tag;
    $src = $s[1];
    if (preg_match('#^(https?:|data:|//)#i', $src) || !preg_match('#^(.*)\.(jpe?g|png)$#i', $src, $p)) return $tag;
    $base = $p[1];
    $rel  = ltrim((R !== '/' && strpos($src, R) === 0) ? substr($src, strlen(R)) : $src, '/');
    $root = dirname(__DIR__) . '/';
    $relBase = substr($rel, 0, -strlen($p[2]) - 1);
    if (!is_file($root . $rel)) return $tag;

    $sources = '';
    $class = preg_match('#\sclass="([^"]*)"#i', $tag, $c) ? ' ' . $c[1] . ' ' : '';
    $blank = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
    if (strpos($class, ' hidden-xs ') !== false && strpos($class, ' hidden-sm ') === false) {
        $sources .= '<source media="(max-width: 767px)" srcset="' . $blank . '">';
    } elseif (strpos($class, ' hidden-sm ') !== false && strpos($class, ' hidden-md ') !== false && strpos($class, ' hidden-lg ') !== false && strpos($class, ' hidden-xs ') === false) {
        $sources .= '<source media="(min-width: 768px)" srcset="' . $blank . '">';
    }

    if (is_file($root . $relBase . '.webp')) {
        $sizes = preg_match('#\ssizes="([^"]+)"#i', $tag, $z) ? $z[1] : '';
        $widths = [];
        if ($sizes !== '') {
            foreach (glob($root . $relBase . '-*w.webp') ?: [] as $f) {
                if (preg_match('#-(\d+)w\.webp$#', $f, $w)) $widths[] = (int)$w[1];
            }
            sort($widths);
        }
        if ($widths) {
            $dim = @getimagesize($root . $rel);
            $full = $dim ? $dim[0] : 0;
            $webp = []; $jpg = [];
            foreach ($widths as $w) {
                $webp[] = $base . '-' . $w . 'w.webp ' . $w . 'w';
                if (is_file($root . $relBase . '-' . $w . 'w.jpg')) $jpg[] = $base . '-' . $w . 'w.jpg ' . $w . 'w';
            }
            if ($full) { $webp[] = $base . '.webp ' . $full . 'w'; $jpg[] = $src . ' ' . $full . 'w'; }
            $sources .= '<source type="image/webp" srcset="' . implode(', ', $webp) . '" sizes="' . $sizes . '">';
            if ($full && stripos($tag, ' srcset=') === false) {
                $tag = preg_replace('#\ssrc="#i', ' srcset="' . implode(', ', $jpg) . '" src="', $tag, 1);
            }
            // keep the original image's exact proportions whichever width is picked (the smaller copies can be
            // a fraction of a pixel off after rounding, which would nudge the page by 1px)
            if ($dim) {
                $ar = 'aspect-ratio:' . $dim[0] . '/' . $dim[1] . ';';
                $tag = preg_match('#\sstyle="#i', $tag) ? preg_replace('#\sstyle="#i', ' style="' . $ar, $tag, 1) : preg_replace('#^<img\b#i', '<img style="' . rtrim($ar, ';') . '"', $tag, 1);
            }
        } else {
            $sources .= '<source type="image/webp" srcset="' . $base . '.webp">';
        }
    }
    return $sources === '' ? $tag : '<picture class="wp">' . $sources . $tag . '</picture>';
}


/** Click-to-load YouTube facade. The player only loads when the visitor presses play. */
function youtube_facade($id, $title) {
    $id = (string)$id;
    $title = (string)$title;
    $src = 'images/videos/' . $id . '.jpg';
    $root = dirname(__DIR__) . '/';
    $w = 800;
    $h = 450;
    if (is_file($root . $src)) {
        $dim = @getimagesize($root . $src);
        if ($dim) {
            $w = (int)$dim[0];
            $h = (int)$dim[1];
        }
    }
    $watch = 'https://www.youtube.com/watch?v=' . rawurlencode($id);
    echo '<figure class="yt-card">';
    echo '<button type="button" class="yt-facade" data-id="' . e($id) . '" data-title="' . e($title) . '" aria-label="' . e('Play video: ' . $title) . '">';
    echo '<img src="' . e($src) . '" alt="' . e($title . ' – video preview') . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async">';
    echo '<span class="yt-play" aria-hidden="true"></span>';
    echo '</button>';
    echo '<figcaption>' . e($title) . '</figcaption>';
    echo '<noscript><a href="' . e($watch) . '">Watch ' . e($title) . ' on YouTube</a></noscript>';
    echo '</figure>';
}

/**
 * VideoObject JSON-LD. $videos items: id, title, uploadDate (ISO 8601), optional duration (ISO 8601).
 * Only call when those fields were retrieved from the channel (RSS / oEmbed / yt-dlp).
 */
function video_schema(array $videos) {
    $items = [];
    foreach ($videos as $v) {
        $id = $v['id'];
        $obj = [
            '@type' => 'VideoObject',
            'name' => $v['title'],
            'thumbnailUrl' => url('images/videos/' . $id . '.jpg'),
            'uploadDate' => $v['uploadDate'],
            'contentUrl' => 'https://www.youtube.com/watch?v=' . $id,
            'embedUrl' => 'https://www.youtube-nocookie.com/embed/' . $id,
            'description' => $v['description'] ?? ('Video from the Briti Yoga YouTube channel: ' . $v['title'] . '.'),
        ];
        if (!empty($v['duration'])) $obj['duration'] = $v['duration'];
        $items[] = $obj;
    }
    if (!$items) return;
    json_ld(['@context' => 'https://schema.org', '@graph' => $items]);
}
