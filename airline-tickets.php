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
                        <li>Airline Tickets</li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- ======= End Breadcrumbs ======= -->

        <!-- ======= Airline Tickets ======= -->

        <section class="inner-page packages">
            <div class="container">
                <div class="row">
                    <div class="form-group col-md-6 fill_up_form">
                        <div class="col-md-12 col-xl-12 col-lg-12 submit-form">
                            <div class="col-lg-12 col-md-12 d-flex align-items-stretch" data-aos="fade-right" data-aos-delay="200">
                                <div class="description">
                                    <div class="description-img">
                                        <img src="public/img/services/posters/airline-ticketing.jpg" class="img-fluid" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>                            
                    </div>
                    <div class="form-group col-md-6">
                        <div class="section-title" data-aos="fade-down" data-aos-delay="200">
                            <h2>Ticketing</h2>
                            <p>Airline Ticketing</p>
                        </div>
                    <div class="content d-flex flex-column justify-content-center" data-aos="fade-right" data-aos-delay="200">
                    <p>
                        "Fligh high with our partners Airlines with heartfelt and don't  hesitate to contact us to further assistance to our destinations."
                    </p>
                </div>                       
            </div>
        </section>

        <!-- ======= Airline Tickets ======= -->

    </main>

    <!-- ======= End Main ======= -->
    
</body>

<?php include('footer.php'); ?>

</html>