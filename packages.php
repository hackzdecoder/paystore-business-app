<?php

require('databases/config/db.config.php');

class Packages extends Database {

    protected function generateID($length = 10) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz!@#$%^&*()-+';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function generate_id(){

        // echo "CLID-" . strtoupper(substr(md5($this->generateID()), 0, 5)) . '-' . str_pad(0, 6, "0", STR_PAD_LEFT) . '-' . date('Y');

        echo md5($this->generateID());

    }

    public function contract_id(){

        echo md5($this->generateID());
        
    }

    public function transaction_id(){

        echo "TRANSID-" . strtoupper(substr(md5($this->generateID()), 0, 8)) . '-' . date('Y');

    }

    public function agent_code(){

        echo "AC-" . strtoupper(substr(md5(uniqid()), 0, 8));

    }

    public function renewal_upgrade_form(){

        $query_package_name = $this->connection->prepare(
                                                    
            "SELECT package_id,
                    category_id,
                    package_name,
                    package_type
            
            FROM package_categories                
            
            WHERE category_id = '".trim($_GET['package'], "'")."'"

        );

        $query_package_name->execute();

        $package_name = $query_package_name->fetch(PDO::FETCH_ASSOC);

        if ($package_name['package_name'] != 'ATM WITHDRAWAL' && $package_name['package_name'] != 'CREDIT SWIPER'){
                                            
            ?><a href="request-renewal-upgrade" class="btn btn-outline-success btn-block float-end" target="_blank"><i class="bx bx-pencil"></i> Renewal / Upgrade</a><?php

        }

    }

    public function package_cart() {

        $query_package_poster = $this->connection->prepare(
            
            "SELECT package_id,
                    package_image, 
                    package_title
            
            FROM packages"

        );

        $query_package_poster->execute();

        $package_carts = $query_package_poster->fetchAll(PDO::FETCH_ASSOC);

        foreach ($package_carts as $cart) {

            ?>

                <div class="col-lg-4 d-flex align-items-stretch">
                    <div class="description" data-aos="fade-up" data-aos-delay="200">
                        <div class="description-img">
                            <img src="public/img/accounts/<?php echo $cart['package_image']; ?>" class="img-fluid" alt="">
                        </div>
                        <div class="description-info">
                            <h4><?php echo $cart['package_title']; ?></h4>
                            <div class="select-package-descriptions-head">
                                <strong class="text-white">Select Package</strong>
                            </div>
                            <div class="select-package-descriptions-content">
                                <ul class="text-muted mt-1 nav">

                                    <?php

                                        $query_package_name = $this->connection->prepare(
                                                    
                                            "SELECT package_id,
                                                    category_id, 
                                                    package_name,
                                                    package_type
                                            
                                            FROM package_categories                
                                            
                                            WHERE package_id = '" . $cart['package_id'] . "'"

                                        );

                                        $query_package_name->execute();

                                        $package_cart_name = $query_package_name->fetchAll(PDO::FETCH_ASSOC);

                                        foreach ($package_cart_name as $package_name) {

                                            $package_type = "";

                                            if ($package_name['package_type'] == 'LT') {

                                                $package_type = "Life Time";

                                            } else if ($package_name['package_type'] == '3Y') {

                                                $package_type = "3 Years";

                                            } else if ($package_name['package_type'] == '5Y') {

                                                $package_type = "5 Years";

                                            } else {
                                                
                                                $package_type = "Not Available";

                                            }

                                            ?>
                                            
                                                <li>
                                                    <a href="javascript:void(0)" class="nav-link select-package fs-5" id="<?php echo $package_name['category_id'];?>">
                                                        <i class="bi bi-bookmark-check-fill"></i> <strong><?php echo $package_name['package_name'];?> (<?php echo $package_type;?>)</strong>
                                                    </a>
                                                </li>
                                                
                                            <?php

                                        }

                                    ?>

                                </ul>
                            </div>
                        </div>
                    </div>                            
                </div> 
            
            <?php

        }

    }

    public function view_package_details() {

        if (isset($_REQUEST['selected_package'])) {

            header('Content-type: application/json');

            $query_package_details = $this->connection->prepare(

                "SELECT packages.package_id,
                        packages.package_image, 
                        packages.package_title,
                        package_categories.category_id, 
                        package_categories.package_name,
                        package_categories.package_type,
                        package_categories.service_offers,
                        package_categories.package_inclusions,
                        package_categories.package_price,
                        package_categories.renewal_upgrade_descriptions
                
                FROM packages 
                
                INNER JOIN package_categories
                
                ON packages.package_id = package_categories.package_id
                
                WHERE package_categories.category_id = '" . $_REQUEST['selected_package'] . "'"

            );

            $query_package_details->execute();

            $package_details = $query_package_details->fetch(PDO::FETCH_ASSOC);

            echo json_encode($package_details);

        }

    }

    public function checkout_package() {

        if (isset($_REQUEST['btn_checkout'])) {

            ?><script type="text/javascript">location.href = 'checkout?package=<?php echo $_REQUEST['package_avail']?>';</script><?php

        }

    }

    public function poster_image() {

        $query_package_poster = $this->connection->prepare(
            
            "SELECT packages.package_id,
                    packages.package_image,
                    package_categories.category_id
            
            FROM packages 
            
            INNER JOIN package_categories
            
            ON packages.package_id = package_categories.package_id
            
            WHERE package_categories.category_id = '".trim($_GET['package'], "'")."'"

        );

        $query_package_poster->execute();

        $package_poster = $query_package_poster->fetch(PDO::FETCH_ASSOC);

        ?>

            <div class="col-lg-12 col-md-12 d-flex align-items-stretch" data-aos="fade-right" data-aos-delay="200">
                <div class="description">
                    <div class="description-img">
                        <img src="public/img/accounts/<?php echo $package_poster['package_image']; ?>" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        
        <?php

    }

    public function poster_ads() {

        ?>
            <div class="col-lg-12 col-md-12 d-flex align-items-center" data-aos="fade-right" data-aos-delay="200">
                <div class="description ">
                    <div class="description-img">
                        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators">
                                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                            </ol>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img class="d-block w-100" src="public/img/accounts/ads/paystore-bank-transfers.jpg" alt="First slide">
                                </div>
                                <div class="carousel-item">
                                    <img class="d-block w-100" src="public/img/accounts/ads/pay-through-gcash.jpg" alt="Second slide">
                                </div>
                                <div class="carousel-item">
                                    <img class="d-block w-100" src="public/img/accounts/ads/paystore-service.jpg" alt="Third slide">
                                </div>
                            </div>
                            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        <?php

    }

    public function checkout_package_details() {

        $query_package_details = $this->connection->prepare(
                                                                
            "SELECT packages.package_id,
                    packages.package_image, 
                    packages.package_title,
                    package_categories.package_id,
                    package_categories.category_id, 
                    package_categories.package_name,
                    package_categories.package_type, 
                    package_categories.service_offers,
                    package_categories.package_inclusions,
                    package_categories.package_price,
                    package_categories.renewal_upgrade_descriptions
            
            FROM packages 
            
            INNER JOIN package_categories
            
            ON packages.package_id = package_categories.package_id
            
            WHERE package_categories.category_id = '".trim($_GET['package'], "'")."'"

        );

        $query_package_details->execute();

        $get_data_count = $query_package_details->rowCount();

        if ($get_data_count == 0) {

            $redirect = new HomeRedirect();

            ?><script>window.location.href="<?php $redirect->home_redirect(); ?>"</script><?php

        } else {

            $package_details = $query_package_details->fetch(PDO::FETCH_ASSOC);

            $package_type = "";

            if ($package_details['package_type'] == 'LT') {

                $package_type = "Life Time";

            } else if ($package_details['package_type'] == '3Y') {

                $package_type = "3 Years";

            } else if ($package_details['package_type'] == '5Y') {

                $package_type = "5 Years";

            }

            ?>
                
                <div class="row">
                    <strong class="text-start fs-3"><?php echo $package_details['package_name']; ?> (<?php echo $package_type; ?>)</strong>
                    <strong class="text-end text-secondary fs-4 mt-3">Price : &#8369 <?php echo number_format($package_details['package_price'], 2, '.',  ','); ?></strong>
                    <div class="form-group col-12 mt-2">
                        <strong>Service Offers</strong>
                        <ul class="text-muted mt-3">

                            <?php

                                $comma_str = substr_replace($package_details['service_offers'], "", -1);

                                $comma_str = explode("," , $comma_str);

                                foreach ($comma_str AS $service_offers) {

                                    echo "<li class='nav-link'><i class='bi bi-check'></i><span>" . $service_offers . "</span></li>";

                                }

                            ?>

                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-12 mt-2">
                        <strong>Package Inclusions</strong>
                        <ul class="text-muted mt-3">

                            <?php

                                $comma_str = substr_replace($package_details['package_inclusions'], "", -1);

                                $comma_str = explode("," , $comma_str);

                                foreach ($comma_str AS $package_inclusions) {

                                    echo "<li class='nav-link'><i class='bi bi-check'></i><span>" . $package_inclusions . "</span></li>";

                                }

                            ?>

                        </ul>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="form-group col-12 mt-2">
                        <button type="button" class="btn btn-danger btn-block btn-lg col-12" id="btn_avail_package"><i class="bi bi-cart-check-fill"></i> Avail Package</button>
                    </div>
                    <div class="form-group col-12 mt-2">
                        <a href="../paystore-staging" class="btn btn-dark btn-block btn-lg col-12"><i class="bi bi-reply-fill"></i> Back</a>
                    </div>
                </div>

            <?php

        }

    }

    public function package_name() {

        $query_package_name = $this->connection->prepare(
                                                    
            "SELECT package_id,
                    category_id,
                    package_name,
                    package_type
            
            FROM package_categories                
            
            WHERE category_id = '".trim($_GET['package'], "'")."'"

        );

        $query_package_name->execute();

        $package_name = $query_package_name->fetch(PDO::FETCH_ASSOC);

        echo $package_name['package_name'] . ' (' . $package_name['package_type'] . ')';

    }

    public function package_year_terms() {

        $query_package_type = $this->connection->prepare(
                                                    
            "SELECT package_id,
                    category_id,
                    package_type
            
            FROM package_categories                
            
            WHERE category_id = '".trim($_GET['package'], "'")."'"

        );

        $query_package_type->execute();

        $package_type = $query_package_type->fetch(PDO::FETCH_ASSOC);

        $arrayLists = array(
            "LT" => "Life Time",
            "3Y" => 3,
            "5Y" => 5
        );

        echo $arrayLists[$package_type['package_type']];

    }

    public function payment_amount() {

        $query_payment_amount = $this->connection->prepare(
                                                    
            "SELECT package_id,
                    category_id,
                    package_price
            
            FROM package_categories                
            
            WHERE category_id = '".trim($_GET['package'], "'")."'"

        );

        $query_payment_amount->execute();

        $payment_amount = $query_payment_amount->fetch(PDO::FETCH_ASSOC);

        echo number_format($payment_amount['package_price'], 2, '.', '');

    }

    public function client_franchise_count() {

        $query_client_franchise_count = $this->connection->prepare(
            
            "SELECT clients.id 
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

            WHERE clients.contract_id = '".trim($_GET['contract_id'], "'")."'

            && clients.email_address = '".trim($_GET['email_address'], "'")."'

            && contracts.contract_status = 1"

        );

        $query_client_franchise_count->execute();

        $get_data_count = $query_client_franchise_count->rowCount();

        return $get_data_count;

    }

    public function renewal_upgrade_lists(){

        $query_renewal_upgrade_details = $this->connection->prepare(
            
            "SELECT clients.id AS ID,
                    clients.client_id AS clientID,
                    clients.name_of_franchisee AS Name,
                    clients.email_address AS Email,
                    clients.created_at AS DateCreated,
                    availed_packages.package_name AS PackageName,
                    availed_packages.years_of_term AS YearsTerm

            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

            WHERE clients.contract_id = '".trim($_GET['contract_id'], "'")."'

            && clients.email_address = '".trim($_GET['email_address'], "'")."'

            && contracts.contract_status = 1"

        );

        $query_renewal_upgrade_details->execute();

        $get_data_count = $query_renewal_upgrade_details->rowCount();
                
        if ($get_data_count == 0) {

            $redirect = new HomeRedirect();

            ?><script>window.location.href="<?php $redirect->home_redirect(); ?>"</script><?php
    
        } else {

            $renewal_upgrade_details = $query_renewal_upgrade_details->fetchAll(PDO::FETCH_ASSOC);

            foreach ($renewal_upgrade_details as $client_details) {

                ?>
                
                    <tr>
                        <td hidden><?php echo $client_details['ID']; ?></td>
                        <td><strong><?php echo "CLID-" . strtoupper(substr(md5($client_details['clientID']), 0, 5)) . '-' . str_pad($this->client_franchise_count(), 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($client_details['DateCreated'])); ?></strong></td>
                        <td><?php echo $client_details['Name']; ?></td>
                        <td><?php echo $client_details['Email']; ?></td>
                        <td><?php echo $client_details['PackageName']; ?></td>
                        <td><?php echo $client_details['YearsTerm']; ?></td>
                    </tr>
                    
                <?php

            }

        }

    }

    public function renewal_upgrade_details(){

        $query_package_contract = $this->connection->prepare(

            "SELECT clients.id AS ID,
                    clients.client_id AS clientID,
                    clients.name_of_franchisee AS Name,
                    clients.email_address AS Email,
                    clients.created_at AS DateCreated,
                    contracts.client_id AS clientID,
                    contracts.contract_status AS status,
                    availed_packages.package_category_id AS PackageID,
                    availed_packages.years_of_term AS Terms,
                    availed_packages.package_price AS Price

            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

            WHERE clients.contract_id = '".trim($_GET['contract_id'], "'")."'

            && clients.email_address = '".trim($_GET['email_address'], "'")."'

            && contracts.contract_status = 1"

        );

        $query_package_contract->execute();

        $package_contract = $query_package_contract->fetch(PDO::FETCH_ASSOC);

        if ($package_contract['status'] != 3) {

            ?>
                <div class="row g-3 mt-0">
                    <div class="form-group col-12">
                        <div class="row g-3">
                            <div class="form-group col-12">
                                <h4>PAYMENT DETAILS</h4>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-12">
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
                <div class="row g-3 mt-0">
                    <div class="form-group col-12" hidden>
                        <input type="text" value="<?php echo $package_contract['clientID']; ?>" class="form-control" name="client_id" id="client_id"/>
                        <input type="text" value="<?php $this->contract_id(); ?>" class="form-control" name="contract_id" id="contract_id"/>
                        <input type="text" class="form-control" name="client_application" id="client_application"/>
                        <input type="text" class="form-control" value="<?php echo $package_contract['Name']; ?>" name="name_of_franchisee" id="name_of_franchisee"/>
                        <input type="text" class="form-control" value="<?php echo $package_contract['Email']; ?>" name="email_address" id="email_address"/>
                        <input type="text" class="form-control" value="<?php echo $package_contract['Terms']; ?>Y" name="years_of_term" id="years_of_term"/>
                        <input type="text" class="form-control" value="<?php echo $package_contract['PackageID']; ?>" name="package_category_id" id="package_category_id"/>
                        <input type="text" class="form-control" name="package_upgrade" id="package_upgrade"/>
                        <input type="text" class="form-control" value="<?php echo $package_contract['Price']; ?>" name="package_renew_upgrade_price" id="package_renew_upgrade_price"/>
                    </div>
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
                        <div class="submit-form mt-3">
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
                                <div class="form-group col-12 mt-3" id="paymaya-reference-no">
                                    <label>(Paymaya) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                    <label class="text-sm text-danger error" for="paymaya_reference_no"></label>
                                    <textarea class="form-control bg-transparent" name="paymaya_reference_no" id="paymaya_reference_no" placeholder="------------,-----------,-------------" readOnly></textarea>
                                    <div class="row g-3">
                                        <div class="form-group col-12 ml-auto">
                                            <input type="text" class="form-control bg-transparent mt-2" name="add_paymaya_reference_no" id="add_paymaya_reference_no" placeholder="Reference ID / Reference No."/>
                                        </div>
                                        <div class="form-group col-12 ml-auto">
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
                                <div class="form-group col-12 mt-3" id="paypal-reference-no">
                                    <label>(Paypal) Reference ID / Reference No.</label> <span class="text-danger">*</span>
                                    <label class="text-sm text-danger error" for="paypal_reference_no"></label>
                                    <textarea class="form-control bg-transparent" name="paypal_reference_no" id="paypal_reference_no" placeholder="------------,-----------,-------------" readOnly></textarea>
                                    <div class="row g-3">
                                        <div class="form-group col-12 ml-auto">
                                            <input type="text" class="form-control bg-transparent mt-2" name="add_paypal_reference_no" id="add_paypal_reference_no" placeholder="Reference ID / Reference No."/>
                                        </div>
                                        <div class="form-group col-12 ml-auto">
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
                <div class="row g-3 mt-3">
                    <div class="form-group col-md-6">
                        <div class="submit-form">
                            <div class="row g-3">
                                <div class="form-group col-12">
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
                                    <label class="text-sm text-danger error" for="amount_to_pay"></label>
                                    <input type="number" value="" class="form-control bg-transparent" name="amount_to_pay" id="amount_to_pay" placeholder="0.00" ReadOnly/>
                                </div>
                                <div class="form-group col-12 ml-auto">
                                    <label>Proof of Payment </label><small class="text-info"> (Maximum of 5 attachment)</small>
                                    <span class="text-danger"> *</span>
                                    <div class="dropzone" id="mydropzone"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group col-md-6">
                        <div class="row g-3">
                            <div class="form-group col-12">
                                <div class="row g-3">
                                    <div class="form-group col-12">
                                        <h4 id="renewal_upgrade_title"></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-12 ml-auto">
                                <div class="row g-3">
                                    <div class="form-group col-md-6" id="renewable_package">
                                        <div class="form-check form-check-inline">
                                            <input type="radio" value="renew" name="chk_upgrade_renewal" class="form-check-input" id="renewal_pick"/>
                                            <label class="form-check-label">Renew</label>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-6" id="upgradable_package">
                                        <div class="form-check form-check-inline">
                                            <input type="radio" value="upgrade" name="chk_upgrade_renewal" class="form-check-input" id="upgrade_pick"/>
                                            <label class="form-check-label">Upgrade</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="submit-form">
                                <div class="row g-3">
                                    <div class="form-group col-12 ml-auto">
                                        <label>Your Package (Availed Package)</label>
                                        <input type="text" value="<?php $this->availed_package(); ?>" class="form-control bg-transparent mt-2" name="package_availed" id="package_availed" readOnly/>
                                    </div>
                                    <div class="form-group col-12 ml-auto" id="form_upgrade">
                                        <?php $this->upgrade_to(); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-12">
                                <div class="buttons float-end">
                                    <button type="submit" class="btn btn-danger btn-block" id="btn_submit_renewal_upgrade">
                                        <i class="bi bi-check" id="check-icon"></i>
                                        <img id="send-email-loader" src="public/img/spinner.gif" alt="loading" width="20px"/> 
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php

        }

    }

    public function availed_package() {

        $query_availed_package = $this->connection->prepare(
                                                                
            "SELECT package_name AS PackageName 
            
            FROM availed_packages
            
            WHERE client_id = '" . trim($_GET['client_id'], "'") . "'
            
            && contract_id = '" . trim($_GET['contract_id'], "'") . "'"

        );

        $query_availed_package->execute();

        $availed_package = $query_availed_package->fetch(PDO::FETCH_ASSOC);

        echo $availed_package['PackageName'];

    }

    public function upgrade_to(){

        $query_availed_package = $this->connection->prepare(
            
            "SELECT clients.client_id,
                    clients.name_of_franchisee,
                    clients.email_address,
                    availed_packages.package_name,
                    availed_packages.years_of_term
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

            WHERE clients.contract_id = '".trim($_GET['contract_id'], "'")."'

            && clients.email_address = '".trim($_GET['email_address'], "'")."'

            && contracts.contract_status = 1"

        );

        $query_availed_package->execute();

        $availed_package = $query_availed_package->fetch(PDO::FETCH_ASSOC);

        ?>
            <label>Available to Upgrade Package</label> <span class="text-danger">*</span>
            <label class="text-sm text-danger error" for="upgrade_to"></label>
            <select class="form-control form-select bg-transparent" name="upgrade_to" id="upgrade_to">
                <option value="">-- Select Package --</option>
                <?php

                    if ($availed_package['package_name'] == "PREMIUM LITE (LT)" || $availed_package['package_name'] == "PREMIUM PRO (LT)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE package_name = 'SILVER PRO'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id'] . ' ('.$available_package['package_type'].')'; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    } else if ($availed_package['package_name'] == "SILVER LITE (3Y)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE (package_name ='SILVER LITE' || package_name ='GOLD') 
                            
                            && package_type != '3Y'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id']; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    } else if ($availed_package['package_name'] == "SILVER LITE (5Y)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE (package_name ='SILVER LITE' || package_name ='GOLD')
                            
                            && package_type != '5Y'
                            
                            && package_type != '3Y'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id']; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    } else if ($availed_package['package_name'] == "SILVER LITE (LT)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE (package_name ='SILVER LITE' || package_name ='GOLD')
                            
                            && package_type != '5Y'
                            
                            && package_type != '3Y'
                            
                            && package_type != 'LT'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id']; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    }
                    
                    
                    else if ($availed_package['package_name'] == "SILVER PRO (3Y)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE (package_name ='SILVER PRO' || package_name ='GOLD')
                            
                            && package_type != '3Y'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id']; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    } else if ($availed_package['package_name'] == "SILVER PRO (5Y)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE (package_name ='SILVER PRO' || package_name ='GOLD')
                            
                            && package_type != '5Y'
                            
                            && package_type != '3Y'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id']; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    } else if ($availed_package['package_name'] == "SILVER PRO (LT)") {

                        $query_upgrade_package = $this->connection->prepare(
                                                                                            
                            "SELECT package_id,
                                    category_id, 
                                    package_name,
                                    package_type
                            
                            FROM package_categories
                            
                            WHERE (package_name ='SILVER PRO' || package_name ='GOLD')
                            
                            && package_type != '5Y'
                            
                            && package_type != '3Y'
                            
                            && package_type != 'LT'"
    
                        );
    
                        $query_upgrade_package->execute();
    
                        $upgrade_package = $query_upgrade_package->fetchAll(PDO::FETCH_ASSOC);
    
                        foreach ($upgrade_package as $available_package) {
    
                            ?><option value="<?php echo $available_package['category_id']; ?>"><?php echo $available_package['package_name'] . ' ('.$available_package['package_type'].')'; ?></option><?php
    
                        }

                    }
                
                ?>

            </select>

        <?php

    }

    public function upgrade_package(){

        if (isset($_REQUEST['upgrade_package_details'])) {

            header('Content-type: application/json');

            $query_package_details = $this->connection->prepare(

                "SELECT packages.package_id,
                        packages.package_image, 
                        packages.package_title,
                        package_categories.category_id, 
                        package_categories.package_name,
                        package_categories.package_type,
                        package_categories.package_price
                
                FROM packages 
                
                INNER JOIN package_categories
                
                ON packages.package_id = package_categories.package_id
                
                WHERE package_categories.category_id = '" . $_REQUEST['package_category_id'] . "'"

            );

            $query_package_details->execute();

            $package_details = $query_package_details->fetch(PDO::FETCH_ASSOC);

            echo json_encode($package_details);

        }

    }

}

$packages = new Packages();
$packages->view_package_details();
$packages->upgrade_package();

?>