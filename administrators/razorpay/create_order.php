<?php

require_once 'config.php';
include('../assets/php/sql_conn.php');

header('Content-Type: application/json');

$transactionReference = $_GET['transaction_reference'] ?? '';

if (
    !is_string($transactionReference) ||
    !preg_match('/\A[0-9]+[A-Z0-9]{8}\z/', $transactionReference)
) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid transaction reference"]);
    exit;
}

$user_id = rtrim(substr($transactionReference, 0, -8), '_');
$transaction_reference = generateTransactionReference(8);


$update_sql3 = "UPDATE whatsapp_context SET transaction_reference = '" . $transaction_reference . "' WHERE user_id = '" . $user_id . "'";
mysqli_query($con, $update_sql3);

$find_sql2 = "SELECT * FROM whatsapp_context WHERE user_id = '" . $user_id . "'";
$result2 = mysqli_query($con, $find_sql2);

if (!$result2) {
    error_log('Failed to load payment context: ' . mysqli_error($con));
    http_response_code(500);
    echo json_encode(["error" => "Unable to load payment details"]);
    exit;
}

$payAmount = 0;
$proceed_to_pay = '';
if(mysqli_num_rows($result2) > 0){
    // Number exists, update context
    $row2 = mysqli_fetch_array($result2);
    $payAmount = $row2['total_amount_with_tax'];

    if($row2['context_data'] != ''){
        $context_data = json_decode($row2['context_data']);
        $proceed_to_pay = $context_data->proceed_to_pay;
    }
}


if ($proceed_to_pay == "Cancel") {
    http_response_code(400);
    echo json_encode(["error" => "Your payment link has expired, and your booking has been cancelled successfully. If you wish to proceed, please create a new booking. Thank you!"]);
    exit;
}

$amount = (int) round((float) $payAmount * 100);
if ($amount <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "No payable amount found"]);
    exit;
}

$data = [
    "amount" => $amount,
    "currency" => "INR",
    "receipt" => $transaction_reference
];

$ch = curl_init(
    "https://api.razorpay.com/v1/orders"
);

curl_setopt($ch, CURLOPT_USERPWD,
    RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET
);

curl_setopt($ch, CURLOPT_POST, true);

curl_setopt($ch, CURLOPT_POSTFIELDS,
    json_encode($data)
);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

$response = curl_exec($ch);

if ($response === false) {
    http_response_code(500);
    echo json_encode(["error" => "Order creation failed"]);
    exit;
}

$order = json_decode($response, true);

curl_close($ch);

if (!isset($order['id'])) {
    http_response_code(500);
    echo json_encode(["error" => "Invalid Razorpay response"]);
    exit;
}

$order_id = $order['id']; 
$status = 'created';

$sql2 = "INSERT INTO payments (
    transaction_reference,
    order_id,
    amount,
    status,
    webhook_status,
    authorized_response,
    captured_response,
    failed_response,
    updated_at
) VALUES (?, ?, ?, ?, '', '', '', '', '')";
$stmt = $con->prepare($sql2);
$stmt->bind_param("ssis", $transaction_reference, $order_id, $amount, $status);
$result2 = $stmt->execute();
$stmt->close();

if (!$result2) {
    error_log('Failed to save Razorpay order: ' . mysqli_error($con));
    http_response_code(500);
    echo json_encode(["error" => "Unable to save payment order"]);
    exit;
}

echo json_encode([
    "order_id" => $order['id'],
    "amount" => $amount,
    "currency" => "INR",
    "key" => RAZORPAY_KEY_ID
]);