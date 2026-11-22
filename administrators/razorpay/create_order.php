<?php

require_once 'config.php';
include('../assets/php/sql_conn.php');

header('Content-Type: application/json');

$transactionReference = $_GET['transaction_reference'] ?? '';
if (
    !is_string($transactionReference) ||
    !preg_match('/\A[0-9]+_[A-Z0-9]{8}\z/', $transactionReference)
) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid transaction reference"]);
    exit;
}


function generateTransactionReference($length = 8){
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $reference = '';

    for($i = 0; $i < $length; $i++){
        $reference .= $characters[random_int(0, strlen($characters) - 1)];
    }

    return $reference;
}


$user_id = rtrim(substr($transactionReference, 0, -8), '_');
$transaction_reference = generateTransactionReference(8);

$update_sql3 = "UPDATE whatsapp_context SET transaction_reference = '" . $transaction_reference . "' WHERE user_id = '" . $user_id . "'";
mysqli_query($con, $update_sql3);

$payAmount = 299;

$amount = $payAmount * 100;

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

$sql2 = "INSERT INTO payments (transaction_reference, order_id, amount, status) VALUES ('".$transaction_reference."', '".$order_id."', '".$amount."', '".$status."')";
$result2 = $con->query($sql2); 

echo json_encode([
    "order_id" => $order['id'],
    "amount" => $amount,
    "currency" => "INR",
    "key" => RAZORPAY_KEY_ID
]);