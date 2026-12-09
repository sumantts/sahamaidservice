<?php
    # Database connection
    require_once __DIR__ . '/sql_conn.php';

    $transaction_reference = $_GET['reference'] ?? '';
    //echo 'transaction_reference: '.$transaction_reference;
    /*if (!is_string($transaction_reference) || !preg_match('/\A[0-9]+[A-Za-z0-9]{8}\z/', $transaction_reference)) {
        $transaction_reference = '';
    } else {
        $transaction_reference = strtoupper($transaction_reference);
    }*/


    echo ' Work Done Request '.$transaction_reference;

    if($transaction_reference != ''){
        $work_done_requested = 1;
        $work_done_requested_at = date('Y-m-d H:i:s');

        echo $update_sql_9 = "UPDATE schedule_log SET work_done_requested = '" .$work_done_requested."', work_done_requested_at = '" .$work_done_requested_at. "' WHERE transaction_id = '" .$transaction_reference. "' ";
        mysqli_query($con, $update_sql_9);

        $context_data = new stdClass();
        $phone_number = '';

        # check the number is exists or not
        $find_sql2 = "SELECT * FROM whatsapp_context WHERE transaction_reference = '" . $transaction_reference . "'";
        $result2 = mysqli_query($con, $find_sql2);

        if(mysqli_num_rows($result2) > 0){
            // Number exists, update context
            $row2 = mysqli_fetch_array($result2);
            $id = $row2['id'];
            $user_id = $row2['user_id'];
            $full_name = $row2['full_name'];
            $phone_number = $row2['phone_number'];
            if($row2['context_data'] != ''){
                $context_data = json_decode($row2['context_data']);
            }
        }
        
        # send message to client Workdone approved
        // Your service has been marked as completed by the assigned worker. Please confirm whether you have received the service properly by clicking the button below.
        $to = '+'.$phone_number; 
        $template_name = 'press_work_done_approve_button';
        echo $whatsapp_response = sendWhatsAppButtonParameter($to, $template_name, $transaction_reference);

    }//end if

?>

<h4>Your Work Done request sent to your customer. Customer will approve your request soon.</h4>