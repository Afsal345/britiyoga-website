<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Disclaimer | ' . SITE_NAME;
$pageDesc  = 'Health and content disclaimer for the Briti Yoga website, blog, yoga classes, Ayurvedic yoga, meditation and healing sessions.';
$canonical = 'disclaimer.php';
$breadcrumbs = [['Disclaimer', 'disclaimer.php']];
$legalH1 = 'Disclaimer';
$legalUpdated = '14 November 2026';
$email = e(EMAIL);
$legalBody = <<<HTML
<h2>Not medical advice</h2>
<p>The information on this website – including pages about yoga, yoga therapy, Ayurvedic yoga, meditation, pranic healing and sound healing, and all blog articles – is for general educational purposes only. It is not medical advice and is not intended to diagnose, treat, cure or prevent any disease.</p>
<p>Yoga, Ayurvedic yoga and healing are not a replacement for medical care but one of the tools that can support a healthy life. Always seek the advice of your doctor or another qualified health professional with any questions you have about a medical condition, and before starting any exercise, breathing, dietary or lifestyle programme. Never disregard professional medical advice or delay seeking it because of something you have read on this website.</p>
<h2>Practise at your own pace</h2>
<p>Every body is different. Practise within your own limits and stop if you feel pain, dizziness, shortness of breath or discomfort. If you follow any practice described on this website without the supervision of a teacher, you do so at your own risk.</p>
<h2>Individual results vary</h2>
<p>Any experiences or benefits described on this website are general or personal and are not a guarantee of results. Outcomes depend on many individual factors.</p>
<h2>Accuracy of information</h2>
<p>We aim to keep the information on this website accurate and up to date, but we make no guarantees about its completeness or accuracy and may change it at any time.</p>
<h2>External links</h2>
<p>Links to other websites are provided for convenience. We are not responsible for the content of external websites.</p>
<h2>Contact</h2>
<p>If you have any questions about this disclaimer, email <a href="mailto:{$email}">{$email}</a>.</p>
HTML;
include __DIR__ . '/includes/legal-layout.php';
