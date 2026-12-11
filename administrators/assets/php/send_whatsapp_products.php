<?php
    $post_data = '{
        "messaging_product": "whatsapp",
        "recipient_type": "individual",
        "to": "+919733935161",
        "type": "interactive",
        "interactive": {
            "type": "product_list",
            "header": {
                "type": "text",
                "text": "Product Header 1"
            },
            "body": {
                "text": "Product Body 1"
            },
            "footer": {
                "text": "Product Footer 1"
            },
            "action": {
                "catalog_id": "1350182688181368",
                "sections": [
                    {
                        "title": "Section 1",
                        "product_items": [
                            {
                                "product_retailer_id": "1001"
                            },
            
                            {
                                "product_retailer_id": "1002"
                            },
                            {
                                "product_retailer_id": "1003"
                            },
                            {
                                "product_retailer_id": "1004"
                            },
                            {
                                "product_retailer_id": "1005"
                            }
                        ]
                    },
                    {
                        "title": "Section 2",
                        "product_items": [
                            {   
                                "product_retailer_id": "2001"
                            },
                            {
                                "product_retailer_id": "2002"
                            },
                            {
                                "product_retailer_id": "2003"
                            },  
                            {
                                "product_retailer_id": "2004"
                            },
                            {
                                "product_retailer_id": "2005"
                            }       
                        ]
                    }
                ]
            }
        }
    }';

        // echo $post_data;
        // exit();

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
      CURLOPT_POSTFIELDS => $post_data,        
      CURLOPT_HTTPHEADER => array(
        'apikey: 20fb1863-c6e8-11f1-afb3-02c8a5e042bd',
        'Content-Type: application/json'
      ),
    ));
    
    $response = curl_exec($curl);
    
    curl_close($curl);
    echo $response;
    
    // {"code":100,"status":"failed","message":"Authentication Failed"}
    
    // {"error":{"message":"(#132001) Template name does not exist in the translation","type":"OAuthException","code":132001,"error_data":{"messaging_product":"whatsapp","details":"template name (welcome_to_saha_enterprise) does not exist in en"},"fbtrace_id":"AoAvTKI-2ZFHH5TQJLH_8-l"}}
    

    
?>