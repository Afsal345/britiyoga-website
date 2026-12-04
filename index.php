<?php
require_once __DIR__ . '/includes/blog.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$pageTitle = 'Briti Yoga – Yoga Classes in ' . areas_text() . ', UAE';
$pageDesc  = 'Private & group yoga classes, yoga therapy, Ayurvedic yoga and meditation in ' . areas_text() . ' with certified teacher ' . TEACHER_NAME . '. Book a demo class.';
$canonical = '';
$activeNav = 'home';
$useHeroSlider = true;
$bodyClass = 'home'; // enables the home-only rules in css/theme.css
$homeVideos = [
    ['id' => 'cpomTelJeGg', 'title' => 'Practice and all is coming BRITI YOGA', 'uploadDate' => '2021-07-05T21:09:25+00:00', 'duration' => 'PT2M'],
    ['id' => 'EpviUPokbAw', 'title' => 'Asanas Practice with BRITI YOGA', 'uploadDate' => '2021-07-13T03:21:18+00:00', 'duration' => 'PT7M8S'],
    ['id' => 'O8Zk0Z9d9jw', 'title' => 'Introduction vedio for BRITI YOGA', 'uploadDate' => '2021-04-22T19:05:41+00:00', 'duration' => 'PT1M42S'],
    ['id' => 'R3_MoYne-7M', 'title' => '"Learn to Stretch don\'t Quit"- Yoga Asana after workout', 'uploadDate' => '2020-09-16T19:39:59+00:00', 'duration' => 'PT8M56S'],
];
ob_start();
video_schema($homeVideos);
$extraHead = ob_get_clean();
include('header.php'); ?>
    <section class="section-banner" >
        <div class="slider-container" id="caption-slide">
            <div class="slider">
                <div class="slide">
                    <img fetchpriority="high" style="width:100%" src="images-new/banner1.jpg" sizes="100vw" width="1920" height="900" class="img-responsive img-curve hidden-xs" alt="Yoga teacher in a seated backbend on a mat by the sea">
                    <img fetchpriority="high" style="width:100%" src="images-new/ban1.jpg" width="350" height="490" class="img-responsive img-curve hidden-lg hidden-md hidden-sm" alt="Yoga teacher in a seated backbend by the sea">
                    <div class="carousel-caption hidden-sm">
                        <p class="slide-quote">"Yoga is a light.<br>The better your practice,<br> the brighter your flame".</p>
                       <div class=""> <a class=" white-text contact-icon-banner" href="contact.php">Contact</a></div>
                      </div>
                </div>
                <div class="slide">
                    <img loading="lazy" decoding="async" style="width:100%" src="images-new/banner2.jpg" sizes="100vw" width="1920" height="900" class="img-responsive img-curve hidden-xs" alt="Woman meditating in a seated pose with a city skyline behind her">
                    <img loading="lazy" decoding="async" style="width:100%" src="images-new/ban2.jpg" width="349" height="490" class="img-responsive img-curve hidden-lg hidden-md hidden-sm" alt="Woman meditating with a city skyline in the background">
                    <div class="carousel-caption hidden-sm">
                        <p class="slide-quote">"Yoga is a mirror to look at <br> ourselves from within".</p>
                        <div class=""> <a class=" white-text contact-icon-banner" href="contact.php">Contact</a></div>
                        
                      </div>
                </div>
                <div class="slide">
                    <img loading="lazy" decoding="async" style="width:100%" src="images-new/banner3.jpg" sizes="100vw" width="1920" height="900" class="img-responsive img-curve hidden-xs" alt="Brinda Tamilarasan leading a group sound healing and meditation session">
                    <img loading="lazy" decoding="async" style="width:100%" src="images-new/ban3.jpg" width="350" height="490" class="img-responsive img-curve hidden-lg hidden-md hidden-sm" alt="Group sound healing and meditation session with Briti Yoga">
                    <div class="carousel-caption hidden-sm">
                        <p class="slide-quote">"The attitude of gratitude <br> is the highest Yoga."</p>
                        <div class=""> <a class=" white-text contact-icon-banner" href="contact.php">Contact</a></div>
                        
                      </div>
                </div>
                <!--<div class="slide">-->
                <!--    <img loading="lazy" decoding="async" style="width:100%" src="images-new/banner4.jpg" width="1920" height="900" class="img-responsive img-curve" alt="Yoga practitioner in an arm balance pose by the sea">-->
                <!--    <div class="carousel-caption hidden-sm">-->
                <!--        <h3>The attitude of gratitude<br> is the highest yoga</h3>-->
                <!--        <div class=""> <a class=" white-text contact-icon-banner" href="contact.html">Contact</a></div>-->
                <!--      </div>-->
                <!--</div>-->
                <!-- <div class="slide">
                    <img fetchpriority="high" style="width:100%" src="images-new/banner1.jpg" width="1920" height="900" class="img-responsive img-curve" alt="Yoga teacher in a seated backbend on a mat by the sea">
                </div>

                <div class="slide">
                    <img fetchpriority="high" style="width:100%" src="images-new/banner1.jpg" width="1920" height="900" class="img-responsive img-curve" alt="Yoga teacher in a seated backbend on a mat by the sea">
                </div> -->




            </div>

            <div class="switch" id="prev"><span></span></div>
            <div class="switch" id="next"><span></span></div>
        </div>

    </section>


    <!-- features section -->

    <!-- welcome -->
    <section class="welcome-area">
        <div class="container">
            <div class="welcome-second-strip">
                <div class="row">
                    
                    <!--col-md-6 col-lg-6 col-sm-12 col-xs-12-->
                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12 padding-left-right">
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12 no-padding">
                        <div class="welcm-text-strip">
                            <img loading="lazy" decoding="async" width="186" height="188" src="images-new/icons/welcome-icon.png" class="wel-icons" alt="Briti Yoga lotus icon">
                            <h1 class="home-h1">Yoga Classes, Yoga Therapy &amp; Meditation in <?= e(areas_text()) ?></h1>
                            <h2 class="title">Briti in Sanskrit <br> means "strength".</h2>

                            <p class="bl-pera text-small " style="color:#6b6b6b;"><b>Briti Yoga </b>is a holistic approach to form and fitness that supports and guides you towards mobility, clarity and strength to help you attain physical, emotional, and spiritual well-being. Led by <?= e(TEACHER_NAME) ?>, Briti Yoga offers private, group, corporate and therapeutic yoga, Ayurvedic yoga and meditation for students across <?= e(areas_text()) ?> – at home, at work or online.</p>
                            <p class="bl-pera text-small margin-six-bottom" style="color:#6b6b6b;">
                            <b> Briti </b> incorporates the timeless wisdom of Yoga with the vocabularies of traditional Indian Ayurveda, Oriental Healing and modern health care insights to empower you with tools that help you in the process of self-discovery and personal transformation.
                            </p>
                            <a class=" icon-btn btn-success contact-icon  padding-three padding-six margin-one" href="aboutus.php"> Read More <span class="sr-only">about Briti Yoga and Brinda Tamilarasan</span></a>
                        </div>
                        <!--welcm-text-strip-->
                    </div>
                    <div class="col-md-6 col-lg-6 col-sm-12 col-xs-12 no-padding hidden-sm">
                        <div class="welcm-img">
                            <img loading="lazy" decoding="async" style="width:100%" src="images-new/welcome-img.jpg" class="img-responsive" width="574" height="613" alt="Brinda Tamilarasan, founder of Briti Yoga, with hands in namaste">
                        </div>
                    </div>
                    </div>
                    <!--col-md-6 col-lg-6 col-sm-12 col-xs-12-->
                </div>
                <!--row-->
            </div>
            <!--welcome-second-strip-->
        </div>
        <!--container-->


        <div class="cp-shape layer-shape-style2">
            <div class="layer-shape-one"></div>
        </div>
    </section>
    
    <section class="clients-logo">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">

                    <div class=" text-center">

                        <h2 class="title-large testmnil-titl black-text">Ashtanga – The Eight Limbs of Yoga</h2>
                        <div class="clearfix"></div>
                       <p class="bl-pera  text-center grey-text text-extra-small">Patanjali’s eight limbs – the foundation of every Briti Yoga class, from ethics and posture to breath, focus and meditation.</p>
                    </div>
                </div>
                <!--col-md-12 col-lg-12 col-sm-12 col-xs-12-->
            </div>
            <!--row-->
            <div class="clearfix"></div>
            <br><br>

            <div class="row">
            </div>
            <div id="owl-demo-brand" class="owl-carousel owl-theme light-pagination timeline">
                <!-- timeline item #1 -->
                <div class="item">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="course-home-list">
                        <img loading="lazy" decoding="async" width="418" height="258" src="images/aspects/1.jpg" class="img-responsive" alt="Yamas – yoga practitioner in a standing balance on the beach">
                        <h3 class="aspect-title">Yamas</h3>
                        <p class="aspect-para">Yamas are ethical rules in Hinduism and can be thought of as moral imperatives . There are five yamas listed by Patanjali in Yoga Sutra</p>
                    </div>
                </div>
                </div>
                <div class="item">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="course-home-list">
                        <img loading="lazy" decoding="async" width="418" height="258" src="images/aspects/2.jpg" class="img-responsive" alt="Niyamas – woman meditating in a calm home space">
                        <h3 class="aspect-title">Niyamas</h3>
                        <p class="aspect-para">The second component of Patanjali's Yoga path is niyama, which includes virtuous habits and observances.</p>
                    
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="course-home-list">
                        <img loading="lazy" decoding="async" width="418" height="258" src="images/aspects/3.jpg" class="img-responsive" alt="Asana – yoga practitioner in a bridge-style pose">
                        <h3 class="aspect-title">Asana</h3>
                        <p class="aspect-para">Asana is a posture that one can hold for a period of time, staying relaxed, steady, comfortable and motionless.</p>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="course-home-list">
                        <img loading="lazy" decoding="async" width="418" height="258" src="images/aspects/5.jpg" class="img-responsive" alt="Pranayama – woman practising alternate nostril breathing outdoors">
                        <h3 class="aspect-title">Pranayama</h3>
                        <p class="aspect-para">Pranayama is the control of the breath, from the Sanskrit praṇa  and ayama (restraint).</p>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="course-home-list">
                        <img loading="lazy" decoding="async" style="width:100%" src="images/aspects/4.jpg" width="418" height="258" class="img-responsive" alt="Pratyahara – hands resting in a meditation mudra">
                        <h3 class="aspect-title">Pratyahara</h3>
                        <p class="aspect-para"> Pratyahara is drawing within one's awareness. It is a process of retracting the sensory experience from external objects.</p>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="course-home-list">
                        <img loading="lazy" decoding="async" style="width:100%" src="images/aspects/6.jpg" width="418" height="258" class="img-responsive" alt="Dharana – group practising seated yoga together">
                        <h3 class="aspect-title">Dharana</h3>
                        <p class="aspect-para">Dharana, as the sixth limb of yoga, is holding one's mind onto a particular inner state, subject or topic of one's mind.</p>
                    
                    </div>
                </div>
                </div>
                <div class="item">
                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                        <div class="course-home-list">
                            <img loading="lazy" decoding="async" style="width:100%" src="images/aspects/7.jpg" width="418" height="258" class="img-responsive" alt="Dhyana – woman meditating with eyes closed">
                            <h3 class="aspect-title">Dhyana</h3>
                            <p class="aspect-para">Dhyana is contemplating, reflecting on whatever Dharana has focused on.Dhyana is its contemplation.</p>
                        
                        </div>
                    </div>
                    </div>
                    <div class="item">
                        <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                            <div class="course-home-list">
                                <img loading="lazy" decoding="async" style="width:100%" src="images/aspects/8.jpg" width="418" height="258" class="img-responsive" alt="Samadhi – students resting in a seated forward bend">
                                <h3 class="aspect-title">Samadhi</h3>
                                <p class="aspect-para">Samadhi literally means "putting together, joining, combining with, union, harmonious whole, trance"</p>
                            
                            </div>
                        </div>
                        </div>
                        
            </div>
        </div>
        <!--container-->
    </section>
    <!-- Clinets logo end -->

    <section class="video">
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">

                    <div class=" text-center">

                        <h2 class="title-large testmnil-titl black-text">Our Videos</h2>
                        <div class="clearfix"></div>
                       <p class="bl-pera  text-center grey-text text-extra-small">Watch Briti Yoga in practice – more videos on our <a href="<?= e(SOCIAL['youtube']) ?>" target="_blank" rel="noopener">YouTube channel</a>.</p>
                    </div>
                </div>
                <!--col-md-12 col-lg-12 col-sm-12 col-xs-12-->
            </div>
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <!-- click-to-load YouTube facades: the player (~1 MB) only loads when the visitor presses play -->
                    <div class="video-grid">
                        <?php foreach ($homeVideos as $v) youtube_facade($v['id'], $v['title']); ?>
                    </div>
                </div>
            </div>
         </div>


    </section>
