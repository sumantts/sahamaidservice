
<?php
// Razor pay webhook

# Database connection
include('../assets/php/sql_conn.php');

# Webhook secret from Razorpay Dashboard
$webhook_secret = 'WV7HsV1MGtryEm8U9siDq26Y';

// Get raw webhook request
$webhook_body = file_get_contents('php://input');

/*file_put_contents(
    'webhook_log.txt',
    date('Y-m-d H:i:s') . "\n" .
    $webhook_body . "\n\n",
    FILE_APPEND | LOCK_EX
);*/


// Get signature
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

// Verify signature
$expected_signature = hash_hmac(
    'sha256',
    $webhook_body,
    $webhook_secret
);

if (empty($signature) || !hash_equals($expected_signature, $signature)) {

    http_response_code(400);
    exit('Invalid signature');
}

// Decode webhook data
$data = json_decode($webhook_body, true);


if (!$data || empty($data['event'])) {
    http_response_code(400);
    exit('Invalid webhook data');
}


$webhookData = json_decode(file_get_contents('php://input'), true);
$updated_at = date('Y-m-d H:i:s');

# authorized
if ( isset($webhookData['event']) && $webhookData['event'] == 'payment.authorized' ) {
    $event = $webhookData['event'];
    $payment_id = $webhookData['payload']['payment']['entity']['id'];
    $order_id = $webhookData['payload']['payment']['entity']['order_id'];
    $webhook_status = $webhookData['payload']['payment']['entity']['status'];

    $authorized_response = json_encode($webhookData);

    $update_sql3 = "UPDATE payments SET payment_id = '" . $payment_id . "', webhook_status = '" . $webhook_status . "', authorized_response = '" . $authorized_response . "', updated_at = '" . $updated_at . "' WHERE order_id = '" . $order_id . "'";
    mysqli_query($con, $update_sql3);
}

