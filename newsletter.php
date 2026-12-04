<?php
/* Newsletter sign-up handler: validates the email, blocks bots (honeypot + timing) and emails the sign-up to EMAIL. */
require_once __DIR__ . '/includes/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$status = 'error';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email   = trim((string)($_POST['email'] ?? ''));
    $honey   = trim((string)($_POST['website'] ?? ''));      // hidden field – real people leave it empty
    $started = (int)($_POST['ts'] ?? 0);
    $tooFast = $started > 0 && (time() - $started) < 3;      // bots submit instantly

    if ($honey !== '' || $tooFast) {
        $status = 'ok';                                      // pretend success, send nothing
    } elseif (!csrf_check($_POST['csrf'] ?? '', 'newsletter_csrf')) {
        $status = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
        $status = 'invalid';
        $_SESSION['nl_email'] = mb_substr($email, 0, 254);
    } else {
        $safe = e($email);
        $body = '<html><body style="font-family:Arial,sans-serif">'
              . '<p><strong>New newsletter sign-up</strong></p>'
              . '<p>Email: ' . $safe . '<br>Date: ' . e(date('j M Y, H:i')) . '<br>Page: ' . e($_SERVER['HTTP_REFERER'] ?? '') . '</p>'
              . '</body></html>';
        $status = send_site_mail('Newsletter sign-up: ' . $email, $body, $email) ? 'ok' : 'error';
    }
}

// Back to the page the visitor came from (same site only), with a status flag
$back = R . 'index.php';
$ref  = $_SERVER['HTTP_REFERER'] ?? '';
$host = preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? '');
if ($ref && strcasecmp((string)parse_url($ref, PHP_URL_HOST), $host) === 0) {
    $back = strtok(preg_replace('/#.*/', '', $ref), '?');
    $back = parse_url($back, PHP_URL_PATH) ?: $back;
}
header('Location: ' . $back . '?newsletter=' . $status . '#newsletter', true, 303);
exit;
