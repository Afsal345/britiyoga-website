<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Yoga Classes FAQ – Beginners, Fitness & Booking | Briti Yoga';
$pageDesc  = 'Is yoga right for me? Do I need to be flexible? What to wear, when to eat and how to pay – answers to common questions about Briti Yoga classes in ' . CITY . '.';
$canonical = 'faq.php';
$activeNav = 'faq';
$breadcrumbs = [['FAQ', 'faq.php']];
// FAQPage schema – keep these in sync with the questions and answers shown below
$faqs = [
    ['Is Yoga right for all bodies and age-groups?', 'Yes, Yoga can be practiced by all age groups.'],
    ['I\'m not flexible - can I do yoga?', 'Yes! In fact you are a perfect candidate for yoga. Yoga is designed to make your body flexible. It provides agility balanced by strength, coordination as well as a sense of physical confidence and overall well-being.'],
    ['I\'m not fit - can I do yoga?', 'Yes. There is no assumed level of fitness required for the yoga classes and workshops I teach. You could be an athlete or someone battling obesity . Yoga benefits everyone and can help you gain physical confidence and overall well-being.'],
    ['How is yoga different from stretching, or other kinds of fitness?', 'Unlike stretching or other fitness training, yoga is more than just physically working your body. Within the physical practice of yoga we connect the movement of the body to the rhythm of our breath, which helps to focus and relax the mind by directing our attention inward. Yoga can improve your body’s strength, flexibility, and balance, whilst also calming your mind and improving your posture and how you breathe.'],
    ['How should I prepare for a session?', 'Come to my class well hydrated. On days you know you are practicing, you need to supplement the recommended fluid levels, during the class. Make sure your body is sufficiently fueled and rested. It is recommended to refrain from eating a heavy meal within two hours of practice. Please bring suitable clothes for movement.'],
    ['Why do I need to book a block of classes?', 'It takes a few classes to experience the benefits and make yoga part of your life. I suggest attending my demo class, which will give you an idea.'],
    ['What is the class etiquette expected from me?', 'The practice of Yoga is all about treating your body with love and respecting yourself. So make sure you maintain your etiquette. Mind your personal hygiene. Shower before and after the session. Bring your own mat, towel and a bottle of water. Wear appropriate clothes- wear something comfortable that helps you move easily, doesn’t tear while stretching, bunch up, or get in your way. Modesty should also be a part of yoga practice. Avoid using phones during the class. Should you carry it, keep it on silent mode and avoid conversations since the classes are all about focus and concentration.'],
    ['What should I wear?', 'Wear comfortable clothes that you can easily move and stretch in. It\'s good to have clothes that keep you cool when you are active in yoga.'],
    ['Do I need a yoga mat?', 'Yes. They are available from lots of places.'],
    ['When should I eat before a class?', 'When it comes to food and digestion, each individual is different and needs to find out what works for them. In general I do not recommend eating a large meal within 2 hours of a class. If you must eat within 2 hours of a class then a light meal or snack that is easily digested is best.'],
    ['How do I pay for classes?', 'I prefer a direct transfer/ Google Pay. You can also pay through cash/cheque.']
];
ob_start();
json_ld(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) {
    return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
}, $faqs)]);
$extraHead = ob_get_clean();
include('header.php'); ?>
    <?php include __DIR__ . '/includes/inner-banner.php'; ?>

    <section class="content-top-margin page-title page-title-small border-bottom-light border-top-light">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12 wow fadeInUp animated" data-wow-duration="300ms" style="visibility: visible; animation-duration: 300ms; animation-name: fadeInUp;">
                    <!-- page title -->
                    <span class="page-eyebrow">FAQ's</span>
                    <h1>Yoga Classes FAQ – Your Questions Answered</h1>
                    <?= breadcrumb_html([['FAQ', 'faq.php']]) ?>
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
                            
                            <p class="text-justify wel-pera">
                                I have tried to address a few basic queries here. Please do not hesitate to get in touch if you have any further queries.
                            </p>
                            
                    
                    <h2 class="sr-only">Frequently asked questions</h2>
                    <div class="panel-group accordion-style1 margin-three" id="accordion-one">
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading active-accordion">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link1"><h3 class="panel-title">Is Yoga right for all bodies and age-groups?
                        
                                    <span class="pull-right white-text"><i class="fa fa-minus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link1" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    Yes, Yoga can be practiced by all age groups. 
                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link2"><h3 class="panel-title">I'm not flexible - can I do yoga? <span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link2" class="panel-collapse collapse">
                                <div class="panel-body">
                                    Yes! In fact you are a perfect candidate for yoga. Yoga is designed to make your body flexible. It provides agility balanced by strength, coordination as well as a sense of physical confidence and overall well-being.
                                      
                                
                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                        <!-- accordion item -->
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link3"><h3 class="panel-title">I'm not fit - can I do yoga?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link3" class="panel-collapse collapse">
                                <div class="panel-body">
                                    Yes.  There is no assumed level of fitness required for the yoga classes and workshops I teach. You could be an athlete or someone battling obesity .
