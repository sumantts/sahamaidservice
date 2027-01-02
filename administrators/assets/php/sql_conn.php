<?php

	error_reporting(E_ALL);
	ini_set('display_errors', 1);
	//error_reporting(0);

	if(isset($_SERVER['HTTP_HOST']) && $_SERVER['HTTP_HOST'] == 'localhost'){
		$host = 'localhost';
		$username = 'root';
		$password = '';
		$dbname = 'sahaserv_sahamaidservice';
	}else{	
		$host = 'localhost';
		$username = 'sahaserv_sahamaidservice';
		$password = 'sahamaidservice123!@#';
		$dbname = 'sahaserv_sahamaidservice';
	}
	$mysqli = new mysqli($host, $username, $password, $dbname);

	// Check connection
	if ($mysqli -> connect_errno) {
		echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
		exit();
	}else{
		//echo "Connected Successfully";
	}

	$con = mysqli_connect($host, $username, $password, $dbname);
	if (mysqli_connect_errno())
	{
		echo "Failed to connect to MySQL: " . mysqli_connect_error();
		exit();
	}
	session_start();
	
	// Set the default timezone to Asia/Kolkata
	date_default_timezone_set('Asia/Kolkata');

	# Dynamic Text plus URL button with parameter 
    function sendTextCtaButtonMessage($to, $template_name, $parameters, $cta_parameter){
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';

        $params = array();
        if(sizeof($parameters) > 0){
            for($i = 0; $i < sizeof($parameters); $i++){
                $text = (string) $parameters[$i];
                //echo 'text: '. $text;

                $param_obj = new stdClass();
                $param_obj->type = 'text';
                $param_obj->text = $text;

                array_push($params, $param_obj);
            }
        }//end if
        $params_en = json_encode($params);

        $post_fields = '{
            "messaging_product": "whatsapp",
            "recipient_type": "individual",
            "to": "'.$to.'",
            "type": "template",
            "template": {
                "language": {
                    "code": "en"
                },
                "name": "'.$template_name.'",
                "components": [
                    {
                        "type": "body",
                        "parameters": '.$params_en.'
                    },{
						"type": "button",
						"sub_type": "url",
						"index": "0",
						"parameters": [
							{
								"type": "text",
								"text": "'.$cta_parameter.'"
							}
						]
					}
                ]
            }
        }';

        //echo 'post_fields: '.$post_fields;
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $post_fields,
        CURLOPT_HTTPHEADER => array(
            'apikey: '.$apikey,
            'Content-Type: application/json'
        ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
        // return true; // For testing purposes, return true to indicate success
    }//end if
	
    
    # Send Text Message	 
    function sendWhatsAppMessage($to, $template_name, $parameters){
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';

        $params = array();
        if(sizeof($parameters) > 0){
            for($i = 0; $i < sizeof($parameters); $i++){
                $text = (string) $parameters[$i];
                //echo 'text: '. $text;

                $param_obj = new stdClass();
                $param_obj->type = 'text';
                $param_obj->text = $text;

                array_push($params, $param_obj);
            }
        }//end if
        $params_en = json_encode($params);

        $post_fields = '{
            "messaging_product": "whatsapp",
            "recipient_type": "individual",
            "to": "'.$to.'",
            "type": "template",
            "template": {
                "language": {
                    "code": "en"
                },
                "name": "'.$template_name.'",
                "components": [
                    {
                        "type": "body",
                        "parameters": '.$params_en.'
                    }
                ]
            }
        }';

        //echo 'post_fields: '.$post_fields;
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $post_fields,
        CURLOPT_HTTPHEADER => array(
            'apikey: '.$apikey,
            'Content-Type: application/json'
        ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
        // return true; // For testing purposes, return true to indicate success
    }//end if
	 
	# Send message with PDF 
    function sendWhatsAppMessagePdf($to, $template_name, $file_name, $file_path, $booking_id){
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';
		//$template_name = 'send_invoice_pdf'; 'confirm_booking_with_invoice_pdf'
        $curl = curl_init();
    
		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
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
			'to' => $to,
			'type' => 'template',
			'template' => array(
				'language' => array(
					'code' => 'en',
				),
				'name' => $template_name,
				'components' => array(
					array(
						'type' => 'body',
						'parameters' => array(
							array(
								'type' => 'text',
								'text' => $booking_id,
							),
						),
					),
					array(
						'type' => 'header',
						'parameters' => array(
							array(
								'type' => 'document',
								'document' => array(
									'link' => 'https://www.sahaservices.in/administrators/'.$file_path,
									'filename' => $file_name,
								),
							),
						),
					),
				),
			),
		)),
		CURLOPT_HTTPHEADER => array(
			'apikey: '.$apikey,
			'Content-Type: application/json'
		),
		));
		
		$response = curl_exec($curl);
		
		curl_close($curl);
		return $response;
    }//end if


    # Send Image message via WhatsApp
    function sendWhatsAppImageMessage($to, $template_name, $parameters){
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';
        $img_url = 'https://www.sahaservices.in/administrators/assets/php/souvice_biswas.jpeg';

        $params = array();
        if(sizeof($parameters) > 0){
            for($i = 0; $i < sizeof($parameters); $i++){
                $text = (string) $parameters[$i];
                //echo 'text: '. $text;

                $param_obj = new stdClass();
                $param_obj->type = 'text';
                $param_obj->text = $text;

                array_push($params, $param_obj);
            }
        }//end if
        $params_en = json_encode($params);

        $post_fields = '{
            "messaging_product": "whatsapp",
            "recipient_type": "individual",
            "to": "'.$to.'",
            "type": "template",
            "template": {
                "language": {
                    "code": "en"
                },
                "name": "'.$template_name.'",
                "components": [
                    {
                        "type": "header",
                        "parameters": [
                            {
                                "type": "image",
                                "image": {
                                    "link": "'.$img_url.'"
                                }
                            }
                        ]
                    },
                    {
                        "type": "body",
                        "parameters": '.$params_en.'
                    }
                ]
            }
        }';

        //echo 'post_fields: '.$post_fields;
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $post_fields,
        CURLOPT_HTTPHEADER => array(
            'apikey: '.$apikey,
            'Content-Type: application/json'
        ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
        //return true; // For testing purposes, return true to indicate success
    }//end if    
    
    # Send Button URL parameter
    function sendWhatsAppButtonParameter($to, $template_name, $transaction_reference){
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';
        

        $post_fields = '{
            "messaging_product": "whatsapp",
            "recipient_type": "individual",
            "to": "'.$to.'",
            "type": "template",
            "template": {
                "language": {
                    "code": "en"
                },
                "name": "'.$template_name.'",
                "components": [
                    {
                        "type": "button",
                        "sub_type": "url",
                        "index": "0",
                        "parameters": [
                            {
                                "type": "text",
                                "text": "'.$transaction_reference.'"
                            }
                        ]
                    }
                ]
            }
        }';
        
        $curl = curl_init();
    
        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $post_fields,
        CURLOPT_HTTPHEADER => array(
            'apikey: '.$apikey,
            'Content-Type: application/json'
        ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
        // return true; // For testing purposes, return true to indicate success
    }//end if

	# Option List Message
	function sendOptionListMessage($to, $header_text, $body_text, $footer_text, $button_text, $section_title, $section_rows){		
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';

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
        CURLOPT_URL => 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $post_data,        
        CURLOPT_HTTPHEADER => array(
            'apikey: '.$apikey,
            'Content-Type: application/json'
        ),
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        return $response;
    }//end fun

    function generateTransactionReference($length = 8){
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $reference = '';

        for($i = 0; $i < $length; $i++){
            $reference .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $reference;
    }	

	function generateTransactionReferenceSix($length = 6){
		$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
		$reference = '';

		for($i = 0; $i < $length; $i++){
			$reference .= $characters[random_int(0, strlen($characters) - 1)];
		}

		return $reference;
	}
	
	# Show Typing...
    function showTypingIndicator($message_id){
        $api_username = '1350182688181368';
        $apikey = '20fb1863-c6e8-11f1-afb3-02c8a5e042bd';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://partnersv1.pinbot.ai/v3/'.$api_username.'/messages');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            //'x-ins-auth-key: '.$apikey,
            'apikey: '.$apikey,
            'Content-Type: application/json',
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "{\n    \"messaging_product\": \"whatsapp\",\n    \"status\": \"read\",\n    \"message_id\": \"$message_id\",\n    \"typing_indicator\": {\n        \"type\": \"text\"\n    }\n}");
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

        $response = curl_exec($ch);
        curl_close($ch);
        return $response;        
    }//end if
	
	/*echo "connected...";
	
	try {
		$pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
		$sql = "CALL usp_validateuser('admin','bagnan')";
		$q = $pdo->query($sql);
		$q->setFetchMode(PDO::FETCH_ASSOC);
	} catch (PDOException $e) {
		die("Error occurred:" . $e->getMessage());
	}
		
	while ($r = $q->fetch()): 
		echo $r['SocietyNm'];
	endwhile;*/

	$title = 'Saha Enterprise';
	$logo_text = 'Saha';

    $p_name = 'Saha Enterprise';
	$logo = 'logo.png';//'confirm-logo.jpg';//'logo.png';
	$ico = 'logo.png';//'confirm-logo.jpg';//'favicon.ico';

	$banner_text1 = '';//'Saha Maid Service and Enterprise';
	$banner_text2 = '';//'Manpower Service Provider, Home Help Service Agency in P.s: Bauria; Open 24 X 7';

	//Slider
	$sliders = array();
	$slider = new stdClass();
	$slider->image = 'banner1.jpg';
	$slider->name = $banner_text1;
	$slider->description = $banner_text2;
	array_push($sliders, $slider);
	$slider = new stdClass();
	$slider->image = 'banner2.jpg';
	$slider->name = $banner_text1;
	$slider->description = $banner_text2;
	array_push($sliders, $slider);
	$slider = new stdClass();
	$slider->image = 'banner3.jpg';
	$slider->name = $banner_text1;
	$slider->description = $banner_text2;
	array_push($sliders, $slider);


	//About Us
	$about_us = 'We are providing reliable made and verify all documents properly with local agent . And also our replacement police is too easy and quickly.';

	$about_us_right = 'In the Western world, comparatively few households can afford live-in domestic help employees, in lieu of live-in staff, a maid service is utilized as a periodic cleaner. In developing nations, differences found within income and social status between different socio-economic classes, lesser educated women, with less opportunity are believed to provide a labor source for domestic work.';

	//FAQ
	$faq_sub_text = 'Feel free to ask any questions regarding our services. Here are a few questions and answers provided below, asked by our customers.';
	$questions_answers = array();

	$question_answer = new stdClass();
	$question_answer->q = "Non consectetur a erat nam at lectus urna duis?";
	$question_answer->a = "Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.";
	array_push($questions_answers, $question_answer);

	$question_answer = new stdClass();
	$question_answer->q = "Feugiat scelerisque varius morbi enim nunc?";
	$question_answer->a = "Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.";
	array_push($questions_answers, $question_answer);

	$question_answer = new stdClass();
	$question_answer->q = "Dolor sit amet consectetur adipiscing elit?";
	$question_answer->a = "Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis";
	array_push($questions_answers, $question_answer);

	//Need Services
	$need_service = 'Need Services?';
	$need_service2 = 'Please feel free to send your request we will contact with you within 12 Hours. Just fill up the Quotation form and send it to us.';

	//Contact Us
	$contact_us_text = 'Feel free to contact us. We will be available on your doorstep with a single message. We are ready to serve you.';

	$location = 'NCC park, West Burikhali; opposite of Electric office, P.O: Santosh pur Burikhali, Bauria, Howrah: 711310';
	$contact_email = 'kundansahaenterprise@gmail.com';
	$contact_ph_number = '+91 7003662260';
	
	//Posrfolio
	$portfolio_text = 'We are happy to serve you. We have been working in this fields from a long before. Here are a few portfolios we served to people.';

	//$portfolio_categories = ["cleaning", "coocking", "sister"];
	$portfolio_categories = ["Maid", "HouseKeeping", "ManPower"];

	$portfolios = array();
	$portfolio = new stdClass();
	$portfolio->category = '0';
	$portfolio->image = 'clean2.jpeg';
	$portfolio->name = 'Cleaning';
	$portfolio->description = 'Cleaning description';
	array_push($portfolios, $portfolio);
	$portfolio = new stdClass();
	$portfolio->category = '0';
	$portfolio->image = 'clean3.jpeg';
	$portfolio->name = 'Cleaning';
	$portfolio->description = 'Cleaning description';
	array_push($portfolios, $portfolio);
	$portfolio = new stdClass();
	$portfolio->category = '0';
	$portfolio->image = 'clean4.jpeg';
	$portfolio->name = 'Cleaning';
	$portfolio->description = 'Cleaning description';
	array_push($portfolios, $portfolio);
	
	$portfolio = new stdClass();
	$portfolio->category = '1';
	$portfolio->image = 'coock1.jpeg';
	$portfolio->name = 'Coocking';
	$portfolio->description = 'Coocking description';
	array_push($portfolios, $portfolio);	
	$portfolio = new stdClass();
	$portfolio->category = '1';
	$portfolio->image = 'coock2.jpeg';
	$portfolio->name = 'Coocking';
	$portfolio->description = 'Coocking description';
	array_push($portfolios, $portfolio);	
	$portfolio = new stdClass();
	$portfolio->category = '1';
	$portfolio->image = 'coock3.jpeg';
	$portfolio->name = 'Coocking';
	$portfolio->description = 'Coocking description';
	array_push($portfolios, $portfolio);
	
	$portfolio = new stdClass();
	$portfolio->category = '2';
	$portfolio->image = 'sister2.jpeg';
	$portfolio->name = 'Sister';
	$portfolio->description = 'Sister description';
	array_push($portfolios, $portfolio);	
	$portfolio = new stdClass();
	$portfolio->category = '2';
	$portfolio->image = 'sister3.jpeg';
	$portfolio->name = 'Sister';
	$portfolio->description = 'Sister description';
	array_push($portfolios, $portfolio);	
	$portfolio = new stdClass();
	$portfolio->category = '2';
	$portfolio->image = 'sister4.jpeg';
	$portfolio->name = 'Sister';
	$portfolio->description = 'Sister description';
	array_push($portfolios, $portfolio);
	
	//Customer Review
	$review_text = 'We gain some blessings from our beloved customers. They have written ther satisfactions within a few lines. These Lines are assets for us.';

	$reviews = array();
	$sql1 = "SELECT * FROM cstomer_review";
	$result1 = $mysqli->query($sql1);

	if ($result1->num_rows > 0) {
		while($row1 = $result1->fetch_array()){
			$review_detail1 = $row1['review_detail'];
			$review_detail = json_decode($review_detail1);

			if (!is_object($review_detail)) {
				continue;
			}

			$review = new stdClass();		
			$review->customer_name = isset($review_detail->name) ? $review_detail->name : '';
			$review->from_area = isset($review_detail->address) ? $review_detail->address : '';
			$review->review_desc = isset($review_detail->message) ? $review_detail->message : '';
			array_push($reviews, $review);
		}
	} 

	/*$review = new stdClass();
	$review->customer_name = 'Rahul Kumar Jha';
	$review->from_area = 'Kolkata';
	$review->review_desc = 'So polite behaviour and provide responsible maid as per my requirement with more option. Great service.';
	array_push($reviews, $review);

	$review = new stdClass();
	$review->customer_name = 'Ankit Sahani';
	$review->from_area = 'Kolkata';
	$review->review_desc = 'Happy from the services good and reliable maid provided by the owner';
	array_push($reviews, $review);

	$review = new stdClass();
	$review->customer_name = 'Aman Choudhary';
	$review->from_area = 'Kolkata';
	$review->review_desc = 'Getting good services, reliable and responsible and service on time';
	array_push($reviews, $review);*/

	//Services	
	$services_text = 'We are providing below services.';
	$services = array();
	$sql = "SELECT * FROM service_manager";
	$result = $mysqli->query($sql);

	if ($result->num_rows > 0) {
		while($row = $result->fetch_array()){
			$service_id = $row['service_id'];			
			$name = $row['name'];		
			$description = $row['description'];	
			$services_photo = $row['services_photo'];

			$service = new stdClass();			
			$service->service_id = $service_id;			
			$service->name = $name;
			$service->description = $description;
			$service->services_photo = $services_photo;

			array_push($services, $service);
		}
	} 
	//$mysqli->close();

	/*$services = array();
	$service = new stdClass();
	$service->name = 'All Types of Maid';
	$service->description = 'Basic House Cleaning, Deep/Spring Cleaning, Green Cleaning Services, Ceiling and Wall Cleaning, Curtain Cleaning, Carpet and Upholstery Maid Services, Blind and Chimney Cleaning, Pressure Washing';
	array_push($services, $service);

	$service = new stdClass();
	$service->name = 'House keeping in office & Commercial Place';
	$service->description = 'Housekeeping refers to day-to-day cleanliness, tidiness and good order in all parts of the office. Good housekeeping provides a clean and pleasant working environment. It also helps prevent accidents in the workplace and aids the efficient operation of the office.';
	array_push($services, $service);

	$service = new stdClass();
	$service->name = 'All types of man power supply';
	$service->description = 'We have all types of employess (Skilled, Unskilled & Semiskilled). We supply man power for Driver Services, Contract Labour Supplier Services, Plumbing Contractors, Industrial Manpower Services, Staffing Service, and Labour Consultants.';
	array_push($services, $service);*/

	//Business Partner
	$partner_text = 'We are two business partners are working together since 20 years';

	$partners = array();

	$partner = new stdClass();
	$partner->name = 'Kundan Kumar Saha';
	$partner->designation = 'DIRECTOR';
	$partner->desc_ph = '7003662260';
	$partner->desc_eml = 'KundanSaha58@gmail.com';
	$partner->image = 'kundan.jpg';
	$partner->twitter = '';
	$partner->facebook = '';
	$partner->instagram = '';
	$partner->linkedin = '';
	array_push($partners, $partner);

	/*$partner = new stdClass();
	$partner->name = 'Anupam Ghora';
	$partner->designation = 'DIRECTOR';
	$partner->desc_ph = '8906161591';
	$partner->desc_eml = 'AnupamGhora045@gmail.com';
	$partner->image = 'anupam.jpg';
	$partner->twitter = '';
	$partner->facebook = '';
	$partner->instagram = '';
	$partner->linkedin = '';
	array_push($partners, $partner);*/

	//Social Media
	$socials = [
		"twitter"=>'',
		"facebook"=>'https://www.facebook.com/profile.php?id=100063862040370',
		"instagram"=>'',
		"google_plus"=>'',
		"linkedin"=>'',
	];

	# Workers
	function getSkillList_n($mysqli, $ids){
		$skills_array = array();		
		$query = "SELECT * FROM skills_master WHERE sk_id IN ($ids)";
		$result = $mysqli->query($query);
		if ($result->num_rows > 0) {
			while($row = $result->fetch_array()){
				$sk_id = $row['sk_id'];
				$skill_name = $row['skill_name'];
				if($skill_name != ''){
					$skill_obj = new stdClass();
					$skill_obj->sk_id = $sk_id;
					$skill_obj->skill_name = $skill_name;
					array_push($skills_array, $skill_obj);
				}
			}
		} 

		return $skills_array;
	}//end if
	
	$skills = array();	
	$sql = "SELECT * FROM skills_master ORDER BY skill_name ASC";
	
	$result = $con->query($sql);

	if ($result->num_rows > 0) { 
		while($row = $result->fetch_array()){
			$skill = new stdClass();
			$skill->sk_id = $row['sk_id'];
			$skill->skill_name = $row['skill_name'];
			
			array_push($skills, $skill);
		}
	} 
	
	$workers = array();
	$where_condition1 = 'WHERE user_details.user_id > 0';
	$user_type1 = 5;
	$where_condition1 .= ' AND user_details.user_type = '.$user_type1;

	$p = '';
	if(isset($_GET['p'])){
		$p = $_GET['p'];
	}

	if($p == 'workers'){
		$sql = "SELECT user_details.user_id, user_details.username, user_details.password, user_details.user_type, user_details.added_by, user_details.full_name, user_details.fat_hus_name, user_details.email_id, user_details.phone_number, user_details.alt_phone_number, user_details.m_id, user_details.date_of_birth, user_details.gender, user_details.address, user_details.curr_address, user_details.city_id, user_details.state_id, user_details.country_id, user_details.pincode, user_details.adhar_card, user_details.adhar_card_img, user_details.adhar_card_back_img, user_details.pan_card, user_details.pan_card_img, user_details.voter_id_card, user_details.voter_id_card_img, user_details.voter_id_card_back_img, user_details.user_photo, user_details.wt_id, user_details.work_exp, user_details.earlier_work_city, user_details.last_emplr_name, user_details.sk_id, user_details.nr_id, user_details.l_id, user_details.work_loc, user_details.st_id, user_details.exp_salary, user_details.available_from, user_details.wf_id, user_details.il_id, user_details.pv_id, user_details.ch_id, user_details.emg_cont_person, user_details.relation, user_details.emg_cont_number, user_details.bank_details, user_details.bank_details_img, user_details.highest_edu, user_details.declaration, user_details.lc_id, user_details.wh_id, user_details.religion, user_details.nationality, user_details.family_bg_info, user_details.inserted_by, user_details.updated_by, user_details.insert_date, user_details.update_date, 
		gender_master.gender_name,
		marital_status_master.m_status_name,
		working_hour_master.wh_name,
		states.name AS state_name,
		cities.city AS city_name
		FROM user_details 
		LEFT OUTER JOIN gender_master ON user_details.gender = gender_master.g_id 
		LEFT OUTER JOIN marital_status_master ON user_details.m_id = marital_status_master.m_id 
		LEFT OUTER JOIN working_hour_master ON user_details.wh_id = working_hour_master.wh_id
		LEFT OUTER JOIN states ON user_details.state_id = states.id
		LEFT OUTER JOIN cities ON user_details.city_id = cities.id
		$where_condition1 
		ORDER BY user_details.full_name ASC";
	}else{
		$sql = "SELECT user_details.user_id, user_details.username, user_details.password, user_details.user_type, user_details.added_by, user_details.full_name, user_details.fat_hus_name, user_details.email_id, user_details.phone_number, user_details.alt_phone_number, user_details.m_id, user_details.date_of_birth, user_details.gender, user_details.address, user_details.curr_address, user_details.city_id, user_details.state_id, user_details.country_id, user_details.pincode, user_details.adhar_card, user_details.adhar_card_img, user_details.adhar_card_back_img, user_details.pan_card, user_details.pan_card_img, user_details.voter_id_card, user_details.voter_id_card_img, user_details.voter_id_card_back_img, user_details.user_photo, user_details.wt_id, user_details.work_exp, user_details.earlier_work_city, user_details.last_emplr_name, user_details.sk_id, user_details.nr_id, user_details.l_id, user_details.work_loc, user_details.st_id, user_details.exp_salary, user_details.available_from, user_details.wf_id, user_details.il_id, user_details.pv_id, user_details.ch_id, user_details.emg_cont_person, user_details.relation, user_details.emg_cont_number, user_details.bank_details, user_details.bank_details_img, user_details.highest_edu, user_details.declaration, user_details.lc_id, user_details.wh_id, user_details.religion, user_details.nationality, user_details.family_bg_info, user_details.inserted_by, user_details.updated_by, user_details.insert_date, user_details.update_date, 
		gender_master.gender_name,
		marital_status_master.m_status_name,
		working_hour_master.wh_name,
		states.name AS state_name,
		cities.city AS city_name
		FROM user_details 
		LEFT OUTER JOIN gender_master ON user_details.gender = gender_master.g_id 
		LEFT OUTER JOIN marital_status_master ON user_details.m_id = marital_status_master.m_id 
		LEFT OUTER JOIN working_hour_master ON user_details.wh_id = working_hour_master.wh_id
		LEFT OUTER JOIN states ON user_details.state_id = states.id
		LEFT OUTER JOIN cities ON user_details.city_id = cities.id
		$where_condition1 
		ORDER BY RAND()
		LIMIT 6";
	}
	//echo $sql;

	$result2 = $mysqli->query($sql);
	if ($result->num_rows > 0) { 
		$sl = 1;	
		while($row = $result2->fetch_array()){
			$user_id = $row['user_id'];
			$full_name = $row['full_name'];  
			$state_name = $row['state_name'];
			$city_name = $row['city_name'];
			$user_photo = $row['user_photo']; 
			$user_img = '';
			if($user_photo == ''){
				$user_img = 'no_images.png';
			}else{
				$user_img = $user_photo;
			}  
			
			$sk_id = array();      
			if($row['sk_id'] != ''){
				$sk_id = json_decode($row['sk_id']);
			}

			# Skills  
			$skills_array = array();			 
			if(sizeof($sk_id) > 0){
				$ids = implode(',', $sk_id);
				$skills_array = getSkillList_n($mysqli, $ids); 
			} 
			 

			$worker = new stdClass();
			$worker->user_id = $user_id;
			$worker->full_name = $full_name;
			$worker->state_name = $state_name;
			$worker->city_name = $city_name;
			$worker->user_img = $user_img;
			$worker->skills_array = $skills_array;

			array_push($workers, $worker);
			$sl++;
		}
	}
	

	# Employee	
	$employees = array();

	$user_type_3 = 3;
	$user_type_1 = 1;
	$where_condition_2 = 'WHERE user_details.user_id > 0';
	$where_condition_2 .= ' AND (user_details.user_type = "'.$user_type_3.'" OR user_details.user_type = "'.$user_type_1.'")';
	
	$sql_3 = "SELECT user_details.user_id, user_details.username, user_details.password, user_details.user_type, user_details.added_by, user_details.full_name, user_details.fat_hus_name, user_details.email_id, user_details.phone_number, user_details.alt_phone_number, user_details.m_id, user_details.date_of_birth, user_details.gender, user_details.address, user_details.curr_address, user_details.city_id, user_details.state_id, user_details.country_id, user_details.pincode, user_details.adhar_card, user_details.adhar_card_img, user_details.adhar_card_back_img, user_details.pan_card, user_details.pan_card_img, user_details.voter_id_card, user_details.voter_id_card_img, user_details.voter_id_card_back_img, user_details.user_photo, user_details.wt_id, user_details.work_exp, user_details.earlier_work_city, user_details.last_emplr_name, user_details.sk_id, user_details.nr_id, user_details.l_id, user_details.work_loc, user_details.st_id, user_details.exp_salary, user_details.available_from, user_details.wf_id, user_details.il_id, user_details.pv_id, user_details.ch_id, user_details.emg_cont_person, user_details.relation, user_details.emg_cont_number, user_details.bank_details, user_details.bank_details_img, user_details.highest_edu, user_details.declaration, user_details.lc_id, user_details.wh_id, user_details.religion, user_details.nationality, user_details.family_bg_info, user_details.inserted_by, user_details.updated_by, user_details.insert_date, user_details.update_date, 
	gender_master.gender_name,
	marital_status_master.m_status_name,
	working_hour_master.wh_name,
	states.name AS state_name,
	cities.city AS city_name
	FROM user_details 
	LEFT OUTER JOIN gender_master ON user_details.gender = gender_master.g_id 
	LEFT OUTER JOIN marital_status_master ON user_details.m_id = marital_status_master.m_id 
	LEFT OUTER JOIN working_hour_master ON user_details.wh_id = working_hour_master.wh_id
	LEFT OUTER JOIN states ON user_details.state_id = states.id
	LEFT OUTER JOIN cities ON user_details.city_id = cities.id
	$where_condition_2 
	ORDER BY RAND()
	LIMIT 6";

	$result3 = $mysqli->query($sql_3);
	if ($result3->num_rows > 0) { 
		$sl = 1;	
		while($row = $result3->fetch_array()){
			$user_id = $row['user_id'];
			$full_name = $row['full_name'];  
			$email_id = $row['email_id']; 
			$phone_number = $row['phone_number']; 
			$state_name = $row['state_name'];
			$city_name = $row['city_name'];
			$user_photo = $row['user_photo']; 
			$user_img = '';
			if($user_photo == ''){
				$user_img = 'no_images.png';
			}else{
				$user_img = $user_photo;
			}  
			
			$sk_id = array();      
			if($row['sk_id'] != ''){
				$sk_id = json_decode($row['sk_id']);
			}

			# Skills  
			$skills_array = array();			 
			if(sizeof($sk_id) > 0){
				$ids = implode(',', $sk_id);
				$skills_array = getSkillList_n($mysqli, $ids); 
			} 
			 

			$employee = new stdClass();
			$employee->user_id = $user_id;
			$employee->full_name = $full_name;
			$employee->email_id = $email_id;
			$employee->phone_number = $phone_number;
			$employee->state_name = $state_name;
			$employee->city_name = $city_name;
			$employee->user_img = $user_img;
			$employee->skills_array = $skills_array;

			array_push($employees, $employee);
			$sl++;
		}
	}//end if

		 
?>
