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
      CURLOPT_POSTFIELDS => json_encode(array(
        'messaging_product' => 'whatsapp',
        'recipient_type' => 'individual',
        'to' => '+919733935161',
        'type' => 'template',
        'template' => array(
            'language' => array(
                'code' => 'en',
            ),
            'name' => 'send_invoice_pdf',
            'components' => array(
                array(
                    'type' => 'body',
                    'parameters' => array(
                        array(
                            'type' => 'text',
                            'text' => '0016',
                        ),
                    ),
                ),
                array(
                    'type' => 'header',
                    'parameters' => array(
                        array(
                            'type' => 'document',
                            'document' => array(
                                'link' => 'https://www.sahaservices.in/administrators/uploads/pdf/invoice_0016.pdf',
                                'filename' => 'Booking_Invoice.pdf',
                            ),
                        ),
                    ),
                ),
            ),
        ),
      )),
      CURLOPT_HTTPHEADER => array(
        'apikey: 20fb1863-c6e8-11f1-afb3-02c8a5e042bd',
        'Content-Type: application/json'
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;
    
    // {"messaging_product":"whatsapp","contacts":[{"input":"+919733935161","wa_id":"919733935161"}],"messages":[{"id":"wamid.HBgMOTE5NzMzOTM1MTYxFQIAERgSMTAzMUFEQURBMTM5NDFFMTZGAA==","message_status":"accepted"}]}
    // {"messaging_product":"whatsapp","contacts":[{"input":"+919733935161","wa_id":"919733935161"}],"messages":[{"id":"wamid.HBgMOTE5NzMzOTM1MTYxFQIAERgSM0U2MDg1OUYwRDgyNjAyNUE2AA==","message_status":"accepted"}]}
    
    
?>