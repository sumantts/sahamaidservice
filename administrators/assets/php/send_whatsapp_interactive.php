<?php
    $post_data = '{
        "messaging_product": "whatsapp",
        "recipient_type": "individual",
        "to": "+919432953523",
        "type": "interactive",
        "interactive": {
            "type": "list",
            "header": {
                "type": "text",
                "text": "Choose your Location & Building"
            },
            "body": {
                "text": "We provide our services in the following locations & Buildings."
            },
            "footer": {
                "text": "Please select your location & Buildings from the list below."
            },
            "action": {
                "button": "Location & Building",
                "sections": [
                    {
                        "title": "Saltlake Sector V",
                        "rows": [
                            {
                                "id": "1",
                                "title": "Globsyn Building",
                                "description": "Tower I & Tower II"
                            }, {
                                "id": "2",
                                "title": "Godreg Genesis Building",
                                "description": "Building Description"
                            }
                        ]
                    }, {
                        "title": "Karunamoyee Area",
                        "rows": [
                            {
                                "id": "3",
                                "title": "PWC Building",
                                "description": "Building Description"
                            }, {
                                "id": "4",
                                "title": "Snejuti Building",
                                "description": "Building Description"
                            }
                        ]
                    }
                ]
            }
        }
    }';

    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Section title is too long. Max length is 24"},"fbtrace_id":"AAjsVfHFyu-yTcLkC92htFz"}}
    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Row title is too long. Max length is 24"},"fbtrace_id":"APBwYeE4hT-7asQdRyqknob"}}
    //{"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Section title is too long. Max length is 24"},"fbtrace_id":"AOTTl4xwLLKNzrFkrn_awLe"}}
    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Button label is too long. Max length is 20"},"fbtrace_id":"AhuRzpCRiRGgwBX5Bj3xLiz"}}

    // {"messaging_product":"whatsapp","contacts":[{"input":"+919733935161","wa_id":"919733935161"}],"messages":[{"id":"wamid.HBgMOTE5NzMzOTM1MTYxFQIAERgSMTA4ODE5MTlGMTgxMURGODZGAA=="}]}

    // {"messaging_product":"whatsapp","contacts":[{"input":"+919432953523","wa_id":"919432953523"}],"messages":[{"id":"wamid.HBgMOTE5NDMyOTUzNTIzFQIAERgSMkMxQkY0QkNEOERGRUZDMTE2AA=="}]}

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