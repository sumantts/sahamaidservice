<?php 
    # Database connection
    require_once __DIR__ . '/sql_conn.php';

    function sendOptionListMessage($to, $header_text, $body_text, $footer_text, $button_text, $section_title, $section_rows){
        $section_title = mb_substr($section_title, 0, 24, 'UTF-8');

        $post_data = '{
            "messaging_product": "whatsapp",
            "recipient_type": "individual",
            "to": "'.$to.'",
            "type": "interactive",
            "interactive": {
                "type": "list",
                "header": {
                    "type": "text",
                    "text": "'.$header_text.'"
                },
                "body": {
                    "text": "'.$body_text.'"
                },
                "footer": {
                    "text": "'.$footer_text.'"
                },
                "action": {
                    "button": "'.$button_text.'",
                    "sections": [
                        {
                            "title": "'.$section_title.'",
                            "rows": '.json_encode($section_rows).'
                        }
                    ]
                }
            }
        }';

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
        return $response;
    }//end fun

    $to = "+919733935161";
    $header_text = 'Choose New Location';
    $body_text = 'We provide our services in the following locations.';
    $footer_text = 'Please select your location from the list below.';
    $button_text = 'Select Location';
    $section_title = 'Service Locations:';
    $section_rows = array();
    $area_locations = array();

    $sql_area = "SELECT * FROM service_area WHERE parent_sa_id = '0' AND sa_status = '1' LIMIT 10";
    $result_area = mysqli_query($con, $sql_area);
    if(mysqli_num_rows($result_area) > 0){
        while($row_area = mysqli_fetch_array($result_area)){
            $sa_id = $row_area['sa_id'];
            $area_location = $row_area['area_location'];
            $pincode = $row_area['pincode'];
            $street_name = $row_area['street_name'];
            $landmark = $row_area['landmark'];

            $area_location_obj = new stdClass();
            $area_location_obj->sa_id = $sa_id;
            $area_location_obj->area_location = $area_location;
            $area_location_obj->pincode = $pincode; 
            $area_location_obj->street_name = $street_name;
            $area_location_obj->landmark = $landmark;

            array_push($area_locations, $area_location_obj);
        }
    }
    
    if(sizeof($area_locations) > 0){ 
        $sl = 0;
        foreach($area_locations as $area){

            $section_row = new stdClass();
            $section_row->id = $area->sa_id;
            $section_row->title = mb_substr((string) $area->area_location, 0, 24, 'UTF-8');
            $description = "Pin: ".$area->pincode . ", Street:" . $area->street_name . ", Landmark: " . $area->landmark;
            $section_row->description = mb_substr($description, 0, 72, 'UTF-8');

            array_push($section_rows, $section_row);
            $sl++;
        }
    }
            
            

    $response = sendOptionListMessage($to, $header_text, $body_text, $footer_text, $button_text, $section_title, $section_rows);
    echo $response;

    
    // {"code":100,"status":"failed","message":"Authentication Failed"}
    
    // {"error":{"message":"(#132001) Template name does not exist in the translation","type":"OAuthException","code":132001,"error_data":{"messaging_product":"whatsapp","details":"template name (welcome_to_saha_enterprise) does not exist in en"},"fbtrace_id":"AoAvTKI-2ZFHH5TQJLH_8-l"}}
    


    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Section title is too long. Max length is 24"},"fbtrace_id":"AAjsVfHFyu-yTcLkC92htFz"}}
    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Row title is too long. Max length is 24"},"fbtrace_id":"APBwYeE4hT-7asQdRyqknob"}}
    //{"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Section title is too long. Max length is 24"},"fbtrace_id":"AOTTl4xwLLKNzrFkrn_awLe"}}
    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Button label is too long. Max length is 20"},"fbtrace_id":"AhuRzpCRiRGgwBX5Bj3xLiz"}}
    // {"error":{"message":"(#131009) Parameter value is not valid","code":131009,"type":"OAuthException","error_data":{"messaging_product":"whatsapp","details":"Total row count exceed max allowed count: 10"},"fbtrace_id":"AjXJxMXsNez4Jb4PaSootwn"}}

    // {"messaging_product":"whatsapp","contacts":[{"input":"+919733935161","wa_id":"919733935161"}],"messages":[{"id":"wamid.HBgMOTE5NzMzOTM1MTYxFQIAERgSMTA4ODE5MTlGMTgxMURGODZGAA=="}]}

    // {"messaging_product":"whatsapp","contacts":[{"input":"+919432953523","wa_id":"919432953523"}],"messages":[{"id":"wamid.HBgMOTE5NDMyOTUzNTIzFQIAERgSMkMxQkY0QkNEOERGRUZDMTE2AA=="}]}
    
?>