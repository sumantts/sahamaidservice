
<?php
// Razor pay webhook

// Database connection
include('../assets/php/sql_conn.php');

// Webhook secret from Razorpay Dashboard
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
}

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
