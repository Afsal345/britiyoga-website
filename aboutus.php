<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Brinda Tamilarasan – Yoga Teacher in ' . CITY;
$pageDesc  = 'Meet ' . TEACHER_NAME . ': 300-hour advanced yoga teacher (Kaya Yoga), S-VYASA trained and pranic healer offering holistic yoga in ' . areas_text() . ', UAE.';
$canonical = 'aboutus.php';
$activeNav = 'about';
$breadcrumbs = [['About', 'aboutus.php']];
$useLightbox = true;
include('header.php'); ?>
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>

    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-6 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                    <!-- page title -->
                    <span class="page-eyebrow">About Briti</span>
                    <h1>About Briti Yoga &amp; <?= e(TEACHER_NAME) ?></h1>
                    <?= breadcrumb_html([['About', 'aboutus.php']]) ?>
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





    <!-- welcome -->
    <section class="welcome-area">
        <div class="container">
            <div class="welcome-second-strip">
                <div class="row">
                    
                    <!--col-md-6 col-lg-6 col-sm-12 col-xs-12-->

                    <div class="col-md-12 col-lg-12 col-sm-12 col-xs-12">
                        <div class="welcm-text-strip">
                            <h2 class="title"><span>Meet Brinda</span></h2>
                            
                            <p class="text-justify wel-pera">
                            “All we seek, and all we are, is all that lies within us.”
                            </p>
                            <p class="text-justify wel-pera">
                            Hello! I am Brinda Tamilarasan. And I am here to guide and support you on your path to wellness and health goals through yoga, healing, nutrition, and self –practice.   
                        </p>
                        <p class="text-justify wel-pera">
                            My teachings are grounded in the traditional lineage of Yoga and meditation that’s over 5000 years old and are tailored to equip and empower you to live a healthy vibrant life.  
                        </p>
                        <p class="text-justify wel-pera">
                             As an independent Teacher and Practitioner, I offer classes in Yoga, Fitness,  Meditation, and Healing therapies to help you achieve your lifestyle goals, find your core strength and connect with the inner self. 
                            </p>
                            <p class="text-justify wel-pera">
                            I don’t subscribe to one particular style. What I offer is a comprehensive system based on your requirement- holistic living, stress management, managing a disorder, or lifestyle support.
                        </p>
                        <p class="text-justify wel-pera">
                            My Yoga Journey started at Krishnamacharya Yoga Mandiram , Mysore ,India and today I have completed 300 hours in Advanced Yoga Teacher Training with Kaya Yoga (Kaya Yoga Certification adheres to the International Yoga Alliance Standards.)
                        </p>
                        <p class="text-justify wel-pera">
                           I have pursued my Masters in Yoga at Swami Vivekananda Yoga Anusandhana Samsthana (S-VYASA), Bangalore, India.
I was also certified in Advance Pranic Healing  by the World Pranic Healing Foundation Inc., Manila, Philippines </p>
                
                    <p class="text-justify wel-pera">
                        I call myself a forever student and continue to seek, learn and absorb the all -encompassing aspects of Yoga, meditation, and healing. 
                    </p>
                    <p class="text-justify wel-pera">
                        I firmly believe that my practice is a gift and it is my duty to share it with you.  I am here to serve and support you. 
                    </p>
                    <div class="lightbox-gallery about-events brinda-tiles">
                        <a href="images-new/welcome-img.jpg" class="gallery-img tile-welcome"><img loading="lazy" decoding="async" width="574" height="613" sizes="(min-width: 768px) 380px, 92vw" src="images-new/welcome-img.jpg" alt="Brinda Tamilarasan, founder of Briti Yoga, with hands in namaste by the sea" style="object-position: center 30%;"></a>
                        <a href="images/gallery/international-day-of-yoga-2026-brinda-speaking.jpg" class="gallery-img tile-speaking"><img loading="lazy" decoding="async" width="900" height="1600" sizes="(min-width: 768px) 250px, 46vw" src="images/gallery/international-day-of-yoga-2026-brinda-speaking.jpg" alt="Brinda Tamilarasan speaking at the International Day of Yoga 2026 event in Abu Dhabi" style="object-position: center 30%;"></a>
                        <a href="images/gallery/2.jpg" class="gallery-img tile-cert"><img loading="lazy" decoding="async" width="768" height="1024" sizes="(min-width: 768px) 280px, 46vw" src="images/gallery/2.jpg" alt="Brinda Tamilarasan holding her Kaya Yoga 300-hour teaching certificate" style="object-position: center 22%;"></a>
                        <a href="images/home-gal/1.jpg" class="gallery-img tile-kneel"><img loading="lazy" decoding="async" width="535" height="744" sizes="(min-width: 768px) 280px, 46vw" src="images/home-gal/1.jpg" alt="Brinda Tamilarasan seated in a cross-legged pose with hands in prayer" style="object-position: center 25%;"></a>
                        <a href="images/gallery/international-day-of-yoga-2026-stage-brinda-tamilarasan.jpg" class="gallery-img tile-stage"><img loading="lazy" decoding="async" width="1600" height="1200" sizes="(min-width: 768px) 640px, 92vw" src="images/gallery/international-day-of-yoga-2026-stage-brinda-tamilarasan.jpg" alt="Brinda Tamilarasan on stage at International Day of Yoga 2026 in Abu Dhabi, “Yoga for Healthy Ageing”" style="object-position: center 55%;"></a>
                        <a href="images/gallery/9.jpeg" class="gallery-img tile-award"><img loading="lazy" decoding="async" width="1080" height="1080" sizes="(min-width: 768px) 280px, 46vw" src="images/gallery/9.jpeg" alt="Brinda Tamilarasan receiving a certificate of appreciation" style="object-position: 70% center;"></a>
                    </div>
                    <p class="text-justify wel-pera">
                        Feel free to connect with me and I will be glad to help you focus and work towards a healthy and balanced life. 
                    </p>
                    
                      <p>The best way to do this is to say hello! To me on</p>
                    <ul class="about-social">
                        <li><a href="https://www.facebook.com/brinda.tamilarasan" target="_blank" rel="noopener" aria-label="Brinda Tamilarasan on Facebook" title="Facebook"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.instagram.com/britiyoga/" target="_blank" rel="noopener" aria-label="Briti Yoga on Instagram" title="Instagram"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.youtube.com/channel/UCns7BbPnYI8lAEa83BAwrbg/" target="_blank" rel="noopener" aria-label="Briti Yoga on YouTube" title="YouTube"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                    </ul>
                    <p>You can also learn about me on my website <a href="https://www.britiyoga.com/">www.britiyoga.com</a> to take this conversation forward.</p>
