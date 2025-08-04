<?php

require('../databases/config/db.config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/phpmailer/phpmailer/src/Exception.php';
require 'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/phpmailer/src/SMTP.php';
require 'vendor/autoload.php';

// http://localhost/app/paystore-staging/renewal-upgrade?client_id=c68c970c6452ae7d122c08ec9b4b1bcd&contract_id=7fd1398226513a6c9bffd4bbf111df1b&email_address=sagerpj311@gmail.com

class MailerFeedback extends Database {

    public function send_mailer_application() {

        try {

            // $usernameMailer = null;
            // $passwordMailer = null;

            $usernameMailer = "_mainaccount@casloan-app.com";
            $passwordMailer = "m@trix120518";

            //Server settings

            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->Username = $usernameMailer;
            $mail->Password = $passwordMailer;
            $mail->SMTPAuth = true; 
            $mail->SMTPSecure = 'ssl';
            $mail->SMTPAutoTLS = false;
            $mail->Host = 'mail.casloan-app.com';
            $mail->Port = 465;            

            $mail->setFrom($_REQUEST['email_address'], $_REQUEST['name_of_franchisee']);

            // $mail->addAddress('contact.paystore@gmail.com', 'Paystore Business Center');
            // $mail->addCC('mylenecaschuan@yahoo.com', 'Mylene Cas');
            // $mail->addCC('Jessica.paystore@gmail.com', 'Mylene Cas');

            $mail->addAddress('sagerpj.090195@gmail.com', 'Paystore Business Center');
            $mail->addCC('sagerpj311@gmail.com', 'PJ Sager');

            $body_message = '<section class="inner-page mail">
                                <div class="container">
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-12 form-group">
                                            <label class="text-center">
                                                <img src="https://paystorecenter.com/paystore-staging/public/img/logo.png" width="50%"/>
                                            </label>
                                        </div>
                                        <div class="col-md-12 form-group">
                                            <strong>You have received an email!</strong>
                                            <p>Coming from </p> <strong>'. $_REQUEST['name_of_franchisee'] .'</strong> ('. $_REQUEST['email_address'] .')
                                            <p> for paystore business application</p> <br/> <span>Please login and proceed to </span> <a href="https://paystorecenter.com/paystore-admin/"> https://paystorecenter/paystore-admin/login.php</a>
                                            <p>to review further details</p>
                                        </div>
                                    </div>
                                </div>
                            </section>' ;
        
            //Content

            $mail->isHTML(true);
            $mail->Subject = 'Paystore Application';
            $mail->Body = $body_message;
            $mail->AltBody = strip_tags($body_message);

            header('Content-type: application/json');

            if (!$mail->send()) {

                $response = array(
                    'status' => 0,
                    'icon' => 'error',
                    'title' => 'Your application cannot be processed',
                    'description' => 'Please contact our system provider - : (' . $mail->ErrorInfo . ')',
                );

                echo json_encode($response);

            } else {

                $response = array('status' => 1);

                echo json_encode($response);

            }

        } catch (Exception $e) {

            return $mail->ErrorInfo;
            
        }

    }

    public function received_mailer_application() {

        try {

            // $usernameMailer = null;
            // $passwordMailer = null;

            $usernameMailer = "_mainaccount@casloan-app.com";
            $passwordMailer = "m@trix120518";

            //Server settings

            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->Username = $usernameMailer;
            $mail->Password = $passwordMailer;
            $mail->SMTPAuth = true; 
            $mail->SMTPSecure = 'ssl';
            $mail->SMTPAutoTLS = false;
            $mail->Host = 'mail.casloan-app.com';
            $mail->Port = 465;

            $mail->setFrom('contact.paystore@gmail.com', 'Paystore Business Center');
            $mail->addAddress('sagerpj311@gmail.com', $_REQUEST['name_of_franchisee']);

            $body_message = '<section class="inner-page mail">
                                    <div class="container">
                                        <hr/>
                                        <div class="row">
                                            <div class="col-md-12 form-group">
                                                <label class="text-center">
                                                    <img src="https://paystorecenter.com/paystore-admin/public/img/logo.png" width="50%"/>
                                                </label>
                                            </div>
                                            <div class="col-md-12 form-group">

                                                Dear <strong>'.$_REQUEST['name_of_franchisee'].'</strong> <br/>
                                                
                                                Greetings from: Paystore Business Center <br/>

                                                <p>Thank you for choosing <strong>PAYSTORE BUSINESS CENTER</strong>, we would like to express our gratitude and appreciation to be part of our company. We value your trust and looking forward to served you in the future.</p> <br/>
                                                <p>For more inquiries, do not hesitate to email or contact us.</p> <br/>

                                                <p>Email : Jessica.paystore@gmail.com</p>
                                                
                                                <p>You may also like and follow us on our social media accounts for more updates about our future events:</p>
                                                <p>
                                                    FACEBOOK: https://www.facebook.com/Paystore-Business-Center-107942864813488/ <br/>
                                                    E-MAIL: contact.paystore@gmail.com
                                                </p> <br>
                                                <p>
                                                    Thank you and God bless!
                                                    Respectfully Yours,                                            
                                                </p>
                                                <strong> Paystore Business Center </strong>
                                                <p>Doña Marilou Bldg. Alexander St. Poblacion, Urdaneta City, Pangasinan</p>
                                                <p>CONTACT NO. +63 916 727 7244 / +63 950 626 5747</p>
                                            </div>
                                        </div>
                                    </div>
                                </section>' ;
        
            //Content

            $mail->isHTML(true);
            $mail->Subject = 'Paystore Business Center';
            $mail->Body = $body_message;
            $mail->AltBody = strip_tags($body_message);

            header('Content-type: application/json');

            $mail->send();

        } catch (Exception $e) {

            return $mail->ErrorInfo;
            
        }

    }

    public function renew_application() {
        
        $query_client_details = $this->connection->prepare(
                                                                
            "SELECT client_id,                            
                    name_of_franchisee,
                    email_address
            
            FROM clients 
            
            WHERE client_id = '" . $_REQUEST['client_id'] . "'"

        );

        $query_client_details->execute();

        $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);

        try {

            // $usernameMailer = null;
            // $passwordMailer = null;

            $usernameMailer = "_mainaccount@casloan-app.com";
            $passwordMailer = "m@trix120518";

            //Server settings

            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->Username = $usernameMailer;
            $mail->Password = $passwordMailer;
            $mail->SMTPAuth = true; 
            $mail->SMTPSecure = 'ssl';
            $mail->SMTPAutoTLS = false;
            $mail->Host = 'mail.casloan-app.com';
            $mail->Port = 465;

            $mail->setFrom($client_details['email_address'], $client_details['name_of_franchisee']);
            $mail->addAddress('contact.paystore@gmail.com', 'Paystore Business Center');
            $mail->addCC('mylenecaschuan@yahoo.com', 'Mylene Cas');
            $mail->addCC('Jessica.paystore@gmail.com', 'Mylene Cas');

            $body_message = '<section class="inner-page mail">
                                <div class="container">
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-12 form-group">
                                            <label class="text-center">
                                                <img src="https://paystorecenter.com/paystore-staging/public/img/logo.png" width="50%"/>
                                            </label>
                                        </div>
                                        <div class="col-md-12 form-group">
                                            <strong>You have received an email!</strong>
                                            <p>Coming from </p> <strong>'. $client_details['name_of_franchisee'] .'</strong> ('. $client_details['email_address'] .') 
                                            <p> An application for renewal account has been submitted</p> <br/> <span>Please login and proceed to </span> <a href="https://paystorecenter.com/paystore-admin/"> paystorecenter.com/paystore-admin/</a>
                                            <p>to review further details</p>
                                        </div>
                                    </div>
                                </div>
                            </section>' ;
        
            //Content

            $mail->isHTML(true);
            $mail->Subject = 'Paystore Business Center';
            $mail->Body = $body_message;
            $mail->AltBody = strip_tags($body_message);

            header('Content-type: application/json');

            if (!$mail->send()) {

                $response = array(
                    'status' => 0,
                    'icon' => 'error',
                    'title' => 'Your renewal application cannot be processed',
                    'description' => 'Please contact our system provider - : (' . $mail->ErrorInfo . ')',
                );

                echo json_encode($response);

            } else {

                $query_validate_renew_upgrade = $this->connection->prepare(
                                                                            
                    "SELECT clients.contract_id,
                            clients.client_id,
                            clients.name_of_franchisee,
                            clients.date_of_birth,
                            clients.age,
                            clients.place_of_birth,
                            clients.nationality,
                            clients.present_address,
                            clients.permanent_address,
                            clients.zip_code,
                            clients.years_of_residency,
                            clients.contact_no,
                            clients.email_address,
                            clients.primary_id,
                            clients.secondary_id,
                            contracts.application_type,
                            contracts.application_status,
                            contracts.date_time_application,
                            availed_packages.package_name,
                            availed_packages.package_price,
                            availed_packages.amount_paid

                    FROM clients

                    INNER JOIN contracts ON clients.contract_id = contracts.contract_id

                    INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
                    
                    WHERE contracts.contract_status = 1 &&
                    
                    (clients.client_id = '".$_REQUEST['client_id']."' && clients.email_address = '".$_REQUEST['email_address']."') &&
                    
                    (availed_packages.package_name != 'ATM WITHDRAWAL' && availed_packages.package_name != 'CREDIT SWIPER' && contracts.application_type = 1)"
            
                );
            
                $query_validate_renew_upgrade->execute();
            
                $get_data_count = $query_validate_renew_upgrade->rowCount();
            
                if ($get_data_count == 0) {

                    $response = array(
                        'status' => 0,
                        'icon' => 'info',
                        'title' => 'Renewal has been occurred',
                        'description' => 'Please contact our customer service provider for further assistance',
                    );
    
                    echo json_encode($response);
            
                } else {
        
                    $client_details = $query_validate_renew_upgrade->fetch(PDO::FETCH_ASSOC);
        
                    $currentDate = date('Y-m-d');
        
                    if ($currentDate <= $client_details['end_contract'] || $currentDate <= $client_details['date_of_termination']) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'info',
                            'title' => 'You cannot renew application with your current contract',
                            'description' => 'Please contact our customer service provider for further assistance',
                        );
        
                        echo json_encode($response);
        
                    } else {
        
                        $response = array('status' => 1);

                        echo json_encode($response);
        
                    }
        
                }

            }

        } catch (Exception $e) {

            return $mail->ErrorInfo;
            
        }

    }

    public function upgrade_application() {

        try {

            // $usernameMailer = null;
            // $passwordMailer = null;

            $usernameMailer = "_mainaccount@casloan-app.com";
            $passwordMailer = "m@trix120518";

            //Server settings

            $mail = new PHPMailer;
            $mail->isSMTP();
            $mail->Username = $usernameMailer;
            $mail->Password = $passwordMailer;
            $mail->SMTPAuth = true; 
            $mail->SMTPSecure = 'ssl';
            $mail->SMTPAutoTLS = false;
            $mail->Host = 'mail.casloan-app.com';
            $mail->Port = 465;

            $mail->setFrom($_REQUEST['email_address'], $_REQUEST['name_of_franchisee']);
            $mail->addAddress('contact.paystore@gmail.com', 'Paystore Business Center');
            $mail->addCC('mylenecaschuan@yahoo.com', 'Mylene Cas');
            $mail->addCC('Jessica.paystore@gmail.com', 'Jessica');

            $body_message = '<section class="inner-page mail">
                                <div class="container">
                                    <hr/>
                                    <div class="row">
                                        <div class="col-md-12 form-group">
                                            <label class="text-center">
                                                <img src="https://paystorecenter.com/paystore-staging/public/img/logo.png" width="50%"/>
                                            </label>
                                        </div>
                                        <div class="col-md-12 form-group">
                                            <strong>You have received an email!</strong>
                                            <p>Coming from </p> <strong>'. $_REQUEST['name_of_franchisee'] .'</strong> ('. $_REQUEST['email_address'] .') 
                                            <p> An application for upgrade account has been submitted</p> <br/> <span>Please login and proceed to </span> <a href="https://paystorecenter.com/paystore-admin/"> paystorecenter.com/paystore-admin/</a>
                                            <p>to review further details</p>
                                        </div>
                                    </div>
                                </div>
                            </section>' ;
        
            //Content

            $mail->isHTML(true);
            $mail->Subject = 'Paystore Business Center';
            $mail->Body = $body_message;
            $mail->AltBody = strip_tags($body_message);

            header('Content-type: application/json');

            $query_validate_renew_upgrade = $this->connection->prepare(
                                                                            
                "SELECT clients.contract_id,
                        clients.client_id,
                        clients.name_of_franchisee,
                        clients.date_of_birth,
                        clients.age,
                        clients.place_of_birth,
                        clients.nationality,
                        clients.present_address,
                        clients.permanent_address,
                        clients.zip_code,
                        clients.years_of_residency,
                        clients.contact_no,
                        clients.email_address,
                        clients.primary_id,
                        clients.secondary_id,
                        contracts.application_type,
                        contracts.application_status,
                        contracts.date_time_application,
                        availed_packages.package_name,
                        availed_packages.package_price,
                        availed_packages.amount_paid

                FROM clients

                INNER JOIN contracts ON clients.contract_id = contracts.contract_id

                INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
                
                WHERE contracts.contract_status = 1 &&
                
                (clients.client_id = '".$_REQUEST['client_id']."' && clients.email_address = '".$_REQUEST['email_address']."') &&
                
                (availed_packages.package_name != 'ATM WITHDRAWAL' && availed_packages.package_name != 'CREDIT SWIPER' && contracts.application_type = 2"
        
            );
        
            $query_validate_renew_upgrade->execute();
        
            $get_data_count = $query_validate_renew_upgrade->rowCount();
        
            if ($get_data_count == 0) {

                $response = array(
                    'status' => 0,
                    'icon' => 'info',
                    'title' => 'Upgrade Application is not available at this time',
                    'description' => 'Please contact our customer service provider for further assistance',
                );

                echo json_encode($response);
        
            } else {
    
                $response = array('status' => 1);

                echo json_encode($response);
    
            }

        } catch (Exception $e) {

            return $mail->ErrorInfo;
            
        }

    }

    public function push_client_mailer() {

        if (isset($_REQUEST['submit_mailer'])) {

            $enable_mailer = $_REQUEST['submit_mailer'];

            switch ($enable_mailer) {

                case 1 :

                    try {

                        // $usernameMailer = null;
                        // $passwordMailer = null;

                        // $usernameMailer = "_mainaccount@casloan-app.com";
                        // $passwordMailer = "m@trix120518";

                        $usernameMailer = "_mainaccount@casloan-app.com";
                        $passwordMailer = "m@trix120518";

                        //Server settings

                        $mail = new PHPMailer;
                        $mail->isSMTP();
                        $mail->Username = $usernameMailer;
                        $mail->Password = $passwordMailer;
                        $mail->SMTPAuth = true; 
                        $mail->SMTPSecure = 'ssl';
                        $mail->SMTPAutoTLS = false;
                        $mail->Host = 'mail.casloan-app.com';
                        $mail->Port = 465;

                        // $mail->setFrom($_REQUEST['your_email'], $_REQUEST['your_name']);
                        // $mail->addAddress('contact.paystore@gmail.com', 'Paystore Business Center');

                        $mail->setFrom($_REQUEST['your_email'], $_REQUEST['your_name']);
                        $mail->addAddress('sagerpj.090195@gmail.com', 'Paystore Business Center');

                        $body_message = '<section class="inner-page mail">
                                            <div class="container">
                                                <hr/>
                                                <div class="row">
                                                    <div class="col-md-12 form-group">
                                                        <label class="text-center">
                                                            <img src="https://paystorecenter.com/paystore-staging/public/img/logo.png" width="50%"/>
                                                        </label>
                                                    </div>
                                                    <div class="col-md-12 form-group">

                                                        Dear, Mam / Sir <br/>

                                                        Greetings from: <small>'. $_REQUEST['your_email'] .'</small><br/>                                                

                                                        <p>'. $_REQUEST['message'] .'</p><br/>
                                                        
                                                        <p>
                                                            Thank you and God bless! <br/>
                                                            Respectfully Yours,                                            
                                                        </p>

                                                        <p>'. $_REQUEST['your_name'] .'</p>

                                                    </div>
                                                </div>
                                            </div>
                                        </section>';
                    
                        //Content
                        
                        $mail->isHTML(true);
                        $mail->Subject = $_REQUEST['subject'];
                        $mail->Body = $body_message;
                        $mail->AltBody = strip_tags($body_message);

                        header('Content-type: application/json');

                        if (!$mail->send()) {

                            $response = array(
                                'status' => 0,
                                'icon' => 'error',
                                'title' => 'Email could not be send',
                                'description' => 'Please contact our system provider - : (' . $mail->ErrorInfo . ')',
                            );

                            echo json_encode($response);

                        } else {

                            $response = array(
                                'status'=> 1,
                                'icon' => 'success',
                                'title' => 'Email has been successfully sent',
                                'description' => 'Thank you for choosing our services',
                            );

                            echo json_encode($response);

                        }

                    } catch (Exception $e) {

                        return $mail->ErrorInfo;
                        
                    }

                    break;

                case 2:

                    // Validate Email

                    $query_validate_email = $this->connection->prepare(
                                                                
                        "SELECT clients.client_id,
                                clients.contract_id,                            
                                clients.email_address,
                                clients.name_of_franchisee
                        
                        FROM clients 
                        
                        INNER JOIN contracts
                        
                        ON contracts.client_id = clients.client_id
                        
                        WHERE clients.email_address = '" . $_REQUEST['email_address'] . "'"
            
                    );
            
                    $query_validate_email->execute();
            
                    $get_data_count = $query_validate_email->rowCount();

                    $client_details = $query_validate_email->fetch(PDO::FETCH_ASSOC);

                    if ($get_data_count == 0) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'error',
                            'title' => 'Cannot proceed verification',
                            'description' => 'Please check your valid email or contact our system provider for your assistance',
                        );

                        echo json_encode($response);

                    } else if ($_REQUEST['email_address'] == $client_details['email_address']) {

                        $response = array(
                            'status' => 0,
                            'icon' => 'error',
                            'title' => 'Cannot proceed verification',
                            'description' => 'Please contact our system provider for your assistance',
                        );

                        echo json_encode($response);

                    } else {

                        try {

                            //======== Mailer ========>
    
                            // $usernameMailer = null;
                            // $passwordMailer = null;
    
                            $usernameMailer = "_mainaccount@casloan-app.com";
                            $passwordMailer = "m@trix120518";
    
                            //Server settings
    
                            $mail = new PHPMailer;
                            $mail->isSMTP();
                            $mail->Username = $usernameMailer;
                            $mail->Password = $passwordMailer;
                            $mail->SMTPAuth = true; 
                            $mail->SMTPSecure = 'ssl';
                            $mail->SMTPAutoTLS = false;
                            $mail->Host = 'mail.casloan-app.com';
                            $mail->Port = 465;
    
                            $mail->setFrom('contact.paystore@gmail.com', 'Paystore Business Center');
                            $mail->addAddress($client_details['email_address'], $client_details['name_of_franchisee']);
    
                            $link = 3;
    
                            switch ($link) {

                                case 1:
                                    
                                    $link = "https://paystorecenter.com/renewal-upgrade?client_id='".$client_details['client_id']."'&contract_id='".$client_details['contract_id']."'&email_address='".$client_details['email_address']."'";
                                    
                                    break;

                                case 2:
                                    
                                    $link = "https://paystorecenter.com/paystore-staging/renewal-upgrade?client_id='".$client_details['client_id']."'&contract_id='".$client_details['contract_id']."'&email_address='".$client_details['email_address']."'";
                                    
                                    break;

                                case 3:

                                    $link = "http://localhost/app/paystore-staging/renewal-upgrade?client_id='".$client_details['client_id']."'&contract_id='".$client_details['contract_id']."'&email_address='".$client_details['email_address']."'";
                                    
                                    break;
                                
                                default:

                                    return false;

                                    break;

                            }
    
                            $body_message = '<section class="inner-page mail">
                                                <div class="container">
                                                    <hr/>
                                                    <div class="row">
                                                        <div class="col-md-12 form-group">
                                                            <label class="text-center">
                                                                <img src="https://paystorecenter.com/paystore-staging/public/img/logo.png" width="50%"/>
                                                            </label>
                                                        </div>
                                                        <div class="col-md-12 form-group">
    
                                                            Dear <strong>' . $client_details['name_of_franchisee'] . '</strong> <br/><br/>
    
                                                            To proceed with your request for renewal and upgrade account, please proceed to this link : <br/>
    
                                                            <a href="' . $link . '">' . $link . '</a>
    
                                                            <p>For more inquiries, do not hesitate to email or contact us.</p>
                                                            
                                                            <p>Email : Jessica.paystore@gmail.com</p>
    
                                                            <p>You may also like and follow us on our social media accounts for more updates about our future events:</p>
                                                            
                                                            <p>
                                                                FACEBOOK    : https://www.facebook.com/Paystore-Business-Center-107942864813488/ <br/>
                                                                E-MAIL      : contact.paystore@gmail.com
                                                            </p><br/>
    
                                                            <strong> Paystore Business Center </strong>
                                                            <p>Doña Marilou Bldg. Alexander St. Poblacion, Urdaneta City, Pangasinan</p>
                                                            <p>CONTACT NO. +63 916 727 7244 / +63 950 626 5747</p>
    
                                                        </div>
                                                    </div>
                                                </div>
                                            </section>' ;
                        
                            //Content
                            
                            $mail->isHTML(true);
                            $mail->Subject = 'Paystore Application (Do Not Reply)';
                            $mail->Body = $body_message;
                            $mail->AltBody = strip_tags($body_message);
    
                            header('Content-type: application/json');
    
                            if (!$mail->send()) {
    
                                $response = array(
                                    'status' => 0,
                                    'icon' => 'error',
                                    'title' => 'Renewal / Upgrade Application could not be processed',
                                    'description' => 'Please contact our system provider - : (' . $mail->ErrorInfo . ')',
                                );
    
                                echo json_encode($response);
    
                            } else {
    
                                $response = array(
                                    'status'=> 1,
                                    'icon' => 'success',
                                    'title' => 'Email has been successfully sent',
                                    'description' => 'Thank you for choosing our services',
                                );
    
                                echo json_encode($response);
    
                            }
    
                        } catch (Exception $e) {
    
                            return $mail->ErrorInfo;
                            
                        }

                    }

                    break;

                default :

                    return false;

            }

        } else if (isset($_REQUEST['client_application'])) {
            
            $enable_mailer = $_REQUEST['client_application'];

            switch ($enable_mailer) {

                case 1 :

                    $this->send_mailer_application();
                    $this->received_mailer_application();

                    break;

                case 2:

                    $this->renew_application();
                    $this->received_mailer_application();

                    break;

                case 3:

                    $this->upgrade_application();
                    $this->received_mailer_application();

                    break;

                default :

                    return false;

            }

        }

    }

}

$mailer = new MailerFeedback();
$mailer->push_client_mailer();

?>