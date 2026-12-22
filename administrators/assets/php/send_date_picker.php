
<?php

// =====================================
// PINBOT API CONFIGURATION
// =====================================

$apiUrl = "https://partnersv1.pinbot.ai/v3/1350182688181368/messages";

$apiKey = "20fb1863-c6e8-11f1-afb3-02c8a5e042bd";

$phoneNumber = "919733935161";

$flowId = "YOUR_PUBLISHED_FLOW_ID";

// =====================================
// WHATSAPP FLOW MESSAGE
// =====================================

$payload = [
    "messaging_product" => "whatsapp",
    "recipient_type" => "individual",
    "to" => $phoneNumber,
    "type" => "interactive",

    "interactive" => [
        "type" => "flow",

        "header" => [
            "type" => "text",
            "text" => "Date Selection"
        ],

        "body" => [
            "text" => "Please select your preferred service date."
        ],

        "footer" => [
            "text" => "Thank you for choosing our service."
        ],

        "action" => [
            "name" => "flow",

            "parameters" => [
                "flow_message_version" => "3",
                "flow_token" => "DATE_BOOKING_001",
                "flow_id" => $flowId,
                "flow_cta" => "Select Date",
                "flow_action" => "navigate",

                "flow_action_payload" => [
                    "screen" => "DATE_SELECTION"
                ]
            ]
        ]
    ]
];

// =====================================
// SEND API REQUEST
// =====================================

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => $apiUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),

    CURLOPT_HTTPHEADER => [
        "apikey: " . $apiKey,
        "Content-Type: application/json"
    ],

    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($curl);

$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if (curl_errno($curl)) {

    echo "cURL Error: " . curl_error($curl);

} else {

    echo "HTTP Status: " . $httpCode;
    echo "<pre>";
    print_r(json_decode($response, true));
    echo "</pre>";

}

curl_close($curl);

?>