<p>Peace and Love. <br>
<b>
Brinda Tamilarasan
</b>
</p>
                    
                    <div class="panel-group accordion-style1 margin-three" id="accordion-one">
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading active-accordion">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link1"><h4 class="panel-title">My Vision<span class="pull-right white-text"><i class="fa fa-minus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link1" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    To make Briti Yoga a recognized and respected school of practice and therapy in the field of yoga, healing and wellness.
                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link2"><h4 class="panel-title">My Mission <span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link2" class="panel-collapse collapse">
                                <div class="panel-body">
                                   <p> <i class="fa fa-arrow-right"></i>	To make the practice of Briti Yoga a passage of self-discovery through body, mind and soul courses for good health, well –being, healing and personal transformation that helps you create the best version of yourself.</p>
                                   <p>  <i class="fa fa-arrow-right"></i>	To create a ripple effect through the practice of Briti Yoga, and let it radiate through the families, communities and workplace that surround you and positively impact everyone.</p>
                                        
                                
                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link3"><h4 class="panel-title">My Promise<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link3" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <p> <i class="fa fa-arrow-right"></i>I promise to guide and teach you to be the best you can be. </p>
                                    <p> <i class="fa fa-arrow-right"></i>I will support you patiently, but be prepared to be challenged if you get too comfortable!</p>
                                    <p> <i class="fa fa-arrow-right"></i>I assure you that I teach what I practice. I wouldn’t ask you to do anything I wouldn’t do myself. </p>
                                    <p> <i class="fa fa-arrow-right"></i>Knowledge is power so I will share everything I know with you.</p>

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link4"><h4 class="panel-title">Advantage- Briti<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link4" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <p> <i class="fa fa-arrow-right"></i>
                                    Have you tried a plank anytime? Then you have surely done Yoga. Today it has become a part of a traditional workout, endorsed by fitness coaches to gym trainers and professional sportspeople across the world. A proven potent form, yoga impacts the mind and body focus and improves breathing even as it complements everything from athletic activities to calisthenics.
                                    </p>
                                    <p> <i class="fa fa-arrow-right"></i>
                                        A consistent practice offers all kinds of mental, physical and health benefits and enhances the quality of your life.
                            </p>
                                    <p> <i class="fa fa-arrow-right"></i>
                                        Moving and stretching in prescribed ways improves your flexibility, movement, and breathing techniques to improve your overall health 
                                    
                                    </p>
                                    <p> <i class="fa fa-arrow-right"></i>
                                        
                                    Yoga emphasizes the importance of the present and helps you let go of doubts and manage your stress better.
                                    </p>
                                    <p> <i class="fa fa-arrow-right"></i>
                                        
                                    Yoga is about subtle moments that improve your alignment. When you coax your body to get outside the comfort zone, you learn to accept it without judgment. This makes you more comfortable in your body and boosts your self-confidence.
                                        </p>

                                        <p class="text-center white-text text-small padding-one" style="background-color: #5a5a5a ">
                                            Collectively, the benefits contribute to your feeling of well-being – something you will know only when you start.
                                        </p>
                                        
                                      


                                </div>
                            </div>
                        </div>
                         <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link5"><h4 class="panel-title">CERTIFICATES <span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link5" class="panel-collapse collapse">
                                <div class="panel-body">
                                    <div class="container">
            <div class="row lightbox-gallery">
                <div class="col-md-4 col-sm-4 wow fadeIn animated animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/1.jpg" class="gallery-img" >
                        
                        <img loading="lazy" decoding="async" width="1200" height="832" sizes="(min-width: 768px) 400px, 100vw" src="certificates/1.jpg" alt="Certificate of appreciation to Brinda Tamilarasan, therapeutic yoga instructor – Emirates Future International Academy" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                    
                    <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/2.jpg" class="gallery-img" >
                        <img loading="lazy" decoding="async" width="1200" height="849" sizes="(min-width: 768px) 400px, 100vw" src="certificates/2.jpg" alt="HABC Level 2 International Award in Emergency First Aid at Work – Brinda Tamilarasan" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/3.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="701" height="478" sizes="(min-width: 768px) 400px, 100vw" src="certificates/3.jpg" alt="Certificate of appreciation for conducting an International Yoga Day event" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/4.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="1200" height="868" sizes="(min-width: 768px) 400px, 100vw" src="certificates/4.jpg" alt="Certificate of appreciation for a yoga event at Abu Dhabi Ladies Club" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/5.jpg" class="gallery-img">
                        <img loading="lazy" decoding="async" width="697" height="477" sizes="(min-width: 768px) 400px, 100vw" src="certificates/5.jpg" alt="IPF Al Ain certificate of appreciation for leading International Yoga Day 2022 in Al Ain" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/6.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="683" height="472" sizes="(min-width: 768px) 400px, 100vw" src="certificates/6.jpg" alt="S-VYASA Yoga Instructors' Course certificate – Brinda Tamilarasan" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/7.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="687" height="471" sizes="(min-width: 768px) 400px, 100vw" src="certificates/7.jpg" alt="Abu Dhabi Indian School certificate of appreciation for an outstanding yoga session" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                 <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/8.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="353" height="496" sizes="(min-width: 768px) 400px, 100vw" src="certificates/8.jpg" alt="Highfield HABC Level 2 Emergency First Aid at Work certificate" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                 <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/9.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="590" height="446" sizes="(min-width: 768px) 400px, 100vw" src="certificates/9.jpg" alt="Certificate of appreciation for an International Yoga Day event" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                 <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/10.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="357" height="496" sizes="(min-width: 768px) 400px, 100vw" src="certificates/10.jpg" alt="Kaya Yoga 300-hour advanced yoga teacher training certificate – Brinda Tamilarasan" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                 <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/11.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="1200" height="871" sizes="(min-width: 768px) 400px, 100vw" src="certificates/11.jpg" alt="Certificate of appreciation for a yoga event at Abu Dhabi Ladies Club" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
                 <div class="col-md-4 col-sm-4 wow fadeIn animated  animated margin-two-bottom" style="visibility: visible; animation-name: fadeIn;">
                    <!-- photo item -->
                    <a href="certificates/certi1.jpg" class="gallery-img"><img loading="lazy" decoding="async" width="1200" height="871" sizes="(min-width: 768px) 400px, 100vw" src="certificates/certi1.jpg" alt="Certificate of honour presented to Brinda Tamilarasan" class="project-img-gallery" style=" height: 225px;box-shadow: 0px 0px 12px 7px #ccc;border-radius:0px;">
                        <!-- <img loading="lazy" decoding="async" src="images/plus.png" class="plus-icons" alt="Briti Yoga"> -->
                    </a>
                    <!-- end photo item -->
                </div>
              
            </div>
        </div>


                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                    </div>

                    <a class=" icon-btn btn-success contact-icon  padding-one margin-three" href="contact.php" style="background-color: #fe0204;"> CLICK HERE FOR A FREE CONSULTATION       <i class="fa fa-arrow-circle-right white-text"></i></a>

                        </div>
                        <!--welcm-text-strip-->
                    </div>
                    <!--col-md-6 col-lg-6 col-sm-12 col-xs-12-->
                </div>
                <div class="row">
                    
                    
                </div>
                <!--row-->
            </div>
            <!--welcome-second-strip-->
        </div>
        <!--container-->


    </section>
    <!-- welcome end -->





    
    <!-- end clients reviews section -->
    <!-- footer -->
   <?php include('footer.php'); ?>

</body>

</html>