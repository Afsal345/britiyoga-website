<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Gallery – Yoga Sessions & Events in ' . CITY . ' | Briti Yoga';
$pageDesc  = 'Photos from Briti Yoga classes, workshops, corporate sessions and International Yoga Day events with ' . TEACHER_NAME . ' in ' . areas_text() . ', UAE.';
$canonical = 'gallery.php';
$activeNav = 'gallery';
$breadcrumbs = [['Gallery', 'gallery.php']];
$useLightbox = true;
$galleryVideos = [
    ['id' => 'nGH2IfKzXOc', 'title' => 'Gift your child the gift of yoga on International Yoga Day 2023 @ Pearls Bhavan school ,Alain , UAE.', 'uploadDate' => '2023-06-26T15:40:00+00:00', 'duration' => 'PT1M46S'],
    ['id' => 'gb0iIdd8IuM', 'title' => 'Brinda Tamilarasan Interview', 'uploadDate' => '2020-09-30T13:48:37+00:00', 'duration' => 'PT49M39S'],
];
ob_start();
video_schema($galleryVideos);
$extraHead = ob_get_clean();
include('header.php'); ?>
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>
<section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                <!-- page title -->
                <span class="page-eyebrow">Our Gallery</span>
                    <h1>Gallery – Yoga Classes &amp; Events in <?= e(areas_text()) ?></h1>
                    <?= breadcrumb_html([['Gallery', 'gallery.php']]) ?>
                <!-- end page title -->
            </div>
            <!-- <div class="col-md-6 col-sm-6 col-xs-6 breadcrumb text-uppercase wow fadeInUp  animated" data-wow-duration="600ms" style="visibility: visible; animation-duration: 600ms; animation-name: fadeInUp;">
                
                <ul>
                    <li><a href="#">Home</a></li>
                    <li>About Company</li>
                </ul>
                
            </div> -->
        </div>
    </div>