<?php
// Home FAQ – answers taken from faq.php and the service pages. No FAQPage schema here on purpose: faq.php already carries it.
$homeFaqs = [
    ['I’m a complete beginner and not flexible – can I do yoga?',
     '<p>Yes. Yoga can be practised by all age groups, and flexibility is a result of yoga, not a requirement – if you are not flexible, you are a perfect candidate. There is no assumed level of fitness either: classes start with the basic asanas, a slow pace and detailed cues on alignment and breath.</p>'],
    ['Do you offer private one-on-one yoga classes in ' . e(areas_text()) . '?',
     '<p>Yes. One-on-one classes suit beginners, advanced learners and people with therapeutic needs, or anyone who prefers not to practise in front of a group. Each session is structured around your needs, schedule, goals and location. See <a href="classes.php">our classes</a>.</p>'],
    ['Do you run group, corporate or school classes?',
     '<p>Yes. Group classes are offered for all fitness levels, age groups and requirements – from gated communities, fitness studios and boot camps to tailored programmes for workplaces (Yoga at Work), schools and specific groups. Read more about <a href="customized.php">customized programs</a>.</p>'],
    ['Can yoga therapy help with pain, injury or stress?',
     '<p>Therapeutic classes are for people recovering from injury or pain, or living with mental or emotional stress. They are customized after a detailed assessment of your requirements and can include healing practices such as sound therapy and pranic healing. Please consult a doctor before taking these classes. <a href="therapy.php">Therapy &amp; healing</a>.</p>'],
    ['What should I wear and bring to a class?',
     '<p>Wear comfortable clothes you can move and stretch in easily. Bring your own mat, a towel and a bottle of water, and come well hydrated. If you need yoga gear or accessories, these can be arranged with prior notice.</p>'],
    ['When should I eat before a class?',
     '<p>Each person’s digestion is different, but in general it’s best not to eat a large meal within two hours of a class. If you must eat within two hours, a light meal or snack that is easily digested is best.</p>'],
    ['How do I get started?',
     '<p>Start with a demo class: it introduces the pacing and postures and helps identify which practice suits you, so you can choose the right class. It takes a few classes to feel the benefits, so booking a block of classes is recommended. Call, WhatsApp or email us, or <a href="contact.php">send an enquiry</a> for a free consultation.</p>'],
    ['How do I pay for classes?',
     '<p>Direct bank transfer or Google Pay is preferred; cash or cheque is also accepted.</p>'],
];
?>
    <section id="home-faq" class="home-faq" aria-labelledby="home-faq-title">
        <div class="container">
            <div class="row home-faq-row">
                <div class="col-md-5 col-sm-12 col-xs-12">
                    <div class="home-faq-intro">
                        <span class="home-faq-eyebrow">FAQ</span>
                        <h2 id="home-faq-title" class="home-faq-title">Your yoga questions, answered</h2>
                        <p class="home-faq-lead">New to yoga, returning after a break or looking for therapeutic support? Here are the questions people ask most before their first class with <?= e(TEACHER_NAME) ?> in <?= e(areas_text()) ?>.</p>
                        <div class="home-faq-card">
                            <div class="home-faq-card-icon" aria-hidden="true"><i class="fa fa-comments-o"></i></div>
                            <h3>Still have questions?</h3>
                            <p>Talk to Brinda directly – she will help you find the class that suits your body, goals and schedule.</p>
                            <div class="home-faq-card-actions">
                                <a class="home-faq-btn home-faq-btn-wa" href="<?= e(whatsapp_url('Hi Briti Yoga, I have a question about your classes.')) ?>" target="_blank" rel="noopener"><i class="fa fa-whatsapp" aria-hidden="true"></i> WhatsApp us</a>
                                <a class="home-faq-btn home-faq-btn-outline" href="contact.php">Send an enquiry</a>
                            </div>
                            <a class="home-faq-phone" href="tel:<?= e(PHONE) ?>"><i class="fa fa-phone" aria-hidden="true"></i> <?= e(PHONE_DISPLAY) ?></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-7 col-sm-12 col-xs-12">
                    <div class="home-faq-list" data-faq-accordion>
