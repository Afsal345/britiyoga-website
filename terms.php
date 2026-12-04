<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Terms & Conditions | ' . SITE_NAME;
$pageDesc  = 'Terms and conditions for using the Briti Yoga website and booking yoga classes, therapy, meditation and wellness sessions.';
$canonical = 'terms.php';
$breadcrumbs = [['Terms & Conditions', 'terms.php']];
$legalH1 = 'Terms & Conditions';
$legalUpdated = '14 November 2026';
$email = e(EMAIL);
$legalBody = <<<HTML
<p>These terms apply to your use of this website and to classes and sessions booked with Briti Yoga. Please read them carefully. Specific arrangements for your sessions (such as fees, scheduling and cancellations) will be confirmed with you directly when you book.</p>
<h2>Use of this website</h2>
<p>The content on this website is provided for general information only. You may view and share it for personal, non-commercial purposes. Text, photographs and videos may not be copied or reused commercially without our permission.</p>
<h2>Health and participation</h2>
<ul>
<li>Please consult your doctor before starting yoga or any new exercise programme, especially if you are pregnant, have a medical condition, an injury or take medication.</li>
<li>Tell your teacher about any health condition, injury or pregnancy before each session, and about any changes.</li>
<li>Practise within your own limits and stop if you feel pain, dizziness or discomfort.</li>
<li>Yoga, Ayurvedic yoga, meditation and healing are complementary practices and are not a substitute for medical diagnosis or treatment.</li>
</ul>
<h2>Bookings, payments and cancellations</h2>
<p>Fees, payment methods, package validity and the cancellation or rescheduling notice required will be agreed with you when you book. Please contact us as early as possible if you need to change a session.</p>
<h2>Sessions at your home or workplace</h2>
<p>For sessions held at your premises, please provide a safe, clear and suitable space for practice.</p>
<h2>Online sessions</h2>
<p>For online sessions, please make sure you have a stable internet connection, enough space to move safely and that you practise in a safe environment.</p>
<h2>Photographs and recordings</h2>
<p>We will not publish photographs or recordings in which you can be identified without your permission.</p>
<h2>Links to other websites</h2>
<p>This website links to third-party websites (for example social media). We are not responsible for their content or privacy practices.</p>
<h2>Changes to these terms</h2>
<p>We may update these terms from time to time. The latest version will always be available on this page.</p>
<h2>Contact</h2>
<p>Questions about these terms? Email <a href="mailto:{$email}">{$email}</a>.</p>
HTML;
include __DIR__ . '/includes/legal-layout.php';
