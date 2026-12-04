<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Kaya, Vinyasa & Kriya Yoga Classes in ' . CITY . ' | Briti Yoga';
$pageDesc  = 'Beginner to advanced Kaya, Vinyasa and Kriya yoga sessions in ' . areas_text() . '. Build strength, flexibility and calm with personal guidance.';
$canonical = 'yoga.php';
$activeNav = 'way';
$breadcrumbs = [['Yoga', 'yoga.php']];
include('header.php'); ?>
    <!-- <section class="banner_area banner_one">
        <div class="">
          <div class="content-align">
            <div class="content-center">
              <div class="banner_content">
                <img fetchpriority="high" style="width:100%" src="images-new/banner1.jpg" class="img-responsive" width="1920" height="900"  alt="Yoga teacher in a seated backbend on a mat by the sea">
                
              </div>
    
            </div>
          </div>
        </div>
      </section> -->
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>

    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                    <!-- page title -->
                    <span class="page-eyebrow">The Briti Way</span>
                    <h1>Yoga Classes in <?= e(CITY) ?> – Kaya, Vinyasa &amp; Kriya</h1>
                    <?= breadcrumb_html([['Yoga', 'yoga.php']]) ?>
                    <!-- end page title -->
                </div>
                <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                    <p class="text-justify wel-pera text-center" style="font-size: 20px;line-height: 30px;  margin-top: 10px;color: #49b036; ">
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
                            <h2 class="title"><span>Yoga</span></h2>
                            

                            
                        <p class="text-justify wel-pera">
                            Yoga is derived from the Sanskrit word ‘Yuj’ which means to join together or unite. It is a 5000- year- old Indian philosophy on the mind and body practice that combines physical postures, breathing techniques and meditation to enhance physical, emotional, and mental well-being.
                            It is for every age, body type and fitness level.
                            The building blocks of yoga are called poses or postures (asanas) –special exercises, when combined with breathing techniques and meditation practices help you:
                            
                        </p>
                        <ul class="list-unstyled health-list"> <li><i class="fa fa-angle-right"></i> Improve your posture</li>
                            <li><i class="fa fa-angle-right"></i>  Strengthen your back, joints, and muscles</li>
                            <li><i class="fa fa-angle-right"></i>  Maintain balance</li>
                            <li><i class="fa fa-angle-right"></i>  Relieve depression </li>
                            <li><i class="fa fa-angle-right"></i>  Restore and rejuvenate</li>
                            <li><i class="fa fa-angle-right"></i>  Stay healthy and mentally alert</li>
                            </ul>
                        <p class="text-justify wel-pera">
                            Breathing and Meditation are an essential part of Yoga. Breathing helps you reduce stress levels, relax the nervous system and keep the mind calm and focused. 
                           
                           
                            
                            </p>
                            <p class="text-justify wel-pera">
                                Meditation helps you connect with your inner self and provides you a mechanism to reflect, release and recalibrate. </p>
                        <p class="text-justify wel-pera">
                            I offer regular and customized Yoga classes.  </p>

                            
                       
                    
                    <div class="panel-group accordion-style1 margin-three" id="accordion-one">
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading active-accordion">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link1"><h4 class="panel-title">Kaya Yoga – Beginner & Advanced<span class="pull-right white-text"><i class="fa fa-minus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link1" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    ‘Kaya’ in Sanskrit means the physical body. This practice adheres to the principle of uniting the body into one whole. This is a holistic disciplined health practice that involves asanas (poses), breathing techniques, and a diet that balances consumption of water and food.
                                
                               

                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link2"><h4 class="panel-title">Vinyasa Yoga – Beginner & Advanced <span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link2" class="panel-collapse collapse">
                                <div class="panel-body">
                                    
                                    ‘Vinyasa’ is derived from the Sanskrit term ‘vi’, which means ‘in a special way’ and ‘nyasa’, which means ‘to place’. The earliest reference to Vinyasa dates back to the Vedas where it was defined as a step-by-step process to make something sacred. The techniques of Vinyasa apply yoga to all the body rhythms and life sequences to enable the transformational pathways. It strings postures together and makes you move from one to another using breath and hence is also called Flow Yoga. Combining asanas, core exercises, backbends, arm balance and head, shoulder,   and hand stands, it helps you:
                                <br>
                                    <p> <i class="fa fa-arrow-right"></i> Builds strength</p>
                                        <p> <i class="fa fa-arrow-right"></i> Create strength and flexibility</p>
                                            <p> <i class="fa fa-arrow-right"></i> Detox your body and helps in calorie burn</p>
                                                <p> <i class="fa fa-arrow-right"></i> Breathe properly</p>
                                                    <p> <i class="fa fa-arrow-right"></i> Make you mentally agile</p>
                                                        <p> <i class="fa fa-arrow-right"></i> Reduces stress and headaches</p>
                                                            <p> <i class="fa fa-arrow-right"></i> Improves cardiovascular health</p>
                                          
                                
                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link3"><h4 class="panel-title">Kriya Yoga – Beginner & Advanced<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h4></a>
                            </div>
                            <div id="accordion-one-link3" class="panel-collapse collapse">

                                <div class="panel-body">
                                    
‘Kriya’ means action or effort in Sanskrit. It is an ancient meditation technique of energy and breath control or pranayama. It focuses on the relationship between breath and mind and their reciprocal relationship. Say, you are suffering from a physical ailment- you take away the energy to create stress. 
Kriya helps you handle this by utilizing breathing techniques and mind control to create the energy to heal yourself. With Kriya Yoga the immediate benefits include:

                                    <p> <i class="fa fa-arrow-right"></i>	Healthy blood circulation </p>
                                    <p> <i class="fa fa-arrow-right"></i>	Removal of toxins from the body</p>
                                    <p> <i class="fa fa-arrow-right"></i>	Practiced with extreme discipline and commitment, this form of Yoga is said to help you achieve inner calm. </p>
                                    

                                </div>
                            </div>
                        </div>
                        <!-- <div class="panel panel-default">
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
                                            Collectively, the benefits contribute to your feeling of well-being – something you will know only when you start
                                        </p>

                                </div>
                            </div>
                        </div> -->
                        <!-- end accordion item -->
                    </div>
                    
                    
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