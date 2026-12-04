<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Briti Yoga – Yoga Classes in ' . areas_text();
$pageDesc  = 'Call or WhatsApp ' . PHONE_DISPLAY . ' or email ' . EMAIL . ' to book a demo, private, group or corporate yoga class in ' . areas_text() . ', UAE.';
$canonical = 'contact.php';
$activeNav = 'contact';
$breadcrumbs = [['Contact', 'contact.php']];
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
include('header.php'); ?>
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>

    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-sm-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;" >
                    <!-- page title -->
                    <span class="page-eyebrow">Contact</span>
                    <h1>Contact Briti Yoga – Book a Class in <?= e(areas_text()) ?></h1>
                    <?= breadcrumb_html([['Contact', 'contact.php']]) ?>
                    <!-- end page title -->
                </div>
                
            </div>
        </div>
    </section>




<?php
// ---------- Contact form handling (server-side validation, session captcha, honeypot, correct mail headers) ----------
$errors = [];
$sent = false;
$mailSent = false;
$waUrl = '';
$old = ['name' => '', 'email' => '', 'phone' => '', 'subject' => '', 'message' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $v) {
        $val = trim((string)($_POST[$k] ?? ''));
        if ($k !== 'message') $val = trim(preg_replace('/[\r\n]+/', ' ', $val));
        $old[$k] = $val;
    }
    $honey = trim((string)($_POST['website'] ?? ''));   // hidden field, bots fill it in
    if ($honey !== '') {
        $sent = true;                                       // silently ignore spam bots (no WhatsApp handoff)
    } else {
        if (!csrf_check($_POST['csrf'] ?? '', 'contact_csrf')) $errors['csrf'] = 'Your session expired. Please try again.';
        if ($old['name'] === '' || mb_strlen($old['name']) > 100)   $errors['name'] = 'Please enter your name.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))         $errors['email'] = 'Please enter a valid email address.';
        if ($old['phone'] !== '' && !preg_match('/^[0-9 +()\-]{6,20}$/', $old['phone'])) $errors['phone'] = 'Please enter a valid phone number.';
        if ($old['subject'] === '' || mb_strlen($old['subject']) > 150) $errors['subject'] = 'Please enter a subject.';
        if ($old['message'] === '' || mb_strlen($old['message']) > 5000) $errors['message'] = 'Please enter your message.';
        if (!captcha_check($_POST['captcha'] ?? '', 'contact_captcha')) $errors['captcha'] = 'The answer to the sum was not correct. Please try again.';

        if (!$errors) {
            $rows = [
                'Name'    => e($old['name']),
                'Email'   => e($old['email']),
                'Phone'   => e($old['phone']),
                'Subject' => e($old['subject']),
            ];
            $html = '<html><body style="font-family:Arial,sans-serif"><table style="width:100%;max-width:640px;border-collapse:collapse" border="1" cellpadding="10">';
            foreach ($rows as $label => $val) {
                $html .= '<tr><td style="width:120px"><strong>' . $label . '</strong></td><td>' . $val . '</td></tr>';
            }
            $html .= '<tr><td colspan="2"><strong>Message</strong><br>' . nl2br(e($old['message'])) . '</td></tr></table></body></html>';
            $mailSent = send_site_mail('New enquiry from ' . $old['name'] . ' – ' . $old['subject'], $html, $old['email'], $old['name']);
            // Email is the backup for Brinda; the visitor is sent on to WhatsApp even if mail() fails on this host.
            $sent = true;
            $waUrl = enquiry_whatsapp_url($old);
        }
    }
}
$fe = function ($k) use ($errors) { return isset($errors[$k]) ? '<span class="error" id="' . $k . '-error">' . e($errors[$k]) . '</span>' : ''; };
?>
    <section id="contact-form" class="wow fadeIn animated" style="visibility: visible; animation-name: fadeIn;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-4">
                    <h2 class="text-med text-uppercase letter-spacing-1 black-text font-weight-600">Contact Info</h2>
                        <div class="wide-separator-line bg-mid-gray no-margin-lr"></div>
                        <p class="black-text no-margin-bottom"><strong>Mob.</strong> <a href="tel:<?= e(PHONE) ?>"><?= e(PHONE_DISPLAY) ?></a></p><br>
                        <p class="black-text"><strong>WhatsApp.</strong> <a href="<?= e(whatsapp_url('Hi Briti Yoga, I would like to book a class.')) ?>" target="_blank" rel="noopener">Chat with us</a></p>
                        <p class="black-text"><strong>Email.</strong> <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a></p>
                        <p class="black-text"><strong>Location.</strong> <?= e(location_line()) ?></p>
                        <p class="black-text"><strong>Web.</strong> <a href="<?= e(url()) ?>">www.britiyoga.com</a></p>

                        <div class="">
                            <div class="left-location ">
                                <span class="sc-icon  padding-two" style="border-radius: 50px; padding-left:0px;"><a href="<?= e(SOCIAL['instagram']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on Instagram"><i class="fa fa-instagram black-text" aria-hidden="true"></i></a></span>
                                <span class="sc-icon  padding-two" style="border-radius: 50px;"><a href="<?= e(SOCIAL['facebook']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on Facebook"><i class="fa fa-facebook black-text" aria-hidden="true"></i></a></span>
                                <span class="sc-icon  padding-two" style="border-radius: 50px;"><a href="<?= e(SOCIAL['youtube']) ?>" target="_blank" rel="noopener" aria-label="Briti Yoga on YouTube"><i class="fa fa-youtube black-text" aria-hidden="true"></i></a></span>
                                <span class="sc-icon  padding-two" style="border-radius: 50px;"><a href="<?= e(SOCIAL['twitter']) ?>" target="_blank" rel="noopener" aria-label="Brinda Tamilarasan on X (Twitter)"><i class="fa fa-twitter black-text" aria-hidden="true"></i></a></span>
                            </div>
                        </div>
                </div>
                 <div class="col-md-8 col-sm-8">
                    <h2 class="text-med text-uppercase letter-spacing-1 black-text font-weight-600">Enquire Now</h2>
