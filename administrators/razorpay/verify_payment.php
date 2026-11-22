<?php

require_once 'config.php';
include('../assets/php/sql_conn.php');

header('Content-Type: application/json');

$data = json_decode(
    file_get_contents("php://input"),
    true
);

$order_id = $data['razorpay_order_id'] ?? '';
$payment_id = $data['razorpay_payment_id'] ?? '';
$signature = $data['razorpay_signature'] ?? '';

if (!$order_id || !$payment_id || !$signature) {
    http_response_code(400);
    echo json_encode(["success" => false]);
    exit;
}

// Generate signature using the secret key
$generated_signature = hash_hmac(
    'sha256',
    $order_id . "|" . $payment_id,
    RAZORPAY_KEY_SECRET
);

// Compare signatures safely
if (hash_equals($generated_signature, $signature)) {
    $status = 'paid';

    $sql1 = "UPDATE payments SET payment_id = '" .$payment_id. "', status = '" .$status. "' WHERE order_id = '" .$order_id. "' ";
    $result1 = $con->query($sql1);

    /*$stmt = $conn->prepare(
        "UPDATE payments
         SET payment_id = ?, status = 'paid'
         WHERE order_id = ? AND status = 'created'"
    );

    $stmt->bind_param("ss", $payment_id, $order_id);
    $stmt->execute();*/

    if ($result1) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Order not found or already processed"
        ]);
    }

} else {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid payment signature"
    ]);
}