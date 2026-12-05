<?php
    $curl = curl_init();
    
    curl_setopt_array($curl, array(
      CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/1350182688181368/messages',
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'POST',
      CURLOPT_POSTFIELDS =>'{
        "messaging_product": "whatsapp",
        "preview_url": false, 
        "recipient_type": "individual",
        "to": "+919733935161",
        "type": "text",
        "text": {
            "body": "Hello Suman, this is a test message!"
        }
    }',
      CURLOPT_HTTPHEADER => array(
        'apikey: 20fb1863-c6e8-11f1-afb3-02c8a5e042bd',
        'Content-Type: application/json'
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;

    // {"messaging_product":"whatsapp","contacts":[{"input":"+919733935161","wa_id":"919733935161"}],"messages":[{"id":"wamid.HBgMOTE5NzMzOTM1MTYxFQIAERgSM0Q0OEUwODM5MUM5NjgwRDhDAA=="}]}
    # INR 4641.72
    // {"messaging_product":"whatsapp","contacts":[{"input":"+919733935161","wa_id":"919733935161"}],"messages":[{"id":"wamid.HBgMOTE5NzMzOTM1MTYxFQIAERgSNDEzOUYyNUQ2RTU2QzlGNjdGAA=="}]}
    

    
?>