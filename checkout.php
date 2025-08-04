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
                        <li>Checkout Package</li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- ======= End Breadcrumbs ======= -->

        <!-- ======= Form Application ======= -->
        
        <section class="inner-page packages">
            <div class="container" data-aos="fade-up">
                <div class="section-title" data-aos="fade-left" data-aos-delay="100">
                    <h2>Checkout</h2>
                    <p>Checkout Details</p>
                </div>
                <form method="POST" id="client-application-form" enctype="multipart/form-data">
                    <div class="content">
                        <div class="row fill_up_form">
                            <div class="form-group col-md-6">
                                <?php echo $packages->poster_image(); ?>
                                <?php echo $packages->poster_ads(); ?>
                            </div>
                            <div class="form-group col-md-6">
                                <?php echo $packages->checkout_package_details(); ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- ======= End Form Application ======= -->

        <!-- ======= Modal Package Details ======= -->
        <form method="POST" class="d-flex justify-content-center fill-up-form" id="franchisee_application_form">
            <div class="modal fade" id="modal_franchisee_application" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">FORM APPLICATION</h4>
                            <?php $packages->renewal_upgrade_form(); ?>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="form-group">
                                    <div class="row g-3 mt-0">
                                        <div class="form-group col-12">
                                            <h4>FRANCHISEE DETAILS</h4>
                                        </div>
                                    </div>
                                    <div class="submit-form mt-3">
                                        <div class="row g-3">
                                            <div class="form-group col-12 ml-auto" hidden>
                                                <input type="text" value="<?php $packages->generate_id(); ?>" class="form-control" name="client_id" id="client_id"/>
                                                <input type="text" value="<?php $packages->contract_id(); ?>" class="form-control" name="contract_id" id="contract_id"/>
                                                <input type="text" value="<?php echo $_GET['package'] ?>" class="form-control" name="package_category_id" id="package_category_id"/>
                                                <input type="text" class="form-control" name="client_application" id="client_application"/>
                                            </div>
                                            <div class="form-group col-md-8 ml-auto">
                                                <label>Full Name</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="name_of_franchisee"></label>
                                                <input type="text" class="form-control" name="name_of_franchisee" id="name_of_franchisee" placeholder="Full Name"/>
                                            </div>
                                            <div class="form-group col-md-4 ml-auto">
                                                <label>Date of Birth</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="date_of_birth"></label>
                                                <input type="date" class="form-control" name="date_of_birth" id="date_of_birth"/>
                                            </div>
                                            <div class="form-group col-md-2 ml-auto">
                                                <label>Age</label>
                                                <label class="text-sm text-danger error" for="age"></label>
                                                <input type="number" class="form-control bg-transparent" name="age" id="age" readOnly/>
                                            </div>
                                            <div class="form-group col-md-6 ml-auto">
                                                <label>Place Of Birth</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="place_of_birth"></label>
                                                <input type="text" class="form-control" name="place_of_birth" id="place_of_birth" placeholder="Place of Birth"/>
                                            </div>
                                            <div class="form-group col-md-4 ml-auto">
                                                <label>Nationality</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="nationality"></label>
                                                <input type="text" class="form-control" name="nationality" id="nationality" placeholder="Nationality"/>
                                            </div>
                                            <div class="form-group col-12 ml-auto">
                                                <label>Present Address</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="present_address"></label>
                                                <input type="text" class="form-control" name="present_address" id="present_address" placeholder="Present Address"/>
                                            </div>
                                            <div class="form-group col-12 ml-auto">
                                                <label>Permanent Address</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="permanent_address"></label>
                                                <input type="text" class="form-control" name="permanent_address" id="permanent_address" placeholder="Permanent Address"/>
                                            </div>
                                            <div class="form-group col-md-8 ml-auto">
                                                <label>Zip Code</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="zip_code"></label>
                                                <input type="number" class="form-control" name="zip_code" id="zip_code" placeholder="Zip Code"/>
                                            </div>
                                            <div class="form-group col-md-4 ml-auto">
                                                <label>Years of Residency</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="years_of_residency"></label>
                                                <input type="number" class="form-control" name="years_of_residency" id="years_of_residency" placeholder="Years of Residency"/>
                                            </div>
                                            <div class="form-group col-md-6 ml-auto">
                                                <label>Email Address</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="email_address"></label>
                                                <input type="email" class="form-control" name="email_address" id="email_address" placeholder="Email Address"/>
                                            </div>
                                            <div class="form-group col-md-6 ml-auto">
                                                <label>Contact No</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="contact_no"></label>
                                                <input type="number" class="form-control" name="contact_no" id="contact_no" placeholder="Contact No."/>
                                            </div>
                                            <div class="form-group col-md-6 ml-auto">
                                                <label>Primary ID's</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="primary_id"></label>
                                                <select class="form-control form-select" name="primary_id" id="primary_id">
                                                    <option value="0">-- Primary ID Type --</option>
                                                    <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                                                    <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                                                    <option value="3">GSIS ID or GSIS UMID Card Government Service Inusrance</option>
                                                    <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                                                    <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                                                    <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                                                    <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                                                    <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                                                    <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                                                    <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                                                    <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                                                    <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                                                    <option value="13">National Bureau of Investigation (NBI)</option>
                                                    <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                                                    <option value="15">PhilHealth ID (digitalized PVC)</option>
                                                    <option value="16">Government Office and GOCC ID</option>
                                                    <option value="17">Integrated Bar of the Philippines ID</option>
                                                    <option value="18">School ID (for students) from the current School or University</option>
                                                    <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                                                    <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6 ml-auto">
                                                <label>Secondary ID's</label> <span class="text-info">(Optional)</span>
                                                <!-- <label class="text-sm text-danger error" for="secondary_id"></label> -->
                                                <select class="form-control form-select" name="secondary_id" id="secondary_id">
                                                    <option value="0">-- Secondary ID Type --</option>
                                                    <option value="1">TIN ID</option>
                                                    <option value="2">POSTAL ID (issued 2015 onwards)</option>
                                                    <option value="3">Barangay Certification</option>
                                                    <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                                                    <option value="5">Seaman`s Book</option>
                                                    <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                                                    <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                                                    <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                                                    <option value="9">Police Clearance / PNP Certification</option>
                                                    <option value="10">Barangay Clearance</option>
                                                    <option value="11">Cedula or Community Tax Certificate</option>
                                                    <option value="12">Government Service Record</option>
                                                    <option value="13">Elementary or High School Form 137 for Students</option>
                                                    <option value="14">Transcript of Records from University or College</option>
                                                    <option value="15">Land Title</option>
                                                    <option value="16">PSA Marriage Contract</option>
                                                    <option value="17">PSA Birth Certificate</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="submit-form mt-3" hidden>
                                        <div class="row g-3">
                                            <div class="form-group col-12 ml-auto">
                                                <label>Over Counter</label>
                                                <input type="text" value="0" class="form-control" name="select_over_counter" id="select_over_counter"/>
                                            </div>
                                            <div class="form-group col-12 ml-auto">
                                                <label>Online Payment</label>
                                                <input type="text" value="0" class="form-control" name="select_gcash" id="select_gcash"/>
                                                <input type="text" value="0" class="form-control" name="select_paymaya" id="select_paymaya"/>
                                                <input type="text" value="0" class="form-control" name="select_paypal" id="select_paypal"/>
                                            </div>
                                            <div class="form-group col-12 ml-auto">
                                                <label>Bank Transfer</label>
                                                <input type="text" value="0" class="form-control" name="select_metrobank" id="select_metrobank"/>
                                                <input type="text" value="0" class="form-control" name="select_bdo" id="select_bdo"/>
                                                <input type="text" value="0" class="form-control" name="select_bpi" id="select_bpi"/>
                                            </div>
                                            <div class="form-group col-12 ml-auto">
                                                <label>Remittance</label>
                                                <input type="text" value="0" class="form-control" name="select_cebuana" id="select_cebuana"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="submit-form mt-4">
                                        <div class="row g-3">
                                            <div class="form-group col-12 ml-auto">
                                                <div class="row g-3">
                                                    <div class="form-group col-12">
                                                        <h4>PAYMENT DETAILS</h4>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col-12 ml-auto">
                                                <div class="alert alert-info mt-2">
                                                    <div class="alert-body">
                                                        <div class="alert-title"><strong>Tip Information</strong> <h4 class="bx bxs-error bx-flashing mt-3"></h4></div>
                                                        <br/>
                                                        <ul>
                                                            <li class="nav-link"><i class='bi bi-check'></i> You can attach multiple reference no. by clicking add reference no.</li>
                                                            <li class="nav-link"><i class='bi bi-check'></i> Please make sure that your payment slip has been processed by your choosen type of transaction</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-2">
                                        <div class="form-group col-md-3">
                                            <div class="row g-3">
                                                <label>Payment Transaction</label>
                                                <div class="col-12 ms-4">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input" name="payment_method" id="over_the_counter"/>
                                                        <label class="form-check-label">Over the counter</label>
                                                    </div>
                                                    <div class="form-check mt-3">
                                                        <input type="checkbox" class="form-check-input" name="payment_method" id="online_payment"/>
                                                        <label class="form-check-label">Online Payment</label>
                                                    </div>
                                                    <div class="form-check mt-3">
                                                        <input type="checkbox" class="form-check-input" name="payment_method" id="bank"/>
                                                        <label class="form-check-label">Bank </label>
                                                    </div>
                                                    <div class="form-check mt-3">
                                                        <input type="checkbox" class="form-check-input" name="payment_method" id="remittance"/>
                                                        <label class="form-check-label">Remittance</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">                                        
                                            <div class="row g-3">
                                                <label>Payment Mode</label>
                                                <div class="col-12" id="over-counter-payment-transfers">
                                                    <div class="form-group col-12">
                                                        <div class="form-check">
                                                            <img src="public/img/logo.png" alt="..." width="70%"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12" id="online-payment-transfers">
                                                    <label class="text-sm text-danger error" for="online_payment"></label>
                                                    <div class="form-group col-12">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="online_payment" id="gcash"/>
                                                            <img src="public/img/payment-transactions/gcash.png" alt="..." width="30%"/>
                                                        </div>
                                                        &nbsp;&nbsp;
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="online_payment" id="paymaya"/>
                                                            <img src="public/img/payment-transactions/paymaya.png" alt="..." width="70%"/>
                                                        </div>
                                                        &nbsp;&nbsp;
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="online_payment" id="paypal"/>
                                                            <img src="public/img/payment-transactions/paypal.png" alt="..." width="70%"/>
                                                        </div>                                                    
                                                    </div>
                                                </div>
                                                <div class="col-12" id="bank-transfers">
                                                    <label class="text-sm text-danger error" for="bank_transfers"></label>
                                                    <div class="form-group col-12">
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="bank_transfers" id="metrobank"/>
                                                            <img src="public/img/payment-transactions/metrobank.png" alt="..." width="160px"/>
                                                        </div>
                                                        &nbsp;&nbsp;
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="bank_transfers" id="bdo"/>
                                                            <img src="public/img/payment-transactions/bdo.png" alt="..." width="110px"/>
                                                        </div>
                                                        &nbsp;&nbsp;
                                                        <div class="form-check">
                                                            <input type="checkbox" class="form-check-input" name="bank_transfers" id="bpi"/>
                                                            <img src="public/img/payment-transactions/bpi.png" alt="..." width="110px"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12" id="remittance-transfers">
                                                    <div class="form-group col-12">
                                                        <label class="text-sm text-danger error" for="remittance"></label><br/>
                                                        <div class="form-check form-check-inline">
                                                            <input type="checkbox" class="form-check-input" name="remittance" id="cebuana"/>
                                                            <img src="public/img/payment-transactions/cebuana.png" alt="..." width="130px"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <div class="submit-form">
                                                <div class="row g-3">
                                                    <label>Payment Reference</label>
                                                    <div class="form-group col-12 ml-auto" id="over-counter-transfers">
                                                        <div class="form-group col-12">
                                                            <label>Reference No</label> <span class="text-danger">*</span>
                                                            <label class="text-sm text-danger error" for="reference_no"></label>
                                                            <input type="text" class="form-control bg-transparent mt-2" name="reference_no" id="reference_no" placeholder=" Reference No."/>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-12 ml-auto" id="gcash-reference-no">
                                                        <label>(G Cash) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="gcash_reference_no"></label>
                                                        <textarea class="form-control bg-transparent" name="gcash_reference_no" id="gcash_reference_no" placeholder="------------,-----------,-------------" readOnly></textarea>
                                                        <div class="row g-3">
                                                            <div class="form-group col-12">
                                                                <input type="text" class="form-control bg-transparent mt-2" name="add_gcash_reference_no" id="add_gcash_reference_no" placeholder="Reference ID / Reference No."/>
                                                            </div>
                                                            <div class="form-group col-12">
                                                                <div class="row float-end">
                                                                    <div class="col-12">
                                                                        <a href="javascript:void(0);" class="btn btn-primary btn-sm" id="add-reference-no-gcash"><i class="bi bi-plus"></i> Add Reference No</a>
                                                                        <a href="javascript:void(0);" class="btn btn-success btn-sm" id="save-reference-no-gcash"><i class="bi bi-check"></i> Save</a>
                                                                        <a href="javascript:void(0);" class="btn btn-secondary btn-sm" id="cancel-reference-no-gcash"><i class="bi bi-x"></i> Clear</a>
                                                                    </div>
                                                                </div>                                                        
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-12 mt-3 ml-auto" id="paymaya-reference-no">
                                                        <label>(Paymaya) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="paymaya_reference_no"></label>
                                                        <textarea class="form-control bg-transparent" name="paymaya_reference_no" id="paymaya_reference_no" placeholder="------------,-----------,-------------" readOnly></textarea>
                                                        <div class="row g-3">
                                                            <div class="form-group col-12">
                                                                <input type="text" class="form-control bg-transparent mt-2" name="add_paymaya_reference_no" id="add_paymaya_reference_no" placeholder="Reference ID / Reference No."/>
                                                            </div>
                                                            <div class="form-group col-12">
                                                                <div class="row float-end">
                                                                    <div class="col-12">
                                                                        <a href="javascript:void(0);" class="btn btn-primary btn-sm" id="add-reference-no-paymaya"><i class="bi bi-plus"></i> Add Reference No</a>
                                                                        <a href="javascript:void(0);" class="btn btn-success btn-sm" id="save-reference-no-paymaya"><i class="bi bi-check"></i> Save</a>
                                                                        <a href="javascript:void(0);" class="btn btn-secondary btn-sm" id="cancel-reference-no-paymaya"><i class="bi bi-x"></i> Clear</a>
                                                                    </div>
                                                                </div>                                                        
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-12 mt-3 ml-auto" id="paypal-reference-no">
                                                        <label>(Paypal) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="paypal_reference_no"></label>
                                                        <textarea class="form-control bg-transparent" name="paypal_reference_no" id="paypal_reference_no" placeholder="------------,-----------,-------------" readOnly></textarea>
                                                        <div class="row g-3">
                                                            <div class="form-group col-12">
                                                                <input type="text" class="form-control bg-transparent mt-2" name="add_paypal_reference_no" id="add_paypal_reference_no" placeholder="Reference ID / Reference No."/>
                                                            </div>
                                                            <div class="form-group col-12">
                                                                <div class="row float-end">
                                                                    <div class="col-12">
                                                                        <a href="javascript:void(0);" class="btn btn-primary btn-sm" id="add-reference-no-paypal"><i class="bi bi-plus"></i> Add Reference No</a>
                                                                        <a href="javascript:void(0);" class="btn btn-success btn-sm" id="save-reference-no-paypal"><i class="bi bi-check"></i> Save</a>
                                                                        <a href="javascript:void(0);" class="btn btn-secondary btn-sm" id="cancel-reference-no-paypal"><i class="bi bi-x"></i> Clear</a>
                                                                    </div>
                                                                </div>                                                        
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-12 mt-3 ml-auto" id="metrobank-reference-no">
                                                        <label>(Metrobank) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="metrobank_reference_no"></label>
                                                        <input type="text" class="form-control" name="metrobank_reference_no" id="metrobank_reference_no" placeholder="Reference ID / Reference No." maxlength="12"/>
                                                    </div>
                                                    <div class="form-group col-12 mt-3 ml-auto" id="bdo-reference-no">
                                                        <label>(BDO) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="bdo_reference_no"></label>
                                                        <input type="text" class="form-control" name="bdo_reference_no" id="bdo_reference_no" placeholder="Reference ID / Reference No." maxlength="12"/>
                                                    </div>
                                                    <div class="form-group col-12 mt-3 ml-auto" id="bpi-reference-no">
                                                        <label>(BPI) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="bpi_reference_no"></label>
                                                        <input type="text" class="form-control" name="bpi_reference_no" id="bpi_reference_no" placeholder="Reference ID / Reference No." maxlength="13"/>
                                                    </div>
                                                    <div class="form-group col-12 mt-3 ml-auto" id="cebuana-control-no">
                                                        <label>Control No.</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="cebuana_control_no"></label>
                                                        <input type="text" class="form-control" name="cebuana_control_no" id="cebuana_control_no" placeholder="Reference ID / Reference No."/>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="submit-form mt-5">
                                        <div class="row g-3">
                                            <div class="form-group col-md-6">
                                                <div class="row g-3">
                                                    <div class="form-group col-12 ml-auto">
                                                        <div class="alert alert-info">
                                                            <div class="alert-body">
                                                                <div class="alert-title"><strong>Tip Information</strong> <h4 class="bx bxs-error bx-flashing mt-3"></h4></div>
                                                                <ul>
                                                                    <li class='nav-link'><i class='bi bi-check'></i> Maximum of 5 files can be attach</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-12 ml-auto">
                                                        <label>Amount to pay</label> <span class="text-danger">*</span>
                                                        <label class="text-sm text-danger error" for="amount_paid"></label>
                                                        <input type="number" value="<?php $packages->payment_amount(); ?>" class="form-control bg-transparent" name="amount_paid" id="amount_paid" placeholder="0.00" ReadOnly/>
                                                    </div>
                                                    <div class="form-group col-12 ml-auto">
                                                        <label>Proof of Payment </label><small class="text-info"> (Maximum of 5 attachment)</small>
                                                        <span class="text-danger"> *</span>
                                                        <div class="dropzone" id="mydropzone"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <div class="row g-3">
                                                    <div class="form-group col-12">
                                                        <div class="row g-3">
                                                            <div class="form-group col-12">
                                                                <h4>PACKAGE DESCRIPTION</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group col-12 ml-auto">
                                                        <label>Package Name</label>
                                                        <input type="text" value="<?php $packages->package_name(); ?>" class="form-control" name="package_name" id="package_name" readOnly/>
                                                    </div>
                                                    <div class="form-group col-12 ml-auto">
                                                        <label>Package Price</label>
                                                        <input type="text"  value="<?php $packages->payment_amount(); ?>" class="form-control" name="package_price" id="package_price" readOnly/>
                                                    </div>
                                                    <div class="form-group col-12 ml-auto">
                                                        <label>Terms (Year)</label>
                                                        <input type="text" value="<?php $packages->package_year_terms(); ?>" class="form-control" name="years_of_term" id="years_of_term" readOnly/>
                                                    </div>                                                
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 mt-3">
                                        <div class="form-group col-md-6">
                                            <div class="row g-3">
                                                <div class="form-group col-12">
                                                    <h4>SURVEY INFORMATION</h4>
                                                </div>
                                                <div class="form-group col-12">
                                                    <small>A. How did you know about Paystore Business Center?</small>
                                                    <span class="text-danger">*</span>
                                                    <label class="text-sm text-danger error" for="question_a"></label>
                                                    <div class="form-group col-12 p-4">
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" name="question_a" class="form-check-input" id="question_a" value="Web"/>
                                                            <label class="form-check-label">Web</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" name="question_a" class="form-check-input" id="question_a" value="Ads"/>
                                                            <label class="form-check-label">Ads</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" name="question_a" class="form-check-input" id="question_a" value="Friend/Relative"/>
                                                            <label class="form-check-label">Friend/Relative</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input type="radio" name="question_a" class="form-check-input" id="question_a" value="Referral"/>
                                                            <label class="form-check-label">Referral</label>
                                                        </div>
                                                    </div>
                                                    <div class="row g-3">
                                                        <div class="form-group col-12 submit-form">
                                                            <small class="font-18">B. What other Business are you looking to invest?</small>
                                                            <span class="text-danger">*</span>
                                                            <label class="text-sm text-danger error" for="question_b"></label>
                                                            <textarea class="form-control" name="question_b" id="question_b" placeholder="Specify your answer"></textarea>
                                                        </div>
                                                        <div class="form-group col-12 submit-form">
                                                            <small>C. I am interested to Franchise to Paystore Business Center because :</small>
                                                            <span class="text-danger">*</span>
                                                            <label class="text-sm text-danger error" for="question_c"></label>
                                                            <textarea class="form-control" name="question_c" id="question_c" placeholder="Specify your answer"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <div class="row g-3">
                                                <div class="form-group col-12">
                                                    <h4>REFERRAL DETAILS</h4>
                                                </div>
                                                <div class="form-group col-12 submit-form">
                                                    <label>Agent Code</label> <span class="text-danger">*</span>
                                                    <label class="text-sm text-danger error" for="agent_code"></label>
                                                    <input type="text" value="<?php $packages->agent_code(); ?>" class="form-control" name="agent_code" id="agent_code" placeholder="Agent Code"/>
                                                </div>
                                                <div class="form-group col-12 submit-form">
                                                    <label>Agent Name</label> <span class="text-danger">*</span>
                                                    <label class="text-sm text-danger error" for="agent_name"></label>
                                                    <input type="text" class="form-control" name="agent_name" id="agent_name" placeholder="Agent Name"/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>                        
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-danger btn-block" id="btn_submit_application"><i class="bi bi-check" id="check-icon"></i><img id="send-email-loader" src="public/img/spinner.gif" alt="loading" width="20px"/> Submit</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" id="btn_client_application_close"><i class="bi bi-x"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <!-- ======= End Modal Package Details ======= -->

    </main>

</body>

<?php include('footer.php'); ?>
<script src="public/vendor/dropzonejs/min/dropzone.min.js"></script>
<script src="resources/checkout.js?rs=4.0.0"></script>

</html>