<?php foreach ($homeFaqs as $i => $f): $n = $i + 1; $open = ($i === 0); ?>
                        <div class="home-faq-item<?= $open ? ' is-open' : '' ?>">
                            <h3 class="home-faq-q">
                                <button type="button" id="hfaq-btn-<?= $n ?>" aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="hfaq-panel-<?= $n ?>">
                                    <span class="home-faq-num" aria-hidden="true"><?= sprintf('%02d', $n) ?></span>
                                    <span class="home-faq-qtext"><?= $f[0] ?></span>
                                    <span class="home-faq-icon" aria-hidden="true"></span>
                                </button>
                            </h3>
                            <div class="home-faq-panel" id="hfaq-panel-<?= $n ?>" role="region" aria-labelledby="hfaq-btn-<?= $n ?>">
                                <div class="home-faq-panel-inner"><div class="home-faq-a"><?= $f[1] ?></div></div>
                            </div>
                        </div>
<?php endforeach; ?>
                    </div>
                    <p class="home-faq-more"><a href="faq.php">View all FAQs <i class="fa fa-long-arrow-right" aria-hidden="true"></i></a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog slider (replaces the old Lorem Ipsum "Press Room") – latest posts from includes/blog-data.php -->
    <section id="home-blog" class="home-blog-section">
        <div class="container position-relative">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                    <div class="text-center">
                        <h2 class="title-large testmnil-titl black-text">From the Briti Yoga Blog</h2>
                        <div class="clearfix"></div>
                        <p class="bl-pera text-center grey-text text-extra-small">Practical tips on yoga, meditation, yoga therapy and holistic living from <?= e(TEACHER_NAME) ?>.</p>
                    </div>
                </div>
            </div>
            <div class="row no-margin">
                <div id="home-blog-slider" class="owl-carousel owl-theme light-pagination">
