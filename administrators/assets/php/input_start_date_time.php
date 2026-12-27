<?php
    # Database connection
    require_once __DIR__ . '/sql_conn.php';

    $reference = '';
    if(isset($_GET['reference'])){
        $reference = base64_decode($_GET['reference']);
    }

    if(isset($_POST['submit'])){
        $start_datetime = $_POST['start_datetime'] ?? '';
        $hours = $_POST['hours'] ?? '';
        $reference = $_POST['reference'] ?? ''; 

        $context_data = new stdClass();
        $phone_number = '';
        $to = '';

        # check the number is exists or not
        $find_sql2 = "SELECT * FROM whatsapp_context WHERE id = '" . $reference . "'";
        $result2 = mysqli_query($con, $find_sql2);

        if(mysqli_num_rows($result2) > 0){
            // Number exists, update context
            $row2 = mysqli_fetch_array($result2);
            $id = $row2['id'];
            $user_id = $row2['user_id'];
            $full_name = $row2['full_name'];
            $phone_number = $row2['phone_number'];
            $to = '+' . $phone_number;

            if($row2['context_data'] != ''){
                $context_data = json_decode($row2['context_data']);

                $context_data->booking_date_f = explode('T', $start_datetime)[0]; // 2026-12-27
                $context_data->from_time = explode('T', $start_datetime)[1]; // 16:11

                $date = new DateTime($start_datetime);
                $date->modify('+2 hours');

                $endDateTime = $date->format('Y-m-d\TH:i');
                
                $context_data->booking_date_t = explode('T', $endDateTime)[0];;
                $context_data->to_time = explode('T', $endDateTime)[1];
                $context_data->total_hours = $hours;


            }
        }

        $context_data_json = json_encode($context_data);
        $update_sql_10 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "' WHERE id = '" . $reference . "'";
        mysqli_query($con, $update_sql_10);


        # WhatsApp
        $template_name = 'confirm_date_time';
        $parameters = array();
        $param1 = $context_data->booking_date_f;
        $param2 = $context_data->from_time; //date('h:m A', strtotime($context_data->from_time));
        $param3 = $context_data->booking_date_t;
        $param4 = $context_data->to_time; //date('h:m A', strtotime($context_data->to_time));

        array_push($parameters, $param1);
        array_push($parameters, $param2);
        array_push($parameters, $param3);
        array_push($parameters, $param4);
        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);

    }//end if

    //booking_schedule_request

    /*if($reference != ''){
        $work_done_requested = 1;
        $work_done_requested_at = date('Y-m-d H:i:s');
        $bill_status = '5';
        $bill_status_name = 'Service is Delivered by Worker';

        $update_sql_9 = "UPDATE schedule_log SET bill_status = '" .$bill_status."', bill_status_name = '" .$bill_status_name."', work_done_requested = '" .$work_done_requested."', work_done_requested_at = '" .$work_done_requested_at. "' WHERE transaction_id = '" .$reference. "' ";
        mysqli_query($con, $update_sql_9);

        $context_data = new stdClass();
        $phone_number = '';

        # check the number is exists or not
        $find_sql2 = "SELECT * FROM whatsapp_context WHERE transaction_reference = '" . $reference . "'";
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
        $update_sql_10 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "' WHERE transaction_reference = '" . $reference . "'";
        mysqli_query($con, $update_sql_10);

    }*///end if

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Start Date and Time</title>
	<!-- Favicon icon -->
	<link rel="icon" href="assets/images/<?=$ico?>" type="image/x-icon">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            gap: 18px;
            padding: 20px 16px 32px;
            background: #f3f7f5;
            color: #20332a;
            font-family: Arial, Helvetica, sans-serif;
        }

        .brand-logo {
            display: block;
            width: min(100%, 160px);
            max-height: 72px;
            object-fit: contain;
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

        .start-time-form {
            margin-top: 24px;
            text-align: left;
        }

        .start-time-form label {
            display: block;
            margin: 0 0 8px;
            color: #20332a;
            font-size: 14px;
            font-weight: 700;
        }

        .start-time-form input,
        .start-time-form select {
            width: 100%;
            margin: 0 0 18px;
            padding: 12px;
            border: 1px solid #cbd8d0;
            border-radius: 8px;
            background: #fff;
            color: #20332a;
            font: inherit;
        }

        .start-time-form button {
            width: 100%;
            padding: 13px 16px;
            border: 0;
            border-radius: 8px;
            background: #21864b;
            color: #fff;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 480px) {
            .confirmation-card {
                padding: 36px 24px;
            }

            body {
                gap: 14px;
                padding-top: 16px;
            }
        }

        

        .next-step {
            margin-top: 28px;
            padding: 16px;
            border: 1px solid #cfe7f5;
            border-radius: 10px;
            background: #f0f8fc;
            color: #28536d;
            font-size: 15px;
            line-height: 1.6;
            text-align: left;
        }

        .next-step strong {
            color: #173b57;
        }
    </style>
</head>
<body>
    <img src="../images/<?=$logo?>" alt="<?php echo $p_name; ?>" class="brand-logo">

    <?php if(isset($_POST['submit'])){ ?>
    <main class="confirmation-card">
        <div class="success-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="m5 12.5 4.5 4.5L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <p class="status-label">Successfully Sent</p>
        <h1>Booking Date and Time Recorded</h1> 
        <p class="message">Your request has been sent successfully.</p>
        
        <div class="next-step">
            <strong>What to do next</strong><br>
            Close this WhatsApp in-app browser to return to WhatsApp.
        </div>
    </main>
    <?php }else{?>
    <main class="confirmation-card"> 
        <h1>Start Date and Time</h1>
        <form class="start-time-form" method="post">
            <label for="start_datetime">Date and time</label>
            <input type="datetime-local" id="start_datetime" name="start_datetime" required>

            <label for="hours">Hours</label>
            <select id="hours" name="hours" required>
                <option value="">Select hours</option>
                <?php for($hour = 1; $hour <= 12; $hour++){ ?>
                    <option value="<?= $hour ?>"><?= $hour ?> <?= $hour === 1 ? 'hour' : 'hours' ?></option>
                <?php } ?>
            </select>

            <input type="hidden" name="reference" value="<?= htmlspecialchars($reference) ?>">
            <button type="submit" name="submit">Submit</button>
        </form>
    </main>
    <?php } ?>
</body>
</html>