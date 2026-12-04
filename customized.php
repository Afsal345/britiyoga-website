<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Personalised Yoga Programs in ' . CITY . ' | Briti Yoga';
$pageDesc  = 'Yoga programs built around your goals – stress, flexibility, weight management, rehab or corporate wellness. At home, at work or online in ' . areas_text() . '.';
$canonical = 'customized.php';
$activeNav = 'way';
$breadcrumbs = [['Customized Programs', 'customized.php']];
include('header.php'); ?>
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>

    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                    <!-- page title -->
                    <span class="page-eyebrow">The Briti Way</span>
                    <h1>Customized Yoga Programs in <?= e(CITY) ?></h1>
                    <?= breadcrumb_html([['Customized Programs', 'customized.php']]) ?>
                    <!-- end page title -->
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                    <p class="text-justify wel-pera text-center"  style="font-size: 20px;line-height: 30px;  margin-top: 10px;color: #49b036; ">
                        “What the mind perceives, the body achieves.”
                    </p>
                </div>
                <!-- <div class="col-md-12 col-sm-12 col-xs-12">
                    <p class="text-justify wel-pera">
                        Find a Briti Program that works for you and helps you achieve your fitness and health goals.   </p>
                </div> -->


                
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
                            <h2 class="title"><span>CUSTOMIZED PROGRAMS</span></h2>
                             
                            <p class="text-justify wel-pera">
                                I can also work with you, or your team/ organization/group and design a personalized program that combines Yoga, Meditation, Healing and Ayurvedic Yoga to help you achieve your wellness goals.    </p>

                            <h3 class="find-out find-out-h3">A program built around you</h3>
                            <p class="text-justify wel-pera">No two people – and no two teams – are the same. A customized program starts with your goals, your health, your schedule and your environment, and combines the right mix of yoga postures, breathing, meditation, relaxation and lifestyle guidance. It can be designed for one person, a family, a group of friends or neighbours, a school, a residential community or an entire organisation.</p>
                            <h3 class="find-out find-out-h3">Goals we can work on together</h3>
                            <ul class="list-unstyled health-list">
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Stress management, relaxation and better sleep.</li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Flexibility, mobility, posture and core strength.</li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Supporting weight-management and active-lifestyle goals.</li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Gentle, therapeutic practice for back and joint stiffness or returning to movement after illness or injury (with your doctor’s approval).</li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Pre- and post-natal yoga (with medical clearance).</li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Workplace wellness – desk yoga, breathing breaks and team sessions. Read our guide to <a href="<?= e(R . 'blog/corporate-yoga-workplace-wellness') ?>">corporate yoga and workplace wellness</a>.</li>
                                <li><i class="fa fa-angle-right" aria-hidden="true"></i> Yoga for schools, children and families.</li>
                            </ul>
                            <h3 class="find-out find-out-h3">How it works</h3>
                            <ol class="wel-pera">
                                <li><b>Consultation</b> – we talk about your goals, health history, routine and preferences.</li>
                                <li><b>Assessment</b> – a demo session to understand your flexibility, strength, breathing and any limitations.</li>
                                <li><b>Your plan</b> – a program combining <a href="yoga.php">yoga</a>, <a href="meditation.php">meditation</a>, <a href="therapy.php">healing</a> and <a href="ayurvedic.php">Ayurvedic yoga</a> as needed, with a schedule that suits you.</li>
                                <li><b>Review</b> – the program is adjusted as you progress, so it keeps meeting your needs.</li>
                            </ol>
                            <h3 class="find-out find-out-h3">Where</h3>
                            <p class="text-justify wel-pera">Programs are available across <?= e(areas_text()) ?> – at home, at your workplace or community space, or online. To discuss your requirements, <a href="contact.php">contact us</a> or see the different <a href="classes.php">class formats</a> we offer.</p>
                            <p>
                                
                       <b> PLEASE NOTE </b><br>
Please consult a doctor before taking these classes. Yoga, Ayurvedic Yoga and Healing are not a replacement but one of the tools to lead a healthy life.
<br>
                    </p>
                   <div><p class="find-out"> Find out what moves you.</p> <a class=" icon-btn btn-success contact-icon  padding-one margin-three" href="contact.php" style="background-color: #fe0204;"> CLICK HERE FOR A FREE CONSULTATION       <i class="fa fa-arrow-circle-right white-text"></i></a></div>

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