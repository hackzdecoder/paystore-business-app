<?php

require('../databases/config/db.config.php');

class Checkout extends Database {

    public function checkout_application() {

        if (isset($_REQUEST['client_application'])) {

            if ($_REQUEST['client_application'] == 1) {

                header('Content-type: application/json');

                $date_time = date("Y-m-d h:i:s a");

                $clientID = $_REQUEST['client_id'];

                $baseID = $_REQUEST['contract_id'];

                $package_id = $_REQUEST['package_category_id'];


                /* =========== Client Details ============ */

                $query_client_details = $this->connection->prepare(
    
                    "INSERT INTO clients (client_id, contract_id, name_of_franchisee, date_of_birth, age, place_of_birth, nationality, present_address, permanent_address, zip_code, years_of_residency, contact_no, email_address, primary_id, secondary_id, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :name_of_franchisee, :date_of_birth, :age, :place_of_birth, :nationality, :present_address, :permanent_address, :zip_code, :years_of_residency, :contact_no, :email_address, :primary_id, :secondary_id, :created_at, :updated_at);
                    
                ");

                $query_client_details->bindParam(':client_id', $clientID);
                $query_client_details->bindParam(':contract_id', $baseID);
                $query_client_details->bindParam(':name_of_franchisee', $_REQUEST['name_of_franchisee']);
                $query_client_details->bindParam(':date_of_birth', $_REQUEST['date_of_birth']);
                $query_client_details->bindParam(':age', $_REQUEST['age']);
                $query_client_details->bindParam(':place_of_birth', $_REQUEST['place_of_birth']);
                $query_client_details->bindParam(':nationality', $_REQUEST['nationality']);
                $query_client_details->bindParam(':present_address', $_REQUEST['present_address']);
                $query_client_details->bindParam(':permanent_address', $_REQUEST['permanent_address']);
                $query_client_details->bindParam(':zip_code', $_REQUEST['zip_code']);
                $query_client_details->bindParam(':years_of_residency', $_REQUEST['years_of_residency']);
                $query_client_details->bindParam(':contact_no', $_REQUEST['contact_no']);
                $query_client_details->bindParam(':email_address', $_REQUEST['email_address']);
                $query_client_details->bindParam(':primary_id', $_REQUEST['primary_id']);
                $query_client_details->bindParam(':secondary_id', $_REQUEST['secondary_id']);
                $query_client_details->bindParam(':created_at', $date_time);
                $query_client_details->bindParam(':updated_at', $date_time);
                $query_client_details->execute();


                /* =========== Availed Package ============ */

                $query_availed_packages = $this->connection->prepare(
    
                    "INSERT INTO availed_packages (client_id, contract_id, package_category_id, package_name, years_of_term, package_price, amount_paid, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :package_category_id, :package_name, :years_of_term, :package_price, :amount_paid, :created_at, :updated_at)
                    
                ");
                
                $query_availed_packages->bindParam(':client_id', $clientID);
                $query_availed_packages->bindParam(':contract_id', $baseID);
                $query_availed_packages->bindParam(':package_category_id', $package_id);
                $query_availed_packages->bindParam(':package_name', $_REQUEST['package_name']);
                $query_availed_packages->bindParam(':years_of_term', $_REQUEST['years_of_term']);
                $query_availed_packages->bindParam(':package_price', $_REQUEST['package_price']);
                $query_availed_packages->bindParam(':amount_paid', $_REQUEST['amount_paid']);
                $query_availed_packages->bindParam(':created_at', $date_time);
                $query_availed_packages->bindParam(':updated_at', $date_time);
                $query_availed_packages->execute();


                /* =========== Contract ============ */

                $contract_status = 0;

                $application_type = 1;

                $application_status = 0;

                $account_status = 0;

                $payment_status = 0;

                $query_contracts = $this->connection->prepare(
    
                    "INSERT INTO contracts (client_id, contract_id, contract_status, application_type, application_status, account_status, payment_status, date_time_application, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :contract_status, :application_type, :application_status, :account_status, :payment_status, :date_time_application, :created_at, :updated_at)
                    
                ");

                
                $query_contracts->bindParam(':client_id', $clientID);
                $query_contracts->bindParam(':contract_id', $baseID);
                $query_contracts->bindParam(':contract_status', $contract_status);
                $query_contracts->bindParam(':application_type', $application_type);
                $query_contracts->bindParam(':application_status', $application_status);                
                $query_contracts->bindParam(':account_status', $account_status);
                $query_contracts->bindParam(':payment_status', $payment_status);
                $query_contracts->bindParam(':date_time_application', $date_time);
                $query_contracts->bindParam(':created_at', $date_time);
                $query_contracts->bindParam(':updated_at', $date_time);
                $query_contracts->execute();

                
                /* =========== Payment Method ============ */

                if ($_REQUEST['select_over_counter'] == 1) {

                    $query_over_counter = $this->connection->prepare(
        
                        "INSERT INTO over_counter_transfers (client_id, contract_id, reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :reference_no, :created_at, :updated_at)"
                        
                    );
                        
                    $query_over_counter->bindParam(':client_id', $clientID);
                    $query_over_counter->bindParam(':contract_id', $baseID);
                    $query_over_counter->bindParam(':reference_no', $_REQUEST['reference_no']);
                    $query_over_counter->bindParam(':created_at', $date_time);
                    $query_over_counter->bindParam(':updated_at', $date_time);
                    $query_over_counter->execute();
    
                } 
                
                if ($_REQUEST['select_gcash'] == 1) {

                    $query_gcash = $this->connection->prepare(
        
                        "INSERT INTO gcash_transfers (client_id, contract_id, gcash_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :gcash_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_gcash->bindParam(':client_id', $clientID);
                    $query_gcash->bindParam(':contract_id', $baseID);                    
                    $query_gcash->bindParam(':gcash_reference_no', $_REQUEST['gcash_reference_no']);
                    $query_gcash->bindParam(':created_at', $date_time);
                    $query_gcash->bindParam(':updated_at', $date_time);
                    $query_gcash->execute();
    
                } 
                
                if ($_REQUEST['select_paymaya'] == 1) {

                    $query_paymaya = $this->connection->prepare(
        
                        "INSERT INTO paymaya_transfers (client_id, contract_id, paymaya_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :paymaya_reference_no, :created_at, :updated_at)
                        
                    ");

                    $query_paymaya->bindParam(':client_id', $clientID);
                    $query_paymaya->bindParam(':contract_id', $baseID);                    
                    $query_paymaya->bindParam(':paymaya_reference_no', $_REQUEST['paymaya_reference_no']);
                    $query_paymaya->bindParam(':created_at', $date_time);
                    $query_paymaya->bindParam(':updated_at', $date_time);
                    $query_paymaya->execute();
    
                }
                
                if ($_REQUEST['select_paypal'] == 1) {

                    $query_paypal = $this->connection->prepare(
        
                        "INSERT INTO paypal_transfers (client_id, contract_id, paypal_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :paypal_reference_no, :created_at, :updated_at)"
                    
                    );

                    $query_paypal->bindParam(':client_id', $clientID);
                    $query_paypal->bindParam(':contract_id', $baseID);                    
                    $query_paypal->bindParam(':paypal_reference_no', $_REQUEST['paypal_reference_no']);
                    $query_paypal->bindParam(':created_at', $date_time);
                    $query_paypal->bindParam(':updated_at', $date_time);
                    $query_paypal->execute();
    
                }

                if ($_REQUEST['select_metrobank'] == 1) {

                    $query_metrobank = $this->connection->prepare(
        
                        "INSERT INTO metro_bank_transfers (client_id, contract_id, metrobank_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :metrobank_reference_no, :created_at, :updated_at)"
                    
                    );

                    $query_metrobank->bindParam(':client_id', $clientID);
                    $query_metrobank->bindParam(':contract_id', $baseID);                   
                    $query_metrobank->bindParam(':metrobank_reference_no', $_REQUEST['metrobank_reference_no']);
                    $query_metrobank->bindParam(':created_at', $date_time);
                    $query_metrobank->bindParam(':updated_at', $date_time);
                    $query_metrobank->execute();
    
                }

                if ($_REQUEST['select_bdo'] == 1) {

                    $query_bdo = $this->connection->prepare(
        
                        "INSERT INTO bdo_bank_transfers (client_id, contract_id, bdo_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :bdo_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_bdo->bindParam(':client_id', $clientID);
                    $query_bdo->bindParam(':contract_id', $baseID);                    
                    $query_bdo->bindParam(':bdo_reference_no', $_REQUEST['bdo_reference_no']);
                    $query_bdo->bindParam(':created_at', $date_time);
                    $query_bdo->bindParam(':updated_at', $date_time);
                    $query_bdo->execute();
    
                }

                if ($_REQUEST['select_bpi'] == 1) {

                    $query_bpi = $this->connection->prepare(
        
                        "INSERT INTO bpi_bank_transfers (client_id, contract_id, bpi_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :bpi_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_bpi->bindParam(':client_id', $clientID);
                    $query_bpi->bindParam(':contract_id', $baseID);                    
                    $query_bpi->bindParam(':bpi_reference_no', $_REQUEST['bpi_reference_no']);
                    $query_bpi->bindParam(':created_at', $date_time);
                    $query_bpi->bindParam(':updated_at', $date_time);
                    $query_bpi->execute();
    
                }

                if ($_REQUEST['select_cebuana'] == 1) {

                    $query_cebuana = $this->connection->prepare(
        
                        "INSERT INTO cebuana_transfers (client_id, contract_id, control_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :cebuana_control_no, :created_at, :updated_at)"
                        
                    );

                    $query_cebuana->bindParam(':client_id', $clientID);
                    $query_cebuana->bindParam(':contract_id', $baseID);
                    $query_cebuana->bindParam(':cebuana_control_no', $_REQUEST['cebuana_control_no']);
                    $query_cebuana->bindParam(':created_at', $date_time);
                    $query_cebuana->bindParam(':updated_at', $date_time);
                    $query_cebuana->execute();
    
                }


                /* =========== Survey Details ============ */

                $survey_check = $_REQUEST['question_a'] ?? null;

                $query_surveys = $this->connection->prepare(
    
                    "INSERT INTO surveys (client_id, question_a, question_b, question_c, created_at, updated_at)

                    VALUES (:client_id, :question_a, :question_b, :question_c, :created_at, :updated_at)"
                    
                );

                $query_surveys->bindParam(':client_id', $clientID);
                $query_surveys->bindParam(':question_a', $survey_check);
                $query_surveys->bindParam(':question_b', $_REQUEST['question_b']);
                $query_surveys->bindParam(':question_c', $_REQUEST['question_c']);
                $query_surveys->bindParam(':created_at', $date_time);
                $query_surveys->bindParam(':updated_at', $date_time);
                $query_surveys->execute();

                
                /* =========== Agent Details ============ */

                $query_agent_details = $this->connection->prepare(
    
                    "INSERT INTO agents (client_id, agent_code, agent_name, created_at, updated_at) 
                    
                    VALUES (:client_id, :agent_code, :agent_name, :created_at, :updated_at)"
                
                );

                $query_agent_details->bindParam(':client_id', $clientID);
                $query_agent_details->bindParam(':agent_code', $_REQUEST['agent_code']);
                $query_agent_details->bindParam(':agent_name', $_REQUEST['agent_name']);
                $query_agent_details->bindParam(':created_at', $date_time);
                $query_agent_details->bindParam(':updated_at', $date_time);
                $query_agent_details->execute();


                // Requirements Details

                $valid_ids = 0;
                $brgy_clearance = 0;
                $dti = 0;
                $vicinity_map = 0;
                $picture_business = 0;
                $mayors_permit = 0;
                $MP_new = 0;
                $MP_ex = 0;
                $active_bank_account = 0;
                $bir_permit = 0;
                $BP_new = 0;
                $BP_ex = 0;

                $query_requirements_details = $this->connection->prepare(
    
                    "INSERT INTO requirements (client_id, valid_ids, brgy_clearance, dti, vicinity_map, picture_business, mayors_permit, MP_new, MP_ex, active_bank_account, bir_permit, BP_new, BP_ex, created_at, updated_at) 
                    
                    VALUES (:client_id, :valid_ids, :brgy_clearance, :dti, :vicinity_map, :picture_business, :mayors_permit, :MP_new, :MP_ex, :active_bank_account, :bir_permit, :BP_new, :BP_ex, :created_at, :updated_at)"
                    
                );

                $query_requirements_details->bindParam(':client_id', $clientID);
                $query_requirements_details->bindParam(':valid_ids', $valid_ids);
                $query_requirements_details->bindParam(':brgy_clearance', $brgy_clearance);
                $query_requirements_details->bindParam(':dti', $dti);
                $query_requirements_details->bindParam(':vicinity_map', $vicinity_map);
                $query_requirements_details->bindParam(':picture_business', $picture_business);
                $query_requirements_details->bindParam(':mayors_permit', $mayors_permit);
                $query_requirements_details->bindParam(':MP_new', $MP_new);
                $query_requirements_details->bindParam(':MP_ex', $MP_ex);
                $query_requirements_details->bindParam(':active_bank_account', $active_bank_account);
                $query_requirements_details->bindParam(':bir_permit', $bir_permit);
                $query_requirements_details->bindParam(':BP_new', $BP_new);
                $query_requirements_details->bindParam(':BP_ex', $BP_ex);
                $query_requirements_details->bindParam(':created_at', $date_time);
                $query_requirements_details->bindParam(':updated_at', $date_time);
                $query_requirements_details->execute();

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Thank you for choosing our services',
                    'description' => 'Your application has been submitted, one of the Sales Representatives will contact you directly. Once your payment has been verified.',
                );
    
                echo json_encode($response);

            } else if ($_REQUEST['client_application'] == 2) {

                header('Content-type: application/json');

                $date_time = date("Y-m-d h:i:s a");

                $clientID = $_REQUEST['client_id'];

                $baseID = $_REQUEST['contract_id'];

                $package_id = $_REQUEST['package_category_id'];


                /* =========== Client Details ============ */

                $query_client_details = $this->connection->prepare(
    
                    "UPDATE clients SET contract_id = :contract_id, updated_at = :updated_at WHERE client_id = :client_id"
                    
                );

                $query_client_details->bindParam(':client_id', $clientID);
                $query_client_details->bindParam(':contract_id', $baseID);
                $query_client_details->bindParam(':updated_at', $date_time);
                $query_client_details->execute();


                /* =========== Availed Package ============ */

                $query_availed_packages = $this->connection->prepare(
    
                    "INSERT INTO availed_packages (client_id, contract_id, package_category_id, package_name, years_of_term, package_price, amount_paid, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :package_category_id, :package_availed, :years_of_term, :package_price, :amount_paid, :created_at, :updated_at)
                    
                ");

                $terms = "";

                if ($_REQUEST['years_of_term'] == "3Y") {

                    $terms = 3;

                } else if ($_REQUEST['years_of_term'] == "5Y") {

                    $terms = 5;

                } else if ($_REQUEST['years_of_term'] == "LT") {

                    $terms = "Life Time";

                }

                $renew_price = number_format($_REQUEST['amount_to_pay'], 2, '.', '');
                
                $query_availed_packages->bindParam(':client_id', $clientID);
                $query_availed_packages->bindParam(':contract_id', $baseID);
                $query_availed_packages->bindParam(':package_category_id', $package_id);
                $query_availed_packages->bindParam(':package_availed', $_REQUEST['package_availed']);
                $query_availed_packages->bindParam(':years_of_term', $terms);
                $query_availed_packages->bindParam(':package_price', $renew_price);
                $query_availed_packages->bindParam(':amount_paid', $renew_price);
                $query_availed_packages->bindParam(':created_at', $date_time);
                $query_availed_packages->bindParam(':updated_at', $date_time);
                $query_availed_packages->execute();


                /* =========== Contract ============ */

                $contract_status = 2;

                $application_type = 2;

                $application_status = 0;

                $account_status = 0;

                $payment_status = 0;

                $query_contracts = $this->connection->prepare(
    
                    "INSERT INTO contracts (client_id, contract_id, contract_status, application_type, application_status, account_status, payment_status, date_time_application, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :contract_status, :application_type, :application_status, :account_status, :payment_status, :date_time_application, :created_at, :updated_at)
                    
                ");
                
                $query_contracts->bindParam(':client_id', $clientID);
                $query_contracts->bindParam(':contract_id', $baseID);
                $query_contracts->bindParam(':contract_status', $contract_status);
                $query_contracts->bindParam(':application_type', $application_type);
                $query_contracts->bindParam(':application_status', $application_status);                
                $query_contracts->bindParam(':account_status', $account_status);
                $query_contracts->bindParam(':payment_status', $payment_status);
                $query_contracts->bindParam(':date_time_application', $date_time);
                $query_contracts->bindParam(':created_at', $date_time);
                $query_contracts->bindParam(':updated_at', $date_time);
                $query_contracts->execute();

                
                /* =========== Payment Method ============ */

                if ($_REQUEST['select_over_counter'] == 1) {

                    $query_over_counter = $this->connection->prepare(
        
                        "INSERT INTO over_counter_transfers (client_id, contract_id, reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :reference_no, :created_at, :updated_at)"
                        
                    );
                        
                    $query_over_counter->bindParam(':client_id', $clientID);
                    $query_over_counter->bindParam(':contract_id', $baseID);
                    $query_over_counter->bindParam(':reference_no', $_REQUEST['reference_no']);
                    $query_over_counter->bindParam(':created_at', $date_time);
                    $query_over_counter->bindParam(':updated_at', $date_time);
                    $query_over_counter->execute();
    
                } 
                
                if ($_REQUEST['select_gcash'] == 1) {

                    $query_gcash = $this->connection->prepare(
        
                        "INSERT INTO gcash_transfers (client_id, contract_id, gcash_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :gcash_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_gcash->bindParam(':client_id', $clientID);
                    $query_gcash->bindParam(':contract_id', $baseID);                    
                    $query_gcash->bindParam(':gcash_reference_no', $_REQUEST['gcash_reference_no']);
                    $query_gcash->bindParam(':created_at', $date_time);
                    $query_gcash->bindParam(':updated_at', $date_time);
                    $query_gcash->execute();
    
                } 
                
                if ($_REQUEST['select_paymaya'] == 1) {

                    $query_paymaya = $this->connection->prepare(
        
                        "INSERT INTO paymaya_transfers (client_id, contract_id, paymaya_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :paymaya_reference_no, :created_at, :updated_at)
                        
                    ");

                    $query_paymaya->bindParam(':client_id', $clientID);
                    $query_paymaya->bindParam(':contract_id', $baseID);                    
                    $query_paymaya->bindParam(':paymaya_reference_no', $_REQUEST['paymaya_reference_no']);
                    $query_paymaya->bindParam(':created_at', $date_time);
                    $query_paymaya->bindParam(':updated_at', $date_time);
                    $query_paymaya->execute();
    
                }
                
                if ($_REQUEST['select_paypal'] == 1) {

                    $query_paypal = $this->connection->prepare(
        
                        "INSERT INTO paypal_transfers (client_id, contract_id, paypal_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :paypal_reference_no, :created_at, :updated_at)"
                    
                    );

                    $query_paypal->bindParam(':client_id', $clientID);
                    $query_paypal->bindParam(':contract_id', $baseID);                    
                    $query_paypal->bindParam(':paypal_reference_no', $_REQUEST['paypal_reference_no']);
                    $query_paypal->bindParam(':created_at', $date_time);
                    $query_paypal->bindParam(':updated_at', $date_time);
                    $query_paypal->execute();
    
                }

                if ($_REQUEST['select_metrobank'] == 1) {

                    $query_metrobank = $this->connection->prepare(
        
                        "INSERT INTO metro_bank_transfers (client_id, contract_id, metrobank_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :metrobank_reference_no, :created_at, :updated_at)"
                    
                    );

                    $query_metrobank->bindParam(':client_id', $clientID);
                    $query_metrobank->bindParam(':contract_id', $baseID);                   
                    $query_metrobank->bindParam(':metrobank_reference_no', $_REQUEST['metrobank_reference_no']);
                    $query_metrobank->bindParam(':created_at', $date_time);
                    $query_metrobank->bindParam(':updated_at', $date_time);
                    $query_metrobank->execute();
    
                }

                if ($_REQUEST['select_bdo'] == 1) {

                    $query_bdo = $this->connection->prepare(
        
                        "INSERT INTO bdo_bank_transfers (client_id, contract_id, bdo_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :bdo_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_bdo->bindParam(':client_id', $clientID);
                    $query_bdo->bindParam(':contract_id', $baseID);                    
                    $query_bdo->bindParam(':bdo_reference_no', $_REQUEST['bdo_reference_no']);
                    $query_bdo->bindParam(':created_at', $date_time);
                    $query_bdo->bindParam(':updated_at', $date_time);
                    $query_bdo->execute();
    
                }

                if ($_REQUEST['select_bpi'] == 1) {

                    $query_bpi = $this->connection->prepare(
        
                        "INSERT INTO bpi_bank_transfers (client_id, contract_id, bpi_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :bpi_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_bpi->bindParam(':client_id', $clientID);
                    $query_bpi->bindParam(':contract_id', $baseID);                    
                    $query_bpi->bindParam(':bpi_reference_no', $_REQUEST['bpi_reference_no']);
                    $query_bpi->bindParam(':created_at', $date_time);
                    $query_bpi->bindParam(':updated_at', $date_time);
                    $query_bpi->execute();
    
                }

                if ($_REQUEST['select_cebuana'] == 1) {

                    $query_cebuana = $this->connection->prepare(
        
                        "INSERT INTO cebuana_transfers (client_id, contract_id, control_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :cebuana_control_no, :created_at, :updated_at)"
                        
                    );

                    $query_cebuana->bindParam(':client_id', $clientID);
                    $query_cebuana->bindParam(':contract_id', $baseID);
                    $query_cebuana->bindParam(':cebuana_control_no', $_REQUEST['cebuana_control_no']);
                    $query_cebuana->bindParam(':created_at', $date_time);
                    $query_cebuana->bindParam(':updated_at', $date_time);
                    $query_cebuana->execute();
    
                }

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Thank you for choosing our services',
                    'description' => 'Your renewal application has been submitted, one of the Sales Representatives will contact you directly. Once your payment has been verified.',
                );
    
                echo json_encode($response);
                
            } else if ($_REQUEST['client_application'] == 3) {

                header('Content-type: application/json');

                $date_time = date("Y-m-d h:i:s a");

                $clientID = $_REQUEST['client_id'];

                $baseID = $_REQUEST['contract_id'];

                $package_id = $_REQUEST['upgrade_to'];


                /* =========== Client Details ============ */

                $query_client_details = $this->connection->prepare(
    
                    "UPDATE clients SET contract_id = :contract_id, updated_at = :updated_at WHERE client_id = :client_id"
                    
                );

                $query_client_details->bindParam(':client_id', $clientID);
                $query_client_details->bindParam(':contract_id', $baseID);
                $query_client_details->bindParam(':updated_at', $date_time);
                $query_client_details->execute();


                /* =========== Availed Package ============ */

                $terms = "";

                $query_availed_packages = $this->connection->prepare(
    
                    "INSERT INTO availed_packages (client_id, contract_id, package_category_id, package_name, years_of_term, package_price, amount_paid, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :package_category_id, :package_availed, :years_of_term, :package_price, :amount_paid, :created_at, :updated_at)
                    
                ");

                if ($_REQUEST['years_of_term'] == "3Y") {

                    $terms = 3;

                } else if ($_REQUEST['years_of_term'] == "5Y") {

                    $terms = 5;

                } else if ($_REQUEST['years_of_term'] == "LT") {

                    $terms = "Life Time";

                }

                $upgrade_price = number_format($_REQUEST['package_renew_upgrade_price'], 2, '.', '');
                
                $query_availed_packages->bindParam(':client_id', $clientID);
                $query_availed_packages->bindParam(':contract_id', $baseID);
                $query_availed_packages->bindParam(':package_category_id', $package_id);
                $query_availed_packages->bindParam(':package_availed', $_REQUEST['package_upgrade']);
                $query_availed_packages->bindParam(':years_of_term', $terms);
                $query_availed_packages->bindParam(':package_price', $upgrade_price);
                $query_availed_packages->bindParam(':amount_paid', $_REQUEST['amount_to_pay']);
                $query_availed_packages->bindParam(':created_at', $date_time);
                $query_availed_packages->bindParam(':updated_at', $date_time);
                $query_availed_packages->execute();


                /* =========== Contract ============ */

                $contract_status = 2;

                $application_type = 3;

                $application_status = 0;

                $account_status = 0;

                $payment_status = 0;

                $query_contracts = $this->connection->prepare(
    
                    "INSERT INTO contracts (client_id, contract_id, contract_status, application_type, application_status, account_status, payment_status, date_time_application, created_at, updated_at) 
                    
                    VALUES (:client_id, :contract_id, :contract_status, :application_type, :application_status, :account_status, :payment_status, :date_time_application, :created_at, :updated_at)
                    
                ");
                
                $query_contracts->bindParam(':client_id', $clientID);
                $query_contracts->bindParam(':contract_id', $baseID);
                $query_contracts->bindParam(':contract_status', $contract_status);
                $query_contracts->bindParam(':application_type', $application_type);
                $query_contracts->bindParam(':application_status', $application_status);                
                $query_contracts->bindParam(':account_status', $account_status);
                $query_contracts->bindParam(':payment_status', $payment_status);
                $query_contracts->bindParam(':date_time_application', $date_time);
                $query_contracts->bindParam(':created_at', $date_time);
                $query_contracts->bindParam(':updated_at', $date_time);
                $query_contracts->execute();

                
                /* =========== Payment Method ============ */

                if ($_REQUEST['select_over_counter'] == 1) {

                    $query_over_counter = $this->connection->prepare(
        
                        "INSERT INTO over_counter_transfers (client_id, contract_id, reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :reference_no, :created_at, :updated_at)"
                        
                    );
                        
                    $query_over_counter->bindParam(':client_id', $clientID);
                    $query_over_counter->bindParam(':contract_id', $baseID);
                    $query_over_counter->bindParam(':reference_no', $_REQUEST['reference_no']);
                    $query_over_counter->bindParam(':created_at', $date_time);
                    $query_over_counter->bindParam(':updated_at', $date_time);
                    $query_over_counter->execute();
    
                } 
                
                if ($_REQUEST['select_gcash'] == 1) {

                    $query_gcash = $this->connection->prepare(
        
                        "INSERT INTO gcash_transfers (client_id, contract_id, gcash_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :gcash_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_gcash->bindParam(':client_id', $clientID);
                    $query_gcash->bindParam(':contract_id', $baseID);                    
                    $query_gcash->bindParam(':gcash_reference_no', $_REQUEST['gcash_reference_no']);
                    $query_gcash->bindParam(':created_at', $date_time);
                    $query_gcash->bindParam(':updated_at', $date_time);
                    $query_gcash->execute();
    
                } 
                
                if ($_REQUEST['select_paymaya'] == 1) {

                    $query_paymaya = $this->connection->prepare(
        
                        "INSERT INTO paymaya_transfers (client_id, contract_id, paymaya_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :paymaya_reference_no, :created_at, :updated_at)
                        
                    ");

                    $query_paymaya->bindParam(':client_id', $clientID);
                    $query_paymaya->bindParam(':contract_id', $baseID);                    
                    $query_paymaya->bindParam(':paymaya_reference_no', $_REQUEST['paymaya_reference_no']);
                    $query_paymaya->bindParam(':created_at', $date_time);
                    $query_paymaya->bindParam(':updated_at', $date_time);
                    $query_paymaya->execute();
    
                }
                
                if ($_REQUEST['select_paypal'] == 1) {

                    $query_paypal = $this->connection->prepare(
        
                        "INSERT INTO paypal_transfers (client_id, contract_id, paypal_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :paypal_reference_no, :created_at, :updated_at)"
                    
                    );

                    $query_paypal->bindParam(':client_id', $clientID);
                    $query_paypal->bindParam(':contract_id', $baseID);                    
                    $query_paypal->bindParam(':paypal_reference_no', $_REQUEST['paypal_reference_no']);
                    $query_paypal->bindParam(':created_at', $date_time);
                    $query_paypal->bindParam(':updated_at', $date_time);
                    $query_paypal->execute();
    
                }

                if ($_REQUEST['select_metrobank'] == 1) {

                    $query_metrobank = $this->connection->prepare(
        
                        "INSERT INTO metro_bank_transfers (client_id, contract_id, metrobank_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :metrobank_reference_no, :created_at, :updated_at)"
                    
                    );

                    $query_metrobank->bindParam(':client_id', $clientID);
                    $query_metrobank->bindParam(':contract_id', $baseID);                   
                    $query_metrobank->bindParam(':metrobank_reference_no', $_REQUEST['metrobank_reference_no']);
                    $query_metrobank->bindParam(':created_at', $date_time);
                    $query_metrobank->bindParam(':updated_at', $date_time);
                    $query_metrobank->execute();
    
                }

                if ($_REQUEST['select_bdo'] == 1) {

                    $query_bdo = $this->connection->prepare(
        
                        "INSERT INTO bdo_bank_transfers (client_id, contract_id, bdo_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :bdo_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_bdo->bindParam(':client_id', $clientID);
                    $query_bdo->bindParam(':contract_id', $baseID);                    
                    $query_bdo->bindParam(':bdo_reference_no', $_REQUEST['bdo_reference_no']);
                    $query_bdo->bindParam(':created_at', $date_time);
                    $query_bdo->bindParam(':updated_at', $date_time);
                    $query_bdo->execute();
    
                }

                if ($_REQUEST['select_bpi'] == 1) {

                    $query_bpi = $this->connection->prepare(
        
                        "INSERT INTO bpi_bank_transfers (client_id, contract_id, bpi_reference_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :bpi_reference_no, :created_at, :updated_at)"
                        
                    );

                    $query_bpi->bindParam(':client_id', $clientID);
                    $query_bpi->bindParam(':contract_id', $baseID);                    
                    $query_bpi->bindParam(':bpi_reference_no', $_REQUEST['bpi_reference_no']);
                    $query_bpi->bindParam(':created_at', $date_time);
                    $query_bpi->bindParam(':updated_at', $date_time);
                    $query_bpi->execute();
    
                }

                if ($_REQUEST['select_cebuana'] == 1) {

                    $query_cebuana = $this->connection->prepare(
        
                        "INSERT INTO cebuana_transfers (client_id, contract_id, control_no, created_at, updated_at)

                        VALUES (:client_id, :contract_id, :cebuana_control_no, :created_at, :updated_at)"
                        
                    );

                    $query_cebuana->bindParam(':client_id', $clientID);
                    $query_cebuana->bindParam(':contract_id', $baseID);
                    $query_cebuana->bindParam(':cebuana_control_no', $_REQUEST['cebuana_control_no']);
                    $query_cebuana->bindParam(':created_at', $date_time);
                    $query_cebuana->bindParam(':updated_at', $date_time);
                    $query_cebuana->execute();
    
                }

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Thank you for choosing our services',
                    'description' => 'Your upgrade application has been submitted, one of the Sales Representatives will contact you directly. Once your payment has been verified.',
                );
    
                echo json_encode($response);
                
            }

        }

    }

}

$checkout = new Checkout();
$checkout->checkout_application();

?>