<?php foreach (array_slice(blog_posts(), 0, 6) as $bp): ?>
                    <div class="item"><?= blog_card($bp, 'h3') ?></div>
<?php endforeach; ?>
                </div>
            </div>
            <p class="text-center" style="margin-top:35px;"><a class="icon-btn btn-success contact-icon padding-one margin-one" style="display:inline-block;padding:10px 26px;" href="blog.php">View all articles</a></p>
        </div>
    </section>
    <section class="gallery">
        <div class="container position-relative">
            <div class="row">
                <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                
                    <div class=" text-center">

                        <h2 class="title-large testmnil-titl black-text">Our Gallery</h2>
                        <div class="clearfix"></div>
                       <p class="bl-pera  text-center grey-text text-extra-small">Classes, workshops and community yoga events with Briti Yoga. <a href="gallery.php">See the full gallery</a>.</p>
                    </div>
                </div>
                <!--col-md-12 col-lg-12 col-sm-12 col-xs-12-->
            </div>
            <div class="row">
                <div class="col-md-10 col-lg-10 col-lg-offset-1 col-md-offset-1 col-sm-12 col-xs-12">
                    <div class="col-md-4 no-padding">
                        <img loading="lazy" decoding="async" width="535" height="744" src="images/home-gal/1.jpg" class="img-responsive gallery-border" alt="Brinda Tamilarasan seated in a cross-legged pose with hands in prayer"  >
                    </div>
                    <div class="col-md-4 no-padding">
                        <img loading="lazy" decoding="async" width="535" height="497" src="images/home-gal/2.jpg" class="img-responsive gallery-border" alt="Briti Yoga community group photo at an indoor yoga event" >
                    </div>
                    <div class="col-md-4 no-padding">
                        <img loading="lazy" decoding="async" width="534" height="744" src="images/home-gal/3.jpg" class="img-responsive gallery-border" alt="Yoga practitioner in downward-facing dog pose in a garden" >
                    </div>
                    <div class="col-md-4 no-padding ">
                        <img loading="lazy" decoding="async" width="535" height="498" src="images/home-gal/4.jpg" class="img-responsive gallery-border" alt="Participants at an outdoor group yoga event with Briti Yoga" >
                    </div>
                    <div class="col-md-4 no-padding  gallery-top-margin">
                        <img loading="lazy" decoding="async" width="535" height="745" src="images/home-gal/5.jpg" class="img-responsive gallery-border" alt="Yoga teacher in a supported headstand variation" >
                    </div>
                    <div class="col-md-4 no-padding">
                        <img loading="lazy" decoding="async" width="534" height="498" src="images/home-gal/6.jpg" class="img-responsive gallery-border" alt="Students in a seated group yoga class outdoors" >
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="testimonial-section no-padding-bottom ">
        <div class="container">
            
            <div class="row">
                <!-- testimonials item -->
        <div id="testimonial-slider" class="owl-carousel owl-theme light-pagination timeline ">  
            <div class="item">
                <div class="col-md-12 col-sm-12 testimonial-style2 text-center wow fadeIn margin-five ">
                    <div class="col-md-12">
                        <span class="title-large testmnil-titl white-text font-weight-400">
                           Testimonials
                        </span>
                    <p class="center-col width-80 xs-width-100">
                        
                        I am blessed to have Mrs.Brinda as my Teacher who continues to guide me on my journey to good health and overall well-being.
                        <a href="https://www.instagram.com/britiyoga/" style="color: #7985ff;">#BritiYoga</a>  suits all ages and helps in improving the quality of life and flexibility,  even as it supports stress management and weight-loss goals. 
                        I won't be exaggerating when I say that <a href="https://www.instagram.com/britiyoga/" style="color: #7985ff;">#BritiYoga</a> redefined my life and helped me move away from the sedentary lifestyle I had become comfortable with over the years.
                        An extremely demanding corporate job had taken over my everyday life but <a href="https://www.instagram.com/britiyoga/" style="color: #7985ff;">#BritiYoga</a> helped me to de-stress and unwind.
                        The Yoga routine went a long way in rejuvenating and refreshing my mind. I would surely recommend #SoundHealing as a definite addon to anyone who is trying to stay calm through the chaos.
                        I spent three months to re-engineer my life with <a href="https://www.instagram.com/britiyoga/" style="color: #7985ff;">#BritiYoga</a> and recommend it for anyone who is looking at a healthy qualitative life.
                        My Master #BrindaTamilarasan is committed, both to her practice and to your health goals. She works with you at your pace and leads you towards your wellness goals with patience, commitment, dedication and motivation that are unmatched. 
                        </p>
                    </div>
                    <div class="col-md-12 col-xs-12 ">
                        <!-- <div class="col-md-4 no-padding">
                     <img loading="lazy" decoding="async" width="120" height="120" src="images/t-1.png" alt="Briti Yoga" />   
                </div> -->
                <div class="">
                    <span class="name  text-left text-small text-center ">Elanchezhian </span>
                    <!-- <span class="name  text-extra-small grey-text text-left  ">Google</span> -->
                </div>
                </div>   
                    <!-- <i class="fa fa-quote-left small-icon yellow-text display-block margin-five no-margin-bottom"></i> -->
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-sm-12 testimonial-style2 text-center wow fadeIn margin-five ">
                    <div class="col-md-12">
                        <span class="title-large testmnil-titl white-text font-weight-400">
                            Testimonials
                        </span>
                    <p class="center-col width-80 xs-width-100">
                        
                        Brinda is a committed Therapist and a qualified Trainer in 
                        #TherapeuticYoga and #AyurvedicYoga. She inspires everyone with her enthusiasm and motivates you to pursue your health and fitness goals seriously. 
                        Yoga has been an intrinsic part of my life and #BritiWay has helped me grow stronger, flexible and fearless, both on and off the mat. <a href="https://www.instagram.com/britiyoga/" style="color: #7985ff;">#BritiYoga</a> inspires me to live each moment more mindfully.
                         </p>
                    </div>
                    <div class="col-md-12 col-xs-12 ">
                        <!-- <div class="col-md-4 no-padding">
                    <img loading="lazy" decoding="async" width="120" height="120" src="images/t-1.png" alt="Briti Yoga" />   
                </div> -->
                <div class="">
                    <span class="name  text-left text-small text-center ">Kavya </span>
                    <!-- <span class="name  text-extra-small grey-text text-left  ">Google</span> -->
                </div>
                </div>   
                    <!-- <i class="fa fa-quote-left small-icon yellow-text display-block margin-five no-margin-bottom"></i> -->
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-sm-12 testimonial-style2 text-center wow fadeIn margin-five ">
                    <div class="col-md-12">
                        <span class="title-large testmnil-titl white-text font-weight-400">
                            Testimonials
                        </span>
                    <p class="center-col width-80 xs-width-100">
                        
                        
                        #BrindaTamilarasan calls herself a lifelong student of Yoga. She combines the yoga sequences creatively to suit your body type and constitution and customizes it with healing and meditation when required to help you achieve your fitness goals and work towards inner-engineering.
                        
                         </p>
                    </div>
                    <div class="col-md-12 ">
                        <!-- <div class="col-md-4 no-padding">
                    <img loading="lazy" decoding="async" width="120" height="120" src="images/t-1.png" alt="Briti Yoga" />   
                </div> -->
                <div class="">
                    <span class="name  text-left text-small text-center ">Viviyana </span>
                    <!-- <span class="name  text-extra-small grey-text text-left  ">Google</span> -->
                </div>
                </div>   
                    <!-- <i class="fa fa-quote-left small-icon yellow-text display-block margin-five no-margin-bottom"></i> -->
                </div>
            </div>
            <div class="item">
                <div class="col-md-12 col-sm-12 testimonial-style2 text-center wow fadeIn margin-five ">
                    <div class="col-md-12">
                        <span class="title-large testmnil-titl white-text font-weight-400">
                           Testimonials
                        </span>
                    <p class="center-col width-80 xs-width-100">
                        
                        
                        
                        <a href="https://www.instagram.com/britiyoga/" style="color: #7985ff;">#BritiYoga</a> classes  deepen your self-awareness, balance, self-esteem, and self-love. As your body and mind are increasingly purified, your yoga practice—and your life—will begin to shine seek to help others thrive in live by nurturing body, mind and soul with yoga, and her hope is that you step off the mat feeling refreshed, nourished and balanced.”
                        
                         
                         </p>
                    </div>
                    <div class="col-md-12 col-xs-12 ">
                        <!-- <div class="col-md-4 no-padding">
                    <img loading="lazy" decoding="async" width="120" height="120" src="images/t-1.png" alt="Briti Yoga" />   
                </div> -->
                <div class="">
                    <span class="name  text-left text-small text-center ">Soji </span>
                    <!-- <span class="name  text-extra-small grey-text text-left  ">Google</span> -->
                </div>
                </div>   
                    <!-- <i class="fa fa-quote-left small-icon yellow-text display-block margin-five no-margin-bottom"></i> -->
                </div>
            </div>
        </div>
            </div>

        </div>
    </section>

    <section class="subscription">
        <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form id="newsletter" action="newsletter.php" method="post">
  <div class="container">
    <h2 class=" subhead text-center"> <b>Subscribe To Our Newsletter</b></h2>
    <p class="subhead1 text-center">Get updates on new classes, workshops and blog articles</p>
