<!DOCTYPE html>
<html lang="en">

<?php include('header.php') ?>
<?php include('home.php') ?>
<?php include('packages.php') ?>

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

        <!-- ======= Form for Upgrade Or Renewal ======= -->

        <section class="inner-page packages">
            <div class="container">
                <div class="section-title" data-aos="fade-down" data-aos-delay="200">
                    <h2>Renewal / Upgrade</h2>
                    <p>Renewal / Upgrade Details</p>
                </div>
                <form method="POST" class="d-flex justify-content-center fill-up-form" id="renewal_upgrade_form" enctype="multipart/form-data">
                    <div class="container-fluid fill-up-form" data-aos-delay="100">
                        <div class="form-group col-12">
                            <h4>REQUEST FOR RENEWAL / UPGRADE</h4>
                        </div>
                        <div class="row g-3 mt-1 ml-auto">
                            <div class="form-group col-12">
                                <div class="col-12 table-responsive-lg">
                                    <table class="table table-bordered table-hover table-responsive table-package-details">
                                        <thead>
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>ClientID</th>
                                                <th>Franchisee Name</th>
                                                <th>Email Address</th>
                                                <th>Availed Package</th>
                                                <th>Term (Year)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $packages->renewal_upgrade_lists(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 submit-form" hidden>
                            <div class="form-group col-12">
                                <label>Over Counter</label>
                                <input type="text" value="0" class="form-control" name="select_over_counter" id="select_over_counter"/>
                            </div>
                            <div class="form-group col-12">
                                <label>Online Payment</label>
                                <input type="text" value="0" class="form-control" name="select_gcash" id="select_gcash"/>
                                <input type="text" value="0" class="form-control" name="select_paymaya" id="select_paymaya"/>
                                <input type="text" value="0" class="form-control" name="select_paypal" id="select_paypal"/>
                            </div>
                            <div class="form-group col-12">
                                <label>Bank Transfer</label>
                                <input type="text" value="0" class="form-control" name="select_metrobank" id="select_metrobank"/>
                                <input type="text" value="0" class="form-control" name="select_bdo" id="select_bdo"/>
                                <input type="text" value="0" class="form-control" name="select_bpi" id="select_bpi"/>
                            </div>
                            <div class="form-group col-12">
                                <label>Remittance</label>
                                <input type="text" value="0" class="form-control" name="select_cebuana" id="select_cebuana"/>
                            </div>
                        </div>
                        <?php $packages->renewal_upgrade_details(); ?>
                    </div>
                </form>
            </div>
        </section>
        
        <!-- ======= End Form Request for Upgrade Or Renewal ======= -->

    </main>

</body>

<?php include('footer.php'); ?>
<script src="public/vendor/dropzonejs/min/dropzone.min.js"></script>
<script src="resources/renew_upgrade.js"></script>

</html>