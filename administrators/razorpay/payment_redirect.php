<?php
$payment_url = "https://www.sahaservices.in/administrators/razorpay/payment.php?transaction_reference=".$_GET['transaction_reference'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proceed to Payment</title>
</head>
<body>

    <h3>Complete Your Payment</h3>
    <p>Please open this payment page in your mobile browser.</p>

    <a href="<?php echo htmlspecialchars($payment_url); ?>"
       target="_blank"
       rel="noopener noreferrer">
       Open Payment in Browser
    </a>

</body>
</html>
