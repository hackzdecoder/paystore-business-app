<!DOCTYPE html>
<html lang="en">

<?php include('header.php') ?>
<?php include('home.php') ?>

<body>

    <!-- ======= Header ======= -->

    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center justify-content-lg-between">
            <a href="<?php $redirect->home_redirect(); ?>" class="logo me-auto me-lg-0">
                <img src="public/img/logo.png" alt="" class="img-fluid">
            </a>
        </div>
    </header>

    <!-- ======= End Header ======= -->

    <!-- ======= Main ======= -->

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->

        <section class="breadcrumbs" data-aos="fade-down" data-aos-delay="200">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2></h2>
                    <ol>
                        <li><a href="<?php $redirect->home_redirect(); ?>">Home</a></li>
                        <li>All In Tour Package</li>
                    </ol>
                </div>
            </div>
        </section>
        
        <!-- ======= End Breadcrumbs ======= -->

        <!-- ======= Tour Packages ======= -->

        <section class="inner-page packages">
            <div class="container">
                <div class="row">
                    <div class="form-group col-md-6 fill_up_form">
                        <div class="col-md-12 col-xl-12 col-lg-12 submit-form">
                            <div class="col-lg-12 col-md-12 d-flex align-items-stretch" data-aos="fade-right" data-aos-delay="200">
                                <div class="description">
                                    <div class="description-img">
                                        <img src="public/img/services/posters/all-in-packages.jpg" class="img-fluid" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>                            
                    </div>
                    <div class="form-group col-md-6">
                        <div class="section-title" data-aos="fade-down" data-aos-delay="200">
                            <h2>ALL IN</h2>
                            <p>Tour Package</p>
                        </div>
                    <div class="content d-flex flex-column justify-content-center" style="margin-top: -30px;">
                        <p class="col-md-12">"Make your dream vacation a reality. We provide AFORDABLE yet INCREDIBLE Tour Packages to your favorite destinations not only here in the Philippines but also throughout Asia, where you can experience the city, the beach, the culture, the people, the food, and the history of each destination we offer. Because we think that traveling is not only for leisure but also for growth."</p>
                
                        <div class="row text-dark">
                            <p class="col-md-6"><strong>International Destinations</strong><br>• Bali Indonesia <br>• Bangkok <br>• Ho Chi Minh<br>• Hongkong <br>• Malaysia <br>• Osaka Japan <br>• Taipei</p>
                            <p class="col-md-6"><strong>Domestic Destinations</strong><br>• Baguio <br>• Bohol <br>• Boracay<br>• Cebu <br>• Coron <br>• El Nido <br>• Palawan</p>
                    
                        </div>
                    </div>
                </div>                       
            </div>
        </section>

        <!-- ======= End Tour Packages ======= -->

    </main>

    <!-- ======= End Main ======= -->
    
</body>

<?php include('footer.php'); ?>

</html>