<?php if ($sent): ?>
<?php if ($waUrl && !$mailSent): ?>
                    <p class="form-msg err" role="status">Thanks, <?= e($old['name']) ?>! We couldn't send your message by email just now, but you can reach Brinda straight away on WhatsApp.</p>
<?php else: ?>
                    <p class="form-msg ok" role="status">Thank you! Your message has been sent. Brinda will get back to you soon.<?= $waUrl ? ' Continue on WhatsApp for a faster reply.' : '' ?></p>
<?php endif; ?>
<?php if ($waUrl): ?>
                    <p class="form-wa-wrap">
                        <a class="form-wa-btn" id="form-wa-continue" href="<?= e($waUrl) ?>">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zm-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982 1-3.648-.235-.374A9.86 9.86 0 0 1 2.11 12.03C2.118 6.58 6.56 2.14 12.015 2.14c2.624.002 5.09 1.025 6.947 2.885a9.76 9.76 0 0 1 2.888 6.954c-.003 5.45-4.445 9.89-9.799 9.89m8.313-18.204A11.82 11.82 0 0 0 12.017.001C5.453.002.057 5.397.05 12.03a11.82 11.82 0 0 0 1.582 5.945L.057 24l6.174-1.62a11.88 11.88 0 0 0 5.78 1.47h.005c6.563 0 11.96-5.395 11.965-12.027a11.82 11.82 0 0 0-3.49-8.41z"/></svg>
                            Continue on WhatsApp
                        </a>
                    </p>
                    <script>
                    (function () {
                        var url = <?= json_encode($waUrl, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
                        if (url) setTimeout(function () { window.location.href = url; }, 1000);
                    })();
                    </script>
<?php endif; ?>
<?php else: ?>
<?php if ($errors): ?>
                    <p class="form-msg err" role="alert"><?= isset($errors['csrf']) ? e($errors['csrf']) : 'Please check the highlighted fields and try again.' ?></p>
<?php endif; ?>
                    <form class="shake" role="form" method="post" action="contact.php#contact-form" id="contactForm" name="contact-form">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token('contact_csrf')) ?>">
                        <div class="form-group label-floating">
                            <label class="sr-only" for="name">Name</label>
                            <input class="form-control" id="name" type="text" placeholder="Name" name="name" autocomplete="name" maxlength="100" required value="<?= e($old['name']) ?>" />
                            <?= $fe('name') ?>
                        </div>
                        <div class="form-group label-floating">
                            <label class="sr-only" for="email">Email</label>
                            <input class="form-control" id="email" type="email" placeholder="Email ID" name="email" autocomplete="email" maxlength="254" required value="<?= e($old['email']) ?>" />
                            <?= $fe('email') ?>
                        </div>
                        <div class="form-group label-floating">
                            <label class="sr-only" for="phone">Phone (optional)</label>
                            <input class="form-control" id="phone" type="tel" placeholder="Phone / WhatsApp (optional)" name="phone" autocomplete="tel" maxlength="20" value="<?= e($old['phone']) ?>" />
                            <?= $fe('phone') ?>
                        </div>
                        <div class="form-group label-floating">
                            <label class="sr-only" for="subject">Subject</label>
                            <input class="form-control" id="subject" type="text" placeholder="Subject (e.g. demo class, private yoga, corporate yoga)" name="subject" maxlength="150" required value="<?= e($old['subject']) ?>" />
                            <?= $fe('subject') ?>
                        </div>
                        <div class="form-group label-floating">
                            <label class="sr-only" for="message">Message</label>
                            <textarea class="form-control" rows="4" id="message" placeholder="Message – tell us your goals, preferred times and area (e.g. <?= e(areas_text(' or ')) ?>)" name="message" maxlength="5000" required><?= e($old['message']) ?></textarea>
                            <?= $fe('message') ?>
                        </div>
                        <div class="hp-field" aria-hidden="true"><label for="website">Leave this field empty</label><input type="text" id="website" name="website" tabindex="-1" autocomplete="off"></div>
                        <div class="form-group label-floating">
                            <label for="captcha" class="control-label">Spam check: what is <?= e(captcha_new('contact_captcha')) ?>?<span class="error">*</span></label>
                            <div class="for-capcha"><input class="form-control" id="captcha" type="text" inputmode="numeric" name="captcha" required autocomplete="off" style="max-width:120px"/></div>
                            <?= $fe('captcha') ?>
                        </div>
                        <div class="form-submit mt-3">
                            <button class="btn btn-small margin-one" type="submit">SUBMIT &nbsp;<i class="fa fa-long-arrow-right" aria-hidden="true"></i></button>
                        </div>
                        <p class="text-extra-small grey-text">We use your details only to reply to your enquiry. See our <a href="privacy-policy.php">Privacy Policy</a>.</p>
                    </form>
