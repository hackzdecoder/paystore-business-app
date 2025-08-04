<?php

require('../databases/config/db.config.php');

class Image extends Database {

    public function payment_slip() {

        if (isset($_REQUEST['client_application'])) {

            if(!empty($_FILES)) {

                $clientID = $_REQUEST['client_id'];

                $baseID = $_REQUEST['contract_id'];

                $date_time = date("Y-m-d h:i:s a");

                $uploadDir = "../paystore-admin/public/img/payment-slips/";
    
                $fileName = basename($_FILES['file']['name']); 
    
                $uploadFilePath = $uploadDir . $fileName;
    
                if(move_uploaded_file($_FILES['file']['tmp_name'], $uploadFilePath)) {
                    
                    $query_upload_payment_slip = $this->connection->prepare(

                        "INSERT INTO payment_slips (contract_id, client_id, payment_slip, created_at, updated_at)

                        VALUES (:contract_id, :client_id, :payment_slip, :created_at, :updated_at)
                        
                    ");

                    $query_upload_payment_slip->bindParam(':contract_id', $baseID);
                    $query_upload_payment_slip->bindParam(':client_id', $clientID);
                    $query_upload_payment_slip->bindParam(':payment_slip', $fileName);
                    $query_upload_payment_slip->bindParam(':created_at', $date_time);
                    $query_upload_payment_slip->bindParam(':updated_at', $date_time);
                    $query_upload_payment_slip->execute();
    
                }
    
            }

        }

    }

}

$payment_slip = new Image();
$payment_slip->payment_slip();

?>