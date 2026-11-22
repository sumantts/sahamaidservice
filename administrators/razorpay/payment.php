<?php
$transaction_reference = $_GET['transaction_reference'] ?? '';
if (!is_string($transaction_reference) || !preg_match('/\A[0-9]+_[A-Za-z0-9]{8}\z/', $transaction_reference)) {
    $transaction_reference = '';
} else {
    $transaction_reference = strtoupper($transaction_reference);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Payment - Saha Enterprise</title>
</head>
<body>

<h2>Saha Enterprise - RazorPay Payment</h2>

<p>Transaction Reference: <?= htmlspecialchars($transaction_reference, ENT_QUOTES, 'UTF-8') ?></p>

<!-- <input type="number" name="pay_amount" id="pay_amount" min="1" max="21474836" step="1" > -->
<label for="transaction_reference">Transaction reference (A-Z, 0-9)</label>
<input type="text" name="transaction_reference" id="transaction_reference" pattern="[0-9]+_[A-Z0-9]{8}" maxlength="40" required autocomplete="off" value="<?= htmlspecialchars($transaction_reference, ENT_QUOTES, 'UTF-8') ?>">
<button id="payButton">Pay Now</button>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
document.getElementById('transaction_reference').addEventListener('input', function () {
    this.value = this.value.toUpperCase().replace(/[^A-Z0-9_]/g, '').slice(0, 40);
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

</body>
</html>