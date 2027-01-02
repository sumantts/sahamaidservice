<?php
$transaction_reference = $_GET['transaction_reference'] ?? '';
if (!is_string($transaction_reference) || !preg_match('/\A[0-9]+[A-Za-z0-9]{8}\z/', $transaction_reference)) {
    $transaction_reference = '';
} else {
    $transaction_reference = strtoupper($transaction_reference);

    # Verify if the transaction reference exists in the database
    include('../assets/php/sql_conn.php');
    $find_sql2 = "SELECT * FROM whatsapp_context WHERE transaction_reference = '" . $transaction_reference . "'";
    $result2 = mysqli_query($con, $find_sql2);

    $context_data = '';
    $to = '';        
    $customer_phone_number = '';
    $proceed_to_pay = '';

    if(mysqli_num_rows($result2) > 0){
        // Number exists, update context
        $row2 = mysqli_fetch_array($result2);
        $id = $row2['id'];
        $user_id = $row2['user_id'];
        $full_name = $row2['full_name'];
        $temp_data = $row2['temp_data'];
        if($row2['context_data'] != ''){
            $context_data = json_decode($row2['context_data']);
            $proceed_to_pay = $context_data->proceed_to_pay;
        }
        $phone_number = $row2['phone_number'];
        
        $to = '+'.$phone_number;
    }  

    
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Payment - Saha Enterprise</title>
    <style>
        .payment-instruction {
            max-width: 520px;
            margin: 12px 0 18px;
            padding: 12px 16px;
            border-left: 4px solid #3399cc;
            border-radius: 4px;
            background-color: #eef7fc;
            color: #1f4e6d;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<?php
if($proceed_to_pay == "Cancel"){
    
    echo "<h2>Payment Cancelled</h2>";
    echo "<p>Your payment process has been cancelled. If you wish to proceed with the payment, please initiate the process again.</p>";        
}else{
?>
<h2>Saha Enterprise - RazorPay Payment</h2>

<div class="payment-instruction" role="alert">
    <strong>Payment instruction:</strong> Please review the payment details carefully, then click <strong>Pay Now</strong> to complete the payment securely through Razorpay.
</div>

<!-- <input type="number" name="pay_amount" id="pay_amount" min="1" max="21474836" step="1" > -->


<input type="hidden" name="transaction_reference" id="transaction_reference" pattern="[0-9]+[A-Z0-9]{8}" maxlength="40" required autocomplete="off" value="<?= htmlspecialchars($transaction_reference, ENT_QUOTES, 'UTF-8') ?>">
<button id="payButton">Pay Now</button>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById('transaction_reference').addEventListener('input', function () {
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '').slice(0, 40);
});

document.getElementById('payButton').onclick = async function () {

    // Create order on the PHP server
    const transactionReference = document.getElementById('transaction_reference');
    if (!transactionReference.reportValidity()) {
        return;
    }

    //const payAmount = document.getElementById('pay_amount').value;
    const query = new URLSearchParams({
        //pay_amount: payAmount,
        transaction_reference: transactionReference.value
    });
    const response = await fetch(
        `create_order.php?${query.toString()}`
    );

    const order = await response.json();

    if (!order.order_id) {
        alert("Unable to create payment order");
        return;
    }

    const options = {
        key: order.key,
        amount: order.amount,
        currency: order.currency,
        name: "Saha Enterprise - RazorPay Payment",
        description: "Wallet Recharge",
        order_id: order.order_id,

        handler: async function (payment) {

            // Verify payment on the PHP server
            const verifyResponse = await fetch(
                'verify_payment.php',
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payment)
                }
            );

            const result = await verifyResponse.json();

            if (result.success) {
                window.location.href = "success.php";
            } else {
                alert("Payment verification failed");
            }
        },

        theme: {
            color: "#3399cc"
        }
    };

    const razorpay = new Razorpay(options);

    razorpay.on('payment.failed', function (response) {
        alert(response.error.description);
    });

    razorpay.open();
};

window.addEventListener('load', function () {
    const transactionReference = document.getElementById('transaction_reference');
    if (transactionReference.value) {
        document.getElementById('payButton').click();
    }
});
</script>
<?php } ?>

</body>
</html>