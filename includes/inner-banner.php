<?php
/**
 * Shared top banner for inner pages (replaces the baked-in images-new/banner-inner.jpg).
 * Wording and the centre figure (images-new/banner-figure.*, cut from the original banner) are unchanged;
 * only the background and layout are new. Styles: css/theme.css → "inner-page banner".
 */
?>
    <section class="banner_area inner-banner" aria-label="Briti Yoga – Strength, Healing and Harmony health">
        <div class="container">
            <div class="inner-banner-grid">
                <div class="ib-text">
                    <p class="ib-brand">BRITI YOGA</p>
                    <p class="ib-tagline">Reaching one’s goals ,<br> freedom &amp; enlightenment</p>
                    <p class="ib-sub">Strength + Healing&nbsp; + Harmony health</p>
                </div>
                <div class="ib-figure">
                    <picture>
                        <source srcset="<?= R ?>images-new/banner-figure.webp" type="image/webp">
                        <img src="<?= R ?>images-new/banner-figure.png" width="415" height="384" alt="Meditating figure with the Briti Yoga chakra and kundalini symbols" fetchpriority="high" decoding="async">
                    </picture>
                </div>
                <ul class="ib-legend">
                    <li><span class="ib-mark ib-mark-green" aria-hidden="true"></span><span>Good health/<span lang="sa">स्वास्थ्यम्</span></span></li>
                    <li><span class="ib-mark ib-mark-blue" aria-hidden="true"></span><span>Healing/<span lang="hi">रोपण</span></span></li>
                    <li><span class="ib-mark ib-mark-red" aria-hidden="true"></span><span>Strength/<span lang="sa">वीर्य</span></span></li>
                </ul>
            </div>
        </div>
    </section>
