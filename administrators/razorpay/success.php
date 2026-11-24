<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Successful | Saha Enterprise</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 24px;
            background: #f3f7fa;
            color: #233344;
            font-family: Arial, Helvetica, sans-serif;
        }

        .success-card {
            width: 100%;
            max-width: 480px;
            padding: 40px 32px;
            border: 1px solid #e3ebf0;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 36px rgba(27, 55, 76, 0.1);
            text-align: center;
        }

        .success-icon {
            display: flex;
            width: 72px;
            height: 72px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: #e8f7ef;
            color: #16834a;
            font-size: 38px;
            font-weight: 700;
        }

        h1 {
            margin: 0 0 12px;
            color: #173b57;
            font-size: 28px;
        }

        .confirmation {
            margin: 0;
            color: #526575;
            font-size: 16px;
            line-height: 1.6;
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

        @media (max-width: 480px) {
            .success-card {
                padding: 32px 22px;
            }

            h1 {
                font-size: 25px;
            }
        }
    </style>
</head>
<body>
    <main class="success-card" role="status" aria-labelledby="success-title">
        <div class="success-icon" aria-hidden="true">&#10003;</div>
        <h1 id="success-title">Payment successful</h1>
        <p class="confirmation">Your payment has been verified successfully. Thank you for choosing Saha Enterprise.</p>
        <div class="next-step">
            <strong>What to do next</strong><br>
            Close this WhatsApp in-app browser to return to WhatsApp.
        </div>
    </main>
</body>
</html>