</section>

    


    <section class="welcome-area" style="padding-bottom:20px;">
        <div class="container">
            <div class="welcm-text-strip"><h2 class="title">Moments from Briti Yoga</h2>
            <p class="text-justify wel-pera">A glimpse of life at Briti Yoga – one-on-one sessions, group classes, corporate and school sessions, community events and International Yoga Day celebrations across <?= e(areas_text()) ?>. Every photo reflects what Briti Yoga is about: practising with awareness, at your own pace, in a supportive community.</p>
            <p class="text-justify wel-pera">Yoga can be practised almost anywhere – a quiet corner at home, an office meeting room, a garden or a seafront at sunrise. Whether you are looking for <a href="classes.php">private or group classes</a>, <a href="therapy.php">therapeutic yoga</a>, <a href="meditation.php">meditation</a> or a <a href="customized.php">customized program</a> for your team, <a href="contact.php">get in touch</a> to book a demo class. Click any photo to view it larger.</p>
            <p class="text-justify wel-pera">Over the years Brinda has been invited to lead yoga for schools, clubs, hotels, community groups and organisations, including International Yoga Day sessions. If you would like a yoga session for your school, community or workplace event in <?= e(areas_text()) ?>, see our <a href="customized.php">customized programs</a> or read about <a href="<?= e(R . 'blog/corporate-yoga-workplace-wellness') ?>">corporate yoga</a>.</p>
            </div>
        </div>
    </section>

    <section class="wow fadeIn animated" style="visibility: visible; animation-name: fadeIn;">
        <div class="container">
            <div class="row lightbox-gallery">
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/international-day-of-yoga-2026-stage-brinda-tamilarasan.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="1600" height="1200" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/international-day-of-yoga-2026-stage-brinda-tamilarasan.jpg" alt="Brinda Tamilarasan on stage at International Day of Yoga 2026 in Abu Dhabi, “Yoga for Healthy Ageing”, with a gong and singing bowls in front" class="project-img-gallery" style="object-position: center 55%;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/international-day-of-yoga-2026-brinda-speaking.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="900" height="1600" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/international-day-of-yoga-2026-brinda-speaking.jpg" alt="Brinda Tamilarasan speaking at the International Day of Yoga 2026 event in Abu Dhabi" class="project-img-gallery" style="object-position: center 30%;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/outdoor-community-yoga-seaside-promenade.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="1200" height="1600" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/outdoor-community-yoga-seaside-promenade.jpg" alt="Large community yoga session on mats along a seaside promenade in Abu Dhabi" class="project-img-gallery" style="object-position: center 100%;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/outdoor-group-relaxation-yoga-by-the-sea.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="900" height="1600" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/outdoor-group-relaxation-yoga-by-the-sea.jpg" alt="Outdoor group yoga relaxation by the sea in Abu Dhabi led by Brinda Tamilarasan" class="project-img-gallery" style="object-position: center 45%;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/yoga-class-triangle-pose-studio.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="960" height="575" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/yoga-class-triangle-pose-studio.jpg" alt="Yoga class in triangle pose (Trikonasana) at a Briti Yoga studio session in Abu Dhabi" class="project-img-gallery" style="object-position: center center;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/singing-bowls-yoga-mat-sound-healing.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="1200" height="1600" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/singing-bowls-yoga-mat-sound-healing.jpg" alt="Yoga mat, purple blocks and Tibetan singing bowls on a wooden deck for sound healing" class="project-img-gallery" style="object-position: center 100%;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/spiral-painting-soul-mind-body.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="900" height="1600" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/spiral-painting-soul-mind-body.jpg" alt="Colourful spiral painting used in Brinda Tamilarasan’s Soul Mind Body yoga teaching" class="project-img-gallery" style="object-position: center 78%;">
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn; ">
                    <!-- photo item -->
                    <a href="images/gallery/1.jpeg" class="gallery-img">
                        
                        <img loading="lazy" decoding="async" width="1280" height="720" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/1.jpeg" alt="Indoor group yoga class with students seated on mats" class="project-img-gallery">
                    
                    <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/2.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="768" height="1024" src="images/gallery/2.jpg" alt="Brinda Tamilarasan holding a certificate of appreciation" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/3.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="854" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/3.jpg" alt="Briti Yoga workshop participants with certificates" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/4.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="918" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/4.jpeg" alt="Students practising a standing yoga stretch with arms raised" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding " style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/5.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="853" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/5.jpeg" alt="Yoga practitioner meditating on the grass in a park" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/6.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="921" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/6.jpeg" alt="Large outdoor International Yoga Day group session" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/7.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="962" height="962" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/7.jpeg" alt="Briti Yoga students smiling at a community yoga event" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/8.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="768" height="768" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/8.jpeg" alt="Group of participants after an outdoor yoga session" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/9.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1080" height="1080" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/9.jpeg" alt="Brinda Tamilarasan receiving a certificate of appreciation" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/10.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="720" height="363" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/10.jpeg" alt="Group yoga class with students on colourful mats" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/11.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="720" height="412" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/11.jpeg" alt="Woman in seated meditation on a yoga mat" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div><div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/12.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="788" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/12.jpeg" alt="Outdoor group yoga session seated on the grass" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/13.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="853" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/13.jpeg" alt="Corporate yoga event with participants on stage" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/14.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1280" height="853" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/14.jpeg" alt="Large group photo at a corporate yoga session" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/15.jpeg"  class="gallery-img"><img loading="lazy" decoding="async" width="1080" height="1080" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/15.jpeg" alt="Community yoga event group photo" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/16.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/16.jpg" alt="Singing bowls for sound healing on a yoga mat by the sea" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
              <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/17.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/17.jpg" alt="Yoga practitioner in a seated forward bend by the sea" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/18.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/18.jpg" alt="Yoga practitioner in a low lunge with a backbend by the sea" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/19.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/19.jpg" alt="Yoga practitioner in a kneeling pose with arms raised by the sea" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/20.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/20.jpg" alt="Yoga practitioner in a seated twist by the sea" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/21.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/21.jpg" alt="Yoga practitioner in a standing balance pose by the sea" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/22.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/22.jpg" alt="Brinda Tamilarasan honoured at a community event on stage" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated no-padding" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="images/gallery/23.jpg"  class="gallery-img"><img loading="lazy" decoding="async" width="900" height="601" sizes="(min-width: 768px) 450px, 100vw" src="images/gallery/23.jpg" alt="Newspaper feature about Briti Yoga and Brinda Tamilarasan" class="project-img-gallery">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
            </div>
        </div>
    </section>

    <section class="page-videos" aria-labelledby="gallery-watch-heading">
        <div class="container">
            <div class="text-center">
                <h2 id="gallery-watch-heading" class="title">Watch</h2>
                <p class="bl-pera text-center">Sessions, events and talks from the <a href="<?= e(SOCIAL['youtube']) ?>" target="_blank" rel="noopener">Briti Yoga YouTube channel</a>.</p>
            </div>
            <div class="video-grid video-grid-2">
                <?php foreach ($galleryVideos as $v) youtube_facade($v['id'], $v['title']); ?>
            </div>
        </div>
    </section>

    <!-- footer -->
  <?php include('footer.php'); ?>

</body>

</html>