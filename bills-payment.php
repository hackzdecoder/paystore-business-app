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
                        <li>Bills Payment</li>
                    </ol>
                </div>
            </div>
        </section>
        
        <!-- ======= End Breadcrumbs ======= -->

        <!-- ======= Bills Payment ======= -->

        <section class="inner-page packages">
            <div class="container">
                <div class="section-title" data-aos="fade-down" data-aos-delay="200">
                    <h2>Bills Payment</h2>
                    <p>Bills Payment</p>
                </div>
                <div class="billspayment" id="billspayment">
                    <div class="row">
                        <div class="form-group col-md-6 fill_up_form">
                            <div class="col-md-12 col-xl-12 col-lg-12 submit-form">
                                <div class="col-lg-12 col-md-12 d-flex align-items-stretch" data-aos="fade-right" data-aos-delay="200">
                                    <div class="description">
                                        <div class="description-img">
                                            <img src="public/img/services/posters/our-partners.jpg" class="img-fluid" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>                            
                        </div>
                        <div class="form-group col-md-6">
                            <div class="content d-flex flex-column justify-content-center" style="margin-top: 10px;">
                                <h3 class="text-dark">Our Partners</h3>
                                <p>
                                    Pay your bills  through Paystore Business Center that  you make it easy to pay. And no need to wait in long line up anymore.
                                </p><br>
                                <div class="row">
                                    <div class="col-md-6 d-md-flex align-items-md-stretch">
                                        <div class="count-box">
                                            <i class='bx bx-bolt-circle'></i>
                                            <h4>Electricity Utilities</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-md-flex align-items-md-stretch">
                                        <div class="count-box">
                                            <i class='bx bxs-droplet-half'></i>
                                            <h4>Water Utilities</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-md-flex align-items-md-stretch">
                                        <div class="count-box">
                                            <i class='bx bx-laptop' ></i>
                                            <h4>Cable/Internet</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-md-flex align-items-md-stretch">
                                        <div class="count-box">
                                            <i class='bx bxs-landmark'></i>
                                            <h4>Government</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-md-flex align-items-md-stretch">
                                        <div class="count-box">
                                            <i class='bx bx-book-open'></i>
                                            <h4>Schools</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-md-flex align-items-md-stretch">
                                        <div class="count-box">
                                            <i class='bx bx-calendar-plus'></i>
                                            <h4>Insurance</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                    
                </div>           
            </div>
        </section>

        <!-- ======= End Bills Payment ======= -->

    </main>

    <!-- ======= End Main ======= -->
    
</body>

<?php include('footer.php'); ?>

</html>