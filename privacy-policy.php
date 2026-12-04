<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Privacy Policy | ' . SITE_NAME;
$pageDesc  = 'How Briti Yoga collects, uses and protects the personal information you share through our website, contact form and newsletter.';
$canonical = 'privacy-policy.php';
$breadcrumbs = [['Privacy Policy', 'privacy-policy.php']];
$legalH1 = 'Privacy Policy';
$legalUpdated = '14 November 2026';
$email = e(EMAIL);
$legalBody = <<<HTML
<p>This Privacy Policy explains how Briti Yoga ("we", "us") handles personal information collected through this website. By using the website you agree to the practices described here.</p>
<h2>Information we collect</h2>
<ul>
<li><strong>Information you give us:</strong> when you use our contact form, subscribe to our newsletter, or contact us by phone, email or WhatsApp, we receive the details you choose to share – for example your name, email address, phone number and message.</li>
<li><strong>Health information you choose to share:</strong> to plan safe sessions we may ask about relevant health conditions, injuries or pregnancy. Please only share what you are comfortable sharing; it is used solely to plan your sessions.</li>
<li><strong>Technical information:</strong> like most websites, our hosting provider may record basic technical data such as IP address, browser type and pages visited. If we enable website analytics (such as Google Analytics), it collects anonymous usage statistics using cookies.</li>
</ul>
<h2>How we use your information</h2>
<ul>
<li>To reply to your enquiries and arrange classes or consultations.</li>
<li>To send newsletter updates you have asked for (you can unsubscribe at any time).</li>
<li>To plan sessions that suit your needs.</li>
<li>To understand how the website is used so we can improve it.</li>
</ul>
<p>We do not sell or rent your personal information.</p>
<h2>Sharing your information</h2>
<p>We only share information with service providers that help us run the website and communicate with you (for example our web host and email provider), or where required by law.</p>
<h2>Cookies</h2>
<p>The website itself uses only cookies that are needed for it to work. Third-party services embedded in the site, such as YouTube videos (which only load when you choose to play them) or analytics tools, may set their own cookies. You can control cookies through your browser settings.</p>
<h2>How long we keep information</h2>
<p>We keep enquiry and student information only for as long as needed to provide our services and for reasonable record-keeping, after which it is deleted.</p>
<h2>Your choices</h2>
<p>You can ask us to access, correct or delete the personal information we hold about you, or to stop sending you newsletters, by emailing <a href="mailto:{$email}">{$email}</a>.</p>
<h2>Security</h2>
<p>We take reasonable steps to protect your information. However, no method of transmission over the internet is completely secure.</p>
<h2>Changes to this policy</h2>
<p>We may update this policy from time to time. The latest version will always be available on this page.</p>
<h2>Contact</h2>
<p>Questions about this policy? Email <a href="mailto:{$email}">{$email}</a>.</p>
HTML;
include __DIR__ . '/includes/legal-layout.php';
