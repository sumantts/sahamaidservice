<?php
    # Database connection
    require_once __DIR__ . '/sql_conn.php';

    $transaction_reference = $_GET['reference'] ?? '';

    if($transaction_reference != ''){
        $work_done_requested = 1;
        $work_done_requested_at = date('Y-m-d H:i:s');
        $bill_status = '5';
        $bill_status_name = 'Service is Delivered by Worker';

        $update_sql_9 = "UPDATE schedule_log SET bill_status = '" .$bill_status."', bill_status_name = '" .$bill_status_name."', work_done_requested = '" .$work_done_requested."', work_done_requested_at = '" .$work_done_requested_at. "' WHERE transaction_id = '" .$transaction_reference. "' ";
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
        $parameters = array();
        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);

        $context_data->work_done_requested = $work_done_requested;
        $context_data->work_done_requested_at = $work_done_requested_at;
        
        $context_data_json = json_encode($context_data);
        $update_sql_10 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "' WHERE transaction_reference = '" . $transaction_reference . "'";
        mysqli_query($con, $update_sql_10);

    }//end if

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Work completion request sent</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background: #f3f7f5;
            color: #20332a;
            font-family: Arial, Helvetica, sans-serif;
        }

        .confirmation-card {
            width: min(100%, 520px);
            padding: 44px 36px;
            border: 1px solid #e1ebe5;
            border-radius: 20px;
            background: #fff;
            box-shadow: 0 16px 48px rgba(31, 72, 49, 0.09);
            text-align: center;
        }

        .success-icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 22px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e6f5eb;
            color: #21864b;
        }

        .success-icon svg {
            width: 34px;
            height: 34px;
        }

        .status-label {
            margin: 0 0 10px;
            color: #21864b;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0 0 14px;
            font-size: clamp(24px, 6vw, 30px);
            line-height: 1.25;
        }

        .message {
            margin: 0;
            color: #5b6d63;
            font-size: 16px;
            line-height: 1.65;
        }

        @media (max-width: 480px) {
            .confirmation-card {
                padding: 36px 24px;
            }
        }
    </style>
</head>
<body>
    <main class="confirmation-card" role="status" aria-live="polite">
        <div class="success-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <p class="status-label">Request sent</p>
        <h1>Work completion submitted</h1>
        <p class="message">Your work completion request has been successfully sent to the Client. Please wait for the Client's approval.</p>
    </main>
</body>
</html>