<?php $nl = $_GET['newsletter'] ?? ''; if ($nl === 'ok'): ?>
    <p class="form-msg ok text-center" role="status">Thank you for subscribing! We will be in touch.</p>
<?php elseif ($nl === 'invalid'): ?>
    <p class="form-msg err text-center" role="alert">Please enter a valid email address.</p>
<?php elseif ($nl === 'error'): ?>
    <p class="form-msg err text-center" role="alert">Sorry, we couldn't add your email just now. Please message us on <a href="<?= e(whatsapp_url('Hi Briti Yoga, I would like to subscribe to your newsletter.')) ?>" target="_blank" rel="noopener" style="text-decoration:underline">WhatsApp</a> or email <a href="mailto:<?= e(EMAIL) ?>" style="text-decoration:underline"><?= e(EMAIL) ?></a>.</p>
<?php endif; ?>
  </div>

  <div class="container">
   <div class=" col-md-7 col-md-offset-3 col-xs-12">
    <div class="col-md-9 col-xs-9 no-padding">
    <label for="nl-email" class="sr-only">Email address</label>
    <input type="email" id="nl-email" class="text-left" placeholder="Email address" name="email" autocomplete="email" maxlength="254" style="border-radius:50px;" required value="<?= e((($_GET['newsletter'] ?? '') === 'invalid') ? ($_SESSION['nl_email'] ?? '') : '') ?>">
    <div class="hp-field" aria-hidden="true"><label for="nl-website">Leave this field empty</label><input type="text" id="nl-website" name="website" tabindex="-1" autocomplete="off"></div>
    <input type="hidden" name="ts" value="<?= time() ?>">
    <input type="hidden" name="csrf" value="<?= e(csrf_token('newsletter_csrf')) ?>">
</div>
<div class="col-md-3 col-xs-5 no-padding margin-left-minus  " >
    <input type="submit" class="submit-subs subscribe-btn" value="Subscribe">
</div>
    </div>
  </div>
</form>
<?php if (($_GET['newsletter'] ?? '') === 'invalid') unset($_SESSION['nl_email']); ?>
                
            </div>
            
        </div>
        </div>
    </section>

     
    <!-- end timeline section -->


    <!-- end clients reviews section -->
    <!-- footer -->
  
 <?php include('footer.php'); ?>

</body>

</html>