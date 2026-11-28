
<?php
// Razor pay webhook

# Database connection
include('../assets/php/sql_conn.php');

# Webhook secret from Razorpay Dashboard
$webhook_secret = 'WV7HsV1MGtryEm8U9siDq26Y';

function generateTransactionReference($length = 6){
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $reference = '';

    for($i = 0; $i < $length; $i++){
        $reference .= $characters[random_int(0, strlen($characters) - 1)];
    }

    return $reference;
}
    
# Send Text Message
function sendWhatsAppMessage($to, $template_name, $parameters){
    $api_username = '1350182688181368';
    $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';

    $params = array();
    if(sizeof($parameters) > 0){
        for($i = 0; $i < sizeof($parameters); $i++){
            $text = (string) $parameters[$i];
            //echo 'text: '. $text;

            $param_obj = new stdClass();
            $param_obj->type = 'text';
            $param_obj->text = $text;

            array_push($params, $param_obj);
        }
    }//end if
    $params_en = json_encode($params);

    $post_fields = '{
        "messaging_product": "whatsapp",
        "recipient_type": "individual",
        "to": "'.$to.'",
        "type": "template",
        "template": {
            "language": {
                "code": "en"
            },
            "name": "'.$template_name.'",
            "components": [
                {
                    "type": "body",
                    "parameters": '.$params_en.'
                }
            ]
        }
    }';

    //echo 'post_fields: '.$post_fields;
    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $post_fields,
    CURLOPT_HTTPHEADER => array(
        'apikey: '.$apikey,
        'Content-Type: application/json'
    ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    return $response;
    // return true; // For testing purposes, return true to indicate success
}//end if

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

    /*file_put_contents(
        'webhook_log.txt',
        date('Y-m-d H:i:s') . "\n" .
        "event : " . $event . "\n\n".
        "payment_id : " . $payment_id . "\n\n".
        "order_id : " . $order_id . "\n\n".
        "webhook_status : " . $webhook_status . "\n\n",
        FILE_APPEND | LOCK_EX
    );*/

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


    /*file_put_contents(
        'webhook_log.txt',
        date('Y-m-d H:i:s') . "\n" .
        "event : " . $event . "\n\n".
        "payment_id : " . $payment_id . "\n\n".
        "order_id : " . $order_id . "\n\n".
        "webhook_status : " . $webhook_status . "\n\n",
        FILE_APPEND | LOCK_EX
    );*/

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

    if($transaction_reference != ''){
        $find_sql2 = "SELECT * FROM whatsapp_context WHERE transaction_reference = '" . $transaction_reference . "'";
        $result2 = mysqli_query($con, $find_sql2);

        $context_data = '';
        $to = '';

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
            $booking_date_f = $context_data->booking_date_f;
            $booking_date_t = $context_data->booking_date_t;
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
            $payment_mode = $context_data->payment_mode;
            $context_data->transaction_id = $transaction_reference;                        


            $sql = "INSERT INTO schedule_log (client_id, client_name, client_mobile, area_location_id, area_location_name, building_id, building_name, service_id, service_name, service_rate_per_hour, booking_date_f, booking_date_t, from_time, to_time, total_hours, total_amount, bill_type, cgst_percent, cgst_amount, sgst_percent, sgst_amount, total_amount_with_tax, amount_paid, amount_due, worker_id, worker_name, worker_mobile, bill_status, bill_status_name, order_placed_date, order_placed_time, order_placed_by, order_placed_by_name, order_channel_name, paid_date, payment_mode, transaction_id) VALUES ('" .$client_id. "', '" .$client_name."', '" .$client_mobile."', '" .$area_location_id."', '" .$area_location_name."', '" .$building_id."', '" .$building_name."', '" .$service_id."', '" .$service_name."', '" .$service_rate_per_hour."', '" .$booking_date_f."', '" .$booking_date_t."', '" .$from_time."', '" .$to_time."', '" .$total_hours."', '" .$total_amount."', '" .$bill_type."', '" .$cgst_percent."', '" .$cgst_amount."', '" .$sgst_percent."', '" .$sgst_amount."', '" .$total_amount_with_tax."', '" .$amount_paid."', '" .$amount_due."', '" .$worker_id."', '" .$worker_name."', '" .$worker_mobile."', '" .$order_status."', '" .$bill_status_name."', '" .$order_placed_date."', '" .$order_placed_time. "', '" .$order_placed_by. "', '" .$order_placed_by_name. "', '" .$order_channel_name. "', '" .$paid_date. "', '" .$payment_mode. "', '" .$transaction_reference. "')";
            $result = $con->query($sql);
            $booking_insert_id = mysqli_insert_id($con);
            $booking_id = str_pad($booking_insert_id, 4, '0', STR_PAD_LEFT);
            $context_data->booking_id = $booking_id;

            $wrkr_strt_otp = generateTransactionReference(6);
            $clint_strt_otp = '';//generateTransactionReference(6);
            $context_data->wrkr_strt_otp = $wrkr_strt_otp;
            $context_data->clint_strt_otp = $clint_strt_otp;

            # Update context data         
            $context_data_json = json_encode($context_data);   
            $update_sql9 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "' WHERE transaction_reference = '" . $transaction_reference . "'";
            mysqli_query($con, $update_sql9);

            //$response_msg .= 'Your booking has been confirmed successfully! Your Booking ID is: #'.$booking_id.'. Thank you for booking with us!';

            # WhatsApp
            # MSG to Client
            $template_name = 'booking_confirmed_successfully';
            $parameters = array();
            $param1 = $booking_id; 
            array_push($parameters, $param1); 
            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);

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

            /*
            🔔 New Work Assigned

            Dear {{1}} $worker_name,

            A new service booking has been assigned to you.

            📋 Booking Details:

            🔹 Booking Number: {{2}} $booking_id
            🔹 Service Name: {{3}} $service_name
            🔹 Customer Name: {{4}} $full_name
            🔹 Customer Location: {{5}} $area_location_name
            🔹 Customer Building: {{6}} $building_name
            🔹 Scheduled Date: {{7}} $booking_date_f
            🔹 Scheduled Time: {{8}} $from_time to $to_time

            🔐 Work Starting Code: {{9}} $wrkr_strt_otp

            Please reach the customer's location on time.

            ⚠️ Important Instructions:
            - Contact the customer before arriving.
            - Verify the booking details.
            - Enter the Work Starting Code to confirm the start of the work.
            - Do not share the starting code with anyone before reaching the customer.

            Thank you,
            Service Management Team */

            $worker_mobile = '8420359853';
            $to = '+91'.$worker_mobile;
            $template_name = 'new_work_assigned_to_worker_new';
            $parameters = array();
            $param1 = $worker_name; 
            $param2 = '#'.$booking_id; 
            $param3 = $service_name; 
            $param4 = $full_name; 
            $param5 = $area_location_name; 
            $param6 = $building_name; 
            $param7 = $booking_date_f; 
            $param8 = $from_time.' to '.$to_time; 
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


            file_put_contents(
                'webhook_log.txt',
                date('Y-m-d H:i:s') . "\n" .
                "whatsapp_response : " . $whatsapp_response . "\n\n",
                FILE_APPEND | LOCK_EX
            );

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


    /*file_put_contents(
        'webhook_log.txt',
        date('Y-m-d H:i:s') . "\n" .
        "event : " . $event . "\n\n".
        "payment_id : " . $payment_id . "\n\n".
        "order_id : " . $order_id . "\n\n".
        "webhook_status : " . $webhook_status . "\n\n",
        FILE_APPEND | LOCK_EX
    );*/

    $update_sql5 = "UPDATE payments SET payment_id = '" . $payment_id . "', webhook_status = '" . $webhook_status . "',  failed_response = '" . $failed_response . "', updated_at = '" . $updated_at . "' WHERE order_id = '" . $order_id . "'";
    mysqli_query($con, $update_sql5);
}



// Respond successfully
http_response_code(200);
echo 'Webhook processed successfully';
?>