# captured
if ( isset($webhookData['event']) && $webhookData['event'] == 'payment.captured' ) {
    $event = $webhookData['event'];
    $payment_id = $webhookData['payload']['payment']['entity']['id'];
    $order_id = $webhookData['payload']['payment']['entity']['order_id'];
    $webhook_status = $webhookData['payload']['payment']['entity']['status'];

    $captured_response = json_encode($webhookData);

    $update_sql4 = "UPDATE payments SET payment_id = '" . $payment_id . "', webhook_status = '" . $webhook_status . "',  captured_response = '" . $captured_response . "', updated_at = '" . $updated_at . "' WHERE order_id = '" . $order_id . "'";
    mysqli_query($con, $update_sql4);

    // Update context data   

    # check the number is exists or not
    $transaction_reference = '';
    $find_sql4 = "SELECT * FROM payments WHERE order_id = '" . $order_id . "'";
    $result4 = mysqli_query($con, $find_sql4);

    if(mysqli_num_rows($result4) > 0){
        $row4 = mysqli_fetch_array($result4);
        $transaction_reference = $row4['transaction_reference'];
    }

    
    /*file_put_contents('webhook_log.txt', 'transaction_reference: '.$transaction_reference . PHP_EOL, FILE_APPEND);*/

    if($transaction_reference != ''){
        $find_sql2 = "SELECT * FROM whatsapp_context WHERE transaction_reference = '" . $transaction_reference . "'";
        $result2 = mysqli_query($con, $find_sql2);

        $context_data = '';
        $to = '';        
        $customer_phone_number = '';

        if(mysqli_num_rows($result2) > 0){
            // Number exists, update context
            $row2 = mysqli_fetch_array($result2);
            $id = $row2['id'];
            $user_id = $row2['user_id'];
            $full_name = $row2['full_name'];
            $temp_data = $row2['temp_data'];
            if($row2['context_data'] != ''){
                $context_data = json_decode($row2['context_data']);
            }
            $phone_number = $row2['phone_number'];
            
            $to = '+'.$phone_number;
        }        
        $customer_phone_number = substr((string) $phone_number, 2);
        
        /*file_put_contents('webhook_log.txt', 'customer_phone_number: '.$customer_phone_number . PHP_EOL, FILE_APPEND);*/
        
        /*file_put_contents('webhook_log.txt', 'context_data: '.json_encode($context_data) . PHP_EOL, FILE_APPEND);*/
        
        # Configure payment data
        if($context_data != ''){
            $context_data->upi_payment = '1';
            $context_data->transaction_reference = $transaction_reference;

            $client_id = $context_data->user_id;
            $client_name = $context_data->full_name;
            $client_mobile = $context_data->phone_number;
            $area_location_id = $context_data->area_location_id;
            $area_location_name = $context_data->area_location_name;
            $building_id = $context_data->building_id;
            $building_name = $context_data->building_name;
            $service_id = $context_data->service_id;
            $service_name = $context_data->service_name;
            $service_rate_per_hour = $context_data->service_rate_per_hour;
            
            /*$booking_date_f = DateTime::createFromFormat('!d/m/Y', $context_data->booking_date_f);
            $booking_date_t = DateTime::createFromFormat('!d/m/Y', $context_data->booking_date_t);*/

            $booking_date_f = $context_data->booking_date_f;
            $booking_date_t = $context_data->booking_date_t;


            /*if ($booking_date_f === false || $booking_date_t === false) {
                throw new UnexpectedValueException('Invalid booking date format; expected d/m/Y.');
            }
            $booking_date_f = $booking_date_f->format('Y-m-d');
            $booking_date_t = $booking_date_t->format('Y-m-d');*/

            $from_time = $context_data->from_time;
            $to_time = $context_data->to_time;
            $total_hours = $context_data->total_hours;
            $total_amount = $context_data->total_amount;
            $bill_type = $context_data->bill_type;
            $cgst_percent = $context_data->cgst_percent;
            $cgst_amount = $context_data->cgst_amount;
            $sgst_percent = $context_data->sgst_percent;
            $sgst_amount = $context_data->sgst_amount;
            $total_amount_with_tax = $context_data->total_amount_with_tax;
            $amount_paid = $context_data->amount_paid;
            $amount_due = 0;
            $worker_id = $context_data->worker_id;
            $worker_name = $context_data->worker_name;
            $worker_mobile = $context_data->worker_mobile;
            $order_status = '7';
            $bill_status_name = 'Payment Received';
            $order_placed_date = date('Y-m-d');
            $order_placed_time = date('H:i:s');
            $order_placed_by = $context_data->user_id;
            $order_placed_by_name = $context_data->full_name;
            $order_channel_name = $context_data->order_channel_name;
            $paid_date = date('Y-m-d');
            $payment_mode = '2';//$context_data->payment_mode;
            $context_data->transaction_id = $transaction_reference;                        

            $wrkr_strt_otp = generateTransactionReferenceSix(6);

            /*file_put_contents('webhook_log.txt', 'wrkr_strt_otp: '.$wrkr_strt_otp . PHP_EOL, FILE_APPEND);*/

            $sql = "INSERT INTO schedule_log (client_id, client_name, client_mobile, area_location_id, area_location_name, building_id, building_name, service_id, service_name, service_rate_per_hour, booking_date_f, booking_date_t, from_time, to_time, total_hours, total_amount, bill_type, cgst_percent, cgst_amount, sgst_percent, sgst_amount, total_amount_with_tax, amount_paid, amount_due, worker_id, worker_name, worker_mobile, bill_status, bill_status_name, order_placed_date, order_placed_time, order_placed_by, order_placed_by_name, order_channel_name, paid_date, payment_mode, transaction_id, wrkr_strt_otp) VALUES ('" .$client_id. "', '" .$client_name."', '" .$client_mobile."', '" .$area_location_id."', '" .$area_location_name."', '" .$building_id."', '" .$building_name."', '" .$service_id."', '" .$service_name."', '" .$service_rate_per_hour."', '" .$booking_date_f."', '" .$booking_date_t."', '" .$from_time."', '" .$to_time."', '" .$total_hours."', '" .$total_amount."', '" .$bill_type."', '" .$cgst_percent."', '" .$cgst_amount."', '" .$sgst_percent."', '" .$sgst_amount."', '" .$total_amount_with_tax."', '" .$amount_paid."', '" .$amount_due."', '" .$worker_id."', '" .$worker_name."', '" .$worker_mobile."', '" .$order_status."', '" .$bill_status_name."', '" .$order_placed_date."', '" .$order_placed_time. "', '" .$order_placed_by. "', '" .$order_placed_by_name. "', '" .$order_channel_name. "', '" .$paid_date. "', '" .$payment_mode. "', '" .$transaction_reference. "', '" .$wrkr_strt_otp. "')";
            $webhook_log = __DIR__ . '/webhook_log.txt';
            //file_put_contents($webhook_log, 'sql: '.$sql . PHP_EOL, FILE_APPEND | LOCK_EX);

            try {
                $result = $con->query($sql);
            } catch (mysqli_sql_exception $exception) {
                /*file_put_contents(
                    $webhook_log,
                    'schedule_log insert failed: '.$exception->getMessage() . PHP_EOL,
                    FILE_APPEND | LOCK_EX
                );*/
                http_response_code(500);
                exit('Booking insert failed');
            }

            if($result === false){
                /*file_put_contents(
                    $webhook_log,
                    'schedule_log insert failed: '.$con->error . PHP_EOL,
                    FILE_APPEND | LOCK_EX
                );*/
                http_response_code(500);
                exit('Booking insert failed');
            }

            $booking_insert_id = mysqli_insert_id($con);
            $booking_id = str_pad($booking_insert_id, 4, '0', STR_PAD_LEFT);
            $context_data->booking_id = $booking_id;

            /*file_put_contents(
                $webhook_log,
                'booking_insert_id: '.$booking_insert_id . PHP_EOL,
                FILE_APPEND | LOCK_EX
            );*/

            
            $clint_strt_otp = ''; 
            $context_data->wrkr_strt_otp = $wrkr_strt_otp;
            $context_data->clint_strt_otp = $clint_strt_otp;

            # Update context data         
            $context_data_json = json_encode($context_data);   
            $update_sql9 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "' WHERE transaction_reference = '" . $transaction_reference . "'";
            mysqli_query($con, $update_sql9);
            
            # create Invoice PDF from here
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://www.sahaservices.in/administrators/generate_pdf.php',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'fn=generateInvoicePDF&log_id='.$booking_insert_id,
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/x-www-form-urlencoded; charset=UTF-8',
                'Accept: application/json, text/javascript, */*; q=0.01',
                'X-Requested-With: XMLHttpRequest',
            ),
            ));

            $response = curl_exec($curl);
            curl_close($curl);

            $file_path = '';
            $file_name = '';
            $response_data = json_decode($response, true);
            if (is_array($response_data) && ($response_data['status'] ?? false) === true) {
                $file_path = $response_data['file_path'] ?? '';
                $file_name = $response_data['file_name'] ?? '';
            }

            # Update file name and file path into db 
            $update_sql11 = "UPDATE schedule_log SET file_name = '" . $file_name . "', file_path = '" . $file_path . "' WHERE log_id = '" . $booking_insert_id . "'";
            mysqli_query($con, $update_sql11);

            /*file_put_contents(
                'webhook_log.txt',                
                "file_path : " . $file_path . " file_name : " . $file_name . "\n\n",
                FILE_APPEND | LOCK_EX
            );*/

            # Send PDF file to client whatsapp number.
            $template_name = 'send_booking_invoice';
            $whatsapp_response = sendWhatsAppMessagePdf($to, $template_name, $file_name, $file_path, $booking_id);
            /*file_put_contents(
                'webhook_log.txt',
                date('Y-m-d H:i:s') . "\n" .
                "PDF sending response : " . $whatsapp_response . "\n\n",
                FILE_APPEND | LOCK_EX
            );*/


            # WhatsApp MSG to Client
            /*$template_name = 'booking_confirmtion_message';
            $parameters = array();
            $param1 = '#'.$booking_id; 
            array_push($parameters, $param1); 
            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);*/

            # Send Invoice to Client (PHP HTML page link)
            /*$template_name = 'booking_confirm_with_invoice';  
            $transaction_reference = base64_encode($booking_insert_id);
            $whatsapp_response = sendWhatsAppButtonParameter($to, $template_name, $transaction_reference);*/

            # MSG to Worker
            $worker_name = $context_data->worker_name;
            $worker_mobile = $context_data->worker_mobile;
            $service_name = $context_data->service_name;
            $full_name = $context_data->full_name;
            $area_location_name = $context_data->area_location_name;
            $building_name = $context_data->building_name;
            $booking_date_f = $context_data->booking_date_f;
            $from_time = $context_data->from_time;
            $to_time = $context_data->to_time;

            //$worker_mobile = '8420359853';
            $to = '+91'.$worker_mobile;
            $template_name = 'worker_booking_assigned_notification';
            $parameters = array();

            $param1 = $worker_name; 
            $param2 = '#'.$booking_id; 
            $param3 = $service_name; 

            $param4 = $full_name; 
            $param5 = $customer_phone_number; 
            $param6 = $area_location_name; 
            $param7 = $building_name; 

            $param8 = $booking_date_f.' '.$from_time.' to '.$to_time;  
            $param9 = $wrkr_strt_otp; 

            array_push($parameters, $param1); 
            array_push($parameters, $param2); 
            array_push($parameters, $param3); 
            array_push($parameters, $param4); 
            array_push($parameters, $param5); 
            array_push($parameters, $param6); 
            array_push($parameters, $param7); 
            array_push($parameters, $param8); 
            array_push($parameters, $param9); 
            $worker_whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);

            # Update context data   
            $update_sql10 = "UPDATE whatsapp_context SET worker_whatsapp_response = '" . $worker_whatsapp_response . "' WHERE transaction_reference = '" . $transaction_reference . "'";
            mysqli_query($con, $update_sql10);

            /*file_put_contents(
                'webhook_log.txt',
                date('Y-m-d H:i:s') . "\n" .
                "whatsapp_response : " . $whatsapp_response . "\n\n",
                FILE_APPEND | LOCK_EX
            );*/

        }//end if
        
    }//end if


}//end captured

# payment failed
if ( isset($webhookData['event']) && $webhookData['event'] == 'payment.failed' ) {
    $event = $webhookData['event'];
    $payment_id = $webhookData['payload']['payment']['entity']['id'];
    $order_id = $webhookData['payload']['payment']['entity']['order_id'];
    $webhook_status = $webhookData['payload']['payment']['entity']['status'];

    $failed_response = json_encode($webhookData);

    $update_sql5 = "UPDATE payments SET payment_id = '" . $payment_id . "', webhook_status = '" . $webhook_status . "',  failed_response = '" . $failed_response . "', updated_at = '" . $updated_at . "' WHERE order_id = '" . $order_id . "'";
    mysqli_query($con, $update_sql5);
}



// Respond successfully
http_response_code(200);
echo 'Webhook processed successfully';
?>