<?php endif; ?>
                </div>
            </div>

            <div class="row" style="margin-top:40px;">
                <div class="col-md-12">
                    <h2 class="text-med text-uppercase letter-spacing-1 black-text font-weight-600">Yoga Classes Across <?= e(areas_text()) ?></h2>
                    <div class="wide-separator-line bg-mid-gray no-margin-lr"></div>
                    <p class="text-justify wel-pera">Briti Yoga is an independent practice led by <?= e(TEACHER_NAME) ?>. Classes are offered across <?= e(areas_text()) ?> – in the comfort of your home, at your workplace, in your community or online – so you can practise wherever suits you best.</p>
                    <h3 class="find-out find-out-h3">How to book</h3>
                    <ol class="wel-pera">
                        <li><strong>Get in touch</strong> by phone, WhatsApp, email or the form above. Tell us a little about your goals, any health conditions and the times that suit you.</li>
                        <li><strong>Start with a demo class</strong>, where Brinda assesses your flexibility, strength and goals and introduces the basics.</li>
                        <li><strong>Choose your format</strong> – one-on-one, group, corporate, therapeutic, or a customized program – and agree a schedule that fits your week.</li>
                    </ol>
                    <h3 class="find-out find-out-h3">What we can help with</h3>
                    <p class="text-justify wel-pera">
                        <a href="yoga.php">Kaya, Vinyasa and Kriya yoga</a> for beginners to advanced students,
                        <a href="therapy.php">therapeutic yoga and healing</a>, <a href="ayurvedic.php">Ayurvedic yoga</a>,
                        <a href="meditation.php">meditation and pranayama</a>, <a href="classes.php">group and corporate classes</a>
                        and <a href="customized.php">customized programs</a> for individuals, teams and organisations.
                        Have a question first? Our <a href="faq.php">FAQ page</a> covers what to wear, when to eat and how to prepare.
                    </p>
                    <p class="text-justify wel-pera"><b>PLEASE NOTE:</b> please consult a doctor before taking these classes. Yoga, Ayurvedic Yoga and Healing are not a replacement but one of the tools to lead a healthy life.</p>
<?php if (GOOGLE_MAPS_EMBED !== ''): ?>
                    <div class="yt-embed" style="margin-top:20px;"><iframe src="<?= e(GOOGLE_MAPS_EMBED) ?>" title="Briti Yoga location on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
<?php endif; ?>
                    <!-- Google Maps: paste the "Embed a map" src URL into GOOGLE_MAPS_EMBED in includes/config.php to show the map here.
                         (The old template map pointing to Patna, India has been removed.) -->
                </div>
            </div>
        </div>
    </section>

    <?php include('footer.php'); ?>
    <style>
  .error { color: red !important; display: block; font-size: 13px; }
  .for-capcha { font-size: 18px; margin-bottom: 10px; font-weight: 600; }
  #contact-form ol.wel-pera li { margin-bottom: 8px; }
</style>
</body>

</html>