Yoga benefits everyone and can help you gain physical confidence and overall well-being.

                                </div>
                            </div>
                        </div>
                        
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link4"><h3 class="panel-title">How is yoga different from stretching, or other kinds of fitness?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link4" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                        Unlike stretching or other fitness training, yoga is more than just physically working your body. Within the physical practice of yoga we connect the movement of the body to the rhythm of our breath, which helps to focus and relax the mind by directing our attention inward. Yoga can improve your body’s strength, flexibility, and balance, whilst also calming your mind and improving your posture and how you breathe.
                                   

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link5"><h3 class="panel-title">How should I prepare for a session?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link5" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                    
                                    Come to my class well hydrated. On days you know you are practicing, you need to supplement the recommended fluid levels, during the class.   Make sure your body is sufficiently fueled and rested. It is recommended to refrain from eating a heavy meal within two hours of practice. Please bring suitable clothes for movement.
                                    

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link6"><h3 class="panel-title">Why do I need to book a block of classes?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link6" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                    
                                    It takes a few classes to experience the benefits and make yoga part of your life. 
                                    I suggest attending my demo class, which will give you an idea. 
                                    

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link7"><h3 class="panel-title"> What is the class etiquette expected from me?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link7" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                   	The practice of Yoga is all about treating your body with love and respecting yourself. So make sure you maintain your etiquette. Mind your personal hygiene.
                                    <p> <i class="fa fa-arrow-right"></i>Shower before and after the session.	</p>
                                    <p> <i class="fa fa-arrow-right"></i>Bring your own mat, towel and a bottle of water.	</p>
                                    <p> <i class="fa fa-arrow-right"></i>Wear appropriate clothes- wear something comfortable that helps you move easily, doesn’t tear while stretching, bunch up, or get in your way. Modesty should also be a part of yoga practice.	</p>
                                    <p> <i class="fa fa-arrow-right"></i>	Avoid using phones during the class. Should you carry it, keep it on silent mode and avoid conversations since the classes are all about focus and concentration.</p>
                                   
                                   
                                   
                                       

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link8"><h3 class="panel-title">What should I wear?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link8" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                      

Wear comfortable clothes that you can easily move and stretch in. It's good to have clothes that keep you cool when you are active in yoga.

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link9"><h3 class="panel-title">Do I need a yoga mat?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link9" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                    
                                    Yes. They are available from lots of places.
                                    

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link10"><h3 class="panel-title">When should I eat before a class?<span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link10" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                    
                                    When it comes to food and digestion, each individual is different and needs to find out what works for them. In general I do not recommend eating a large meal within 2 hours of a class. If you must eat within 2 hours of a class then a light meal or snack that is easily digested is best. 
                                    

                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <a data-toggle="collapse" data-parent="#accordion-one" href="#accordion-one-link11"><h3 class="panel-title">How do I pay for classes? <span class="pull-right white-text"><i class="fa fa-plus white-text"></i></span></h3></a>
                            </div>
                            <div id="accordion-one-link11" class="panel-collapse collapse">
                                <div class="panel-body">
                                   
                                    
                                    I prefer a direct transfer/ Google Pay. You can also pay through cash/cheque.  

                                </div>
                            </div>
                        </div>
                        <!-- end accordion item -->
                    </div>


                    



                    <a class=" icon-btn btn-success contact-icon  padding-one margin-three" href="contact.php" style="background-color: #fe0204;"> BOOK A FREE CONSULTATION       <i class="fa fa-arrow-circle-right white-text"></i></a>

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