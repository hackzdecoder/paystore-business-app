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

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->

        <section class="breadcrumbs" data-aos="fade-down" data-aos-delay="200">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <h2></h2>
                    <ol>
                        <li><a href="<?php $redirect->home_redirect(); ?>">Home</a></li>
                        <li>Request for Renewal or Upgrade</li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- ======= End Breadcrumbs ======= -->

        <!-- ======= Form Request for Upgrade Or Renewal ======= -->

        <section class="inner-page packages">
            <div class="container">
                <div class="section-title" data-aos="fade-down" data-aos-delay="200">
                    <h2>Request for Renewal / Upgrade</h2>
                    <p>Request for Renewal / Upgrade Account</p>
                </div>
                <form method="POST" id="request_renewal_upgrade_form" enctype="multipart/form-data">
                    <div class="container">
                        <div class="row g-3 fill-up-form">
                            <div class="form-group col-12 submit-form">
                                <div class="row g-3" data-aos="fade-left" data-aos-delay="100">
                                    <div class="form-group col-12">
                                        <h4>REQUEST FOR RENEWAL / UPGRADE</h4>
                                    </div>
                                    <div class="form-group col-12">
                                        <hr/>
                                    </div>
                                    <div class="form-group col-12" hidden>
                                        <input type="text" class="form-control" name="submit_mailer" id="submit_mailer">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>E mail Address</label> <span class="text-danger">*</span>
                                        <label class="text-sm text-danger error" for="email_address"></label>
                                        <div class="input-group">
                                            <input type="email" class="form-control" name="email_address" id="email_address" placeholder="Valid E-mail Address"/>
                                            <button type="submit" class="btn btn-danger text-white" name="submit_email_verification" id="submit_email_verification">Submit <img id="send-email-loader" src="public/img/spinner.gif" alt="loading" width="20px"/></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                    
                    </div>
                </form>            
            </div>
        </section>
        
        <!-- ======= End Form Request for Upgrade Or Renewal ======= -->

    </main>

</body>

<?php include('footer.php'); ?>

</html>