<?php
    # Include Database Connection
    require_once __DIR__ . '/sql_conn.php';
    $message_id = '';    

    $sl_array = ["0️⃣", "1️⃣", "2️⃣", "3️⃣", "4️⃣", "5️⃣", "6️⃣", "7️⃣", "8️⃣", "9️⃣", "🔟", "1️⃣1️⃣", "1️⃣2️⃣", "1️⃣3️⃣", "1️⃣4️⃣", "1️⃣5️⃣", "1️⃣6️⃣", "1️⃣7️⃣", "1️⃣8️⃣", "1️⃣9️⃣", "2️⃣0️⃣", "2️⃣1️⃣", "2️⃣2️⃣", "2️⃣3️⃣", "2️⃣4️⃣", "2️⃣5️⃣", "2️⃣6️⃣", "2️⃣7️⃣", "2️⃣8️⃣", "2️⃣9️⃣", "3️⃣0️⃣"];

    // 2. RECEIVING INBOUND MESSAGES (Executed whenever a user messages your number)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $message_text = '';
        $response_msg = '';
        $whatsapp_response = '';
        $whatsapp_response_n = '';
        $parameters = array(); // For WhatsApp
        $call_api = false;
        $personal_chat = true; // Flag to indicate if it's a personal chat or automatic booking chat

        // Read the raw JSON payload from the incoming request
        $raw_input = file_get_contents('php://input');
        $data = json_decode($raw_input, true);
    
        // Optional: Log the payload for debugging/inspection
        // file_put_contents('webhook_log.txt', $raw_input . PHP_EOL, FILE_APPEND);
    
        // Extract message data safely from Meta's payload structure
        if (isset($data['entry'][0]['changes'][0]['value']['messages'][0])) {
            $message_obj = $data['entry'][0]['changes'][0]['value']['messages'][0];
            $contact_obj = $data['entry'][0]['changes'][0]['value']['contacts'][0];
            
            $from_number = $message_obj['from']; // User's WhatsApp ID/Phone Number
            $to = '+'.$from_number;
            $phone_number = substr((string) $from_number, 2);
            $message_id = $message_obj['id'];   // Unique message ID (use for Idempotency checking)
            $timestamp = $message_obj['timestamp'];
            $type = $message_obj['type'];        // text, image, document, etc.
            $whatsapp_response_n = showTypingIndicator($message_id);
    
            # Handle text messages
            if ($type === 'text') {
                $message_text = $message_obj['text']['body'];
            }
    
            # Handle button messages
            if ($type === 'button') {
                $message_text = $message_obj['button']['payload'];
            }
    
            # Handle interactive messages
            if ($type === 'interactive') {
                if($message_obj['interactive']['type'] == 'list_reply'){
                    $message_text = $message_obj['interactive']['list_reply']['id'];
                }
            } 

            # Initialize Variables
            $id = 0;
            $user_id = 0;
            $full_name = '';
            $email_id = '';
            $context_data = new stdClass();

            # check the number is exists or not
            $find_sql2 = "SELECT * FROM whatsapp_context WHERE phone_number = '" . $from_number . "'";
            $result2 = mysqli_query($con, $find_sql2);

            if(mysqli_num_rows($result2) > 0){
                // Number exists, update context
                $row2 = mysqli_fetch_array($result2);
                $id = $row2['id'];
                $user_id = $row2['user_id'];
                $full_name = $row2['full_name'];
                $temp_data = $row2['temp_data'];
                if($row2['context_data'] != ''){
                    $context_data = json_decode($row2['context_data']);
                }
            }

            
            $find_sql = "SELECT * FROM user_details WHERE phone_number = '" . $phone_number . "'";
            $result = mysqli_query($con, $find_sql);

            if(mysqli_num_rows($result) > 0){
                // Number exists, update context
                $row = mysqli_fetch_array($result);
                $user_id = $row['user_id'];
                $full_name = $row['full_name'];
                $email_id = $row['email_id'];
            }

            if($full_name == ''){
                $full_name = $contact_obj['profile']['name'];                

                # If new then insert the user details in the database
                if($user_id == 0){                    
                    if(filter_var($full_name, FILTER_VALIDATE_EMAIL)){
                        $email_id = $full_name;
                    }else{
                        $username = str_replace(' ', '', strtolower($full_name));
                        $email_id = $username . '@sahaenterprise.in'; // Create a dummy email
                    }
                    $password = bin2hex(random_bytes(4)); // Generate a random password
                    $user_type = '4'; // Set user type as customer

                    $insert_sql = "INSERT INTO user_details (user_type, full_name, email_id, phone_number) VALUES ('" . $user_type . "', '" . $full_name . "', '" . $email_id . "', '" . $phone_number . "')";
                    mysqli_query($con, $insert_sql);
                    $user_id = mysqli_insert_id($con);
                    $context_data->user_id = $user_id;

                    $context_data->available_workers = array();
                    $update_sql = "UPDATE whatsapp_context SET user_id = '" . $user_id . "',  full_name = '" . $full_name . "' WHERE id = '" . $id . "'";
                    mysqli_query($con, $update_sql);
                }
            }//end if
            
            if($id == 0){
                # Create context data for new user
                $context_data->user_id = $user_id;
                $context_data->full_name = $full_name;
                $context_data->phone_number = $phone_number;
                $context_data->email_id = $email_id;
                $context_data->first_message = '';
                $context_data->area_location_id = ''; // Location ID
                $context_data->area_location_name = '';
                $context_data->area_location_page_no = '';
                $context_data->area_location_slno = '';
                $context_data->area_loc_current_page = '1';
                $context_data->area_loc_total_page = '';
                $context_data->building_id = ''; //Building ID
                $context_data->building_name = '';
                $context_data->building_name_page_no = '';
                $context_data->building_slno = ''; 
                $context_data->building_current_page = '1';
                $context_data->building_total_page = '';
                $context_data->service_id = ''; //Service ID
                $context_data->service_name = '';
                $context_data->service_name_page_no = ''; 
                $context_data->service_slno = ''; 
                $context_data->service_current_page = '1';
                $context_data->service_total_page = '';
                $context_data->service_rate_per_hour = '';
                $context_data->booking_date_f = ''; //Booking Date
                $context_data->booking_date_t = '';
                $context_data->from_time = '';
                $context_data->to_time = '';
                $context_data->confirm_time = '';
                $context_data->total_hours = '';
                $context_data->total_amount = '';
                $context_data->bill_type = '1'; // 1=gst 2=nonGST
                $context_data->cgst_percent = '9';
                $context_data->cgst_amount = '';
                $context_data->sgst_percent = '9';
                $context_data->sgst_amount = '';
                $context_data->total_amount_with_tax = '';
                $context_data->amount_paid = '';
                $context_data->worker_id = '';
                $context_data->worker_name = '';
                $context_data->worker_mobile = '';
                $context_data->bill_status = '';
                $context_data->bill_status_name = '';
                $context_data->order_placed_date = '';
                $context_data->order_placed_time = '';
                $context_data->order_channel_name = 'whatsapp';
                $context_data->paid_date = '';
                $context_data->payment_mode = 'RazorPay';
                $context_data->transaction_id = '';
                $context_data->review_comment = '';
                $context_data->rating_number = '';
                $context_data->area_locations = array();
                $context_data->buildings = array();
                $context_data->services = array();
                $context_data->available_workers = array();
                $context_data->proceed_to_pay = '';
                $context_data->booking_id = '';
                $context_data->upi_payment = '';
                $context_data->transaction_reference = '';
                $context_data->wrkr_strt_otp = '';
                $context_data->clint_strt_otp = '';
                $context_data->wrkr_end_otp = '';
                $context_data->clint_end_otp = '';
                $context_data->work_done_requested = '';
                $context_data->work_done_requested_at = '';
                $context_data->work_done_approved = '';
                $context_data->work_done_approved_at = '';
            }//end context if

            # Exit Comment
            $do_exit = false;
            if(strtolower($message_text) == 'exit'){
                $personal_chat = false;
                $do_exit = true;
                $response_msg .= 'Your session has been terminated. Thank you for using our service.';
                $context_data = new stdClass(); // Reset context data 
                
                $update_sql = "DELETE FROM whatsapp_context WHERE phone_number = '" . $from_number . "'";
                mysqli_query($con, $update_sql);

                # WhatsApp
                $template_name = 'exit_message';
                $parameters = array();
                $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
            }//end if

            # Hi Hello Comment
            if(strtolower($message_text) == 'hi' || strtolower($message_text) == 'hello' || strtolower($message_text) == 'hey'){
                $personal_chat = false;
                $do_exit = false;    
                $full_name = $contact_obj['profile']['name'];
                
                # Create context data for new user
                $context_data->user_id = $user_id;
                $context_data->full_name = $full_name;
                $context_data->phone_number = $phone_number;
                $context_data->email_id = $email_id;
                $context_data->first_message = '';
                $context_data->area_location_id = ''; // Location ID
                $context_data->area_location_name = '';
                $context_data->area_location_page_no = '';
                $context_data->area_location_slno = '';
                $context_data->area_loc_current_page = '1';
                $context_data->area_loc_total_page = '';
                $context_data->building_id = ''; //Building ID
                $context_data->building_name = '';
                $context_data->building_name_page_no = '';
                $context_data->building_slno = ''; 
                $context_data->building_current_page = '1';
                $context_data->building_total_page = '';
                $context_data->service_id = ''; //Service ID
                $context_data->service_name = '';
                $context_data->service_name_page_no = ''; 
                $context_data->service_slno = ''; 
                $context_data->service_current_page = '1';
                $context_data->service_total_page = '';
                $context_data->service_rate_per_hour = '';
                $context_data->booking_date_f = ''; //Booking Date
                $context_data->booking_date_t = '';
                $context_data->from_time = '';
                $context_data->to_time = '';
                $context_data->confirm_time = '';
                $context_data->total_hours = '';
                $context_data->total_amount = '';
                $context_data->bill_type = '1'; // 1=gst 2=nonGST
                $context_data->cgst_percent = '9';
                $context_data->cgst_amount = '';
                $context_data->sgst_percent = '9';
                $context_data->sgst_amount = '';
                $context_data->total_amount_with_tax = '';
                $context_data->amount_paid = '';
                $context_data->worker_id = '';
                $context_data->worker_name = '';
                $context_data->worker_mobile = '';
                $context_data->bill_status = '';
                $context_data->bill_status_name = '';
                $context_data->order_placed_date = '';
                $context_data->order_placed_time = '';
                $context_data->order_channel_name = 'whatsapp';
                $context_data->paid_date = '';
                $context_data->payment_mode = 'RazorPay';
                $context_data->transaction_id = '';
                $context_data->review_comment = '';
                $context_data->rating_number = '';
                $context_data->area_locations = array();
                $context_data->buildings = array();
                $context_data->services = array();
                $context_data->available_workers = array();
                $context_data->proceed_to_pay = '';
                $context_data->booking_id = '';
                $context_data->upi_payment = '';
                $context_data->transaction_reference = '';
                $context_data->wrkr_strt_otp = '';
                $context_data->clint_strt_otp = '';
                $context_data->wrkr_end_otp = '';
                $context_data->clint_end_otp = '';
                $context_data->work_done_requested = '';
                $context_data->work_done_requested_at = '';
                $context_data->work_done_approved = '';
                $context_data->work_done_approved_at = '';
            }//end if
            
            if($do_exit == false){
                # Receive Form Input
                $booking_date_invalid = false;
                $from_time_invalid = false;
                $to_time_invalid = false;

                if($context_data->first_message == ''){
                    $personal_chat = false;
                    if(strtolower($message_text) == 'exit'){
                        $response_msg .= 'Your session has been terminated. Thank you for using our service.';
                        $context_data = new stdClass(); // Reset context data
                        $update_sql = "DELETE FROM whatsapp_context WHERE phone_number = '" . $from_number . "'";
                        mysqli_query($con, $update_sql);

                        # WhatsApp
                        $template_name = 'exit_message';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }else{
                        $context_data->first_message = $message_text;
                        if($context_data->full_name == ''){
                            $response_msg .= 'Hi, Welcome to our Saha Enterprise - Quick Service Booking. Please enter your name. Enter \'Exit\' to terminate this session.'. "\n";
                            
                            # WhatsApp
                            $template_name = 'welcome_without_name';
                            $parameters = array();
                            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                        }else{
                            $response_msg .= 'Hi, '.$context_data->full_name.', Welcome to our Saha Enterprise - Quick Service Booking. Enter \'Exit\' to terminate this session.'."\n";

                            # WhatsApp
                            $template_name = 'welcome_with_name';
                            $parameters = array();
                            array_push($parameters, $context_data->full_name);
                            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                        }
                    }
                }else if($context_data->full_name == ''){
                    $personal_chat = false;
                    $context_data->full_name = $message_text;

                    # If new then insert the user details in the database
                    if($user_id == 0){
                        $full_name = $context_data->full_name;
                        if(filter_var($full_name, FILTER_VALIDATE_EMAIL)){
                            $email_id = $full_name;
                        }else{
                            $username = str_replace(' ', '', strtolower($full_name));
                            $email_id = $username . '@sahaenterprise.in'; // Create a dummy email
                        }
                        $password = bin2hex(random_bytes(4)); // Generate a random password
                        $user_type = '4'; // Set user type as customer
                        $phone_number = substr((string)$context_data->phone_number, 2);

                        $insert_sql = "INSERT INTO user_details (user_type, full_name, email_id, phone_number) VALUES ('" . $user_type . "', '" . $full_name . "', '" . $email_id . "', '" . $phone_number . "')";
                        mysqli_query($con, $insert_sql);
                        $user_id = mysqli_insert_id($con);
                        $context_data->user_id = $user_id;

                        $context_data->available_workers = array();
                        $update_sql = "UPDATE whatsapp_context SET user_id = '" . $user_id . "',  full_name = '" . $full_name . "' WHERE id = '" . $id . "'";
                        mysqli_query($con, $update_sql);

                        $response_msg .= 'Thank you, ' . $context_data->full_name . '. Your details have been saved.';
                    }
                }else if($context_data->area_location_id == ''){
                    if(!is_numeric($message_text)){
                        # View More Location Option
                        if($message_text == 'more'){
                            $personal_chat = false;
                            $context_data->area_location_id = '';
                            $context_data->area_location_name = '';
                            $response_msg .= 'View more location';
                        }

                        # Customer Support Option
                        if($message_text == 'support'){
                            $personal_chat = false;                            

                            # WhatsApp
                            $template_name = 'thank_you_for_contacting_us';
                            $parameters = array();
                            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                            
                            # Save Quote Request in Database
                            $quote_details = new stdClass();
                            $quote_details->name = $context_data->full_name;
                            $quote_details->phone_number = $context_data->phone_number;
                            $quote_details->email = $context_data->email_id;
                            $quote_details->address = '';
                            $quote_details->required_skills = 'Quick Service Booking Support';
                            $quote_details->required_hourse = '';
                            $quote_details->message = 'Customer Support Request from WhatsApp Chatbot. Please contact the customer for assistance. Location Not Found';
                            $quote_details_en = json_encode($quote_details);

                            $sql = "INSERT INTO quote_request (quote_details) VALUES ('" .$quote_details_en. "')";                            
                            $result2 = mysqli_query($con, $sql); 
                            exit();
                        }//end if
                    }else{
                        $personal_chat = false;
                        $selected_area_location = '';

                        $sql_area_search = "SELECT * FROM service_area WHERE sa_id = '" .$message_text. "' ";
                        $result_area_search = mysqli_query($con, $sql_area_search);
                        if(mysqli_num_rows($result_area_search) > 0){
                            $row_area_search = mysqli_fetch_array($result_area_search);
                            $sa_id = $row_area_search['sa_id'];
                            $area_location = $row_area_search['area_location'];
                            $pincode = $row_area_search['pincode'];
                            $street_name = $row_area_search['street_name'];
                            $landmark = $row_area_search['landmark']; 

                            $context_data->area_location_id = $message_text;
                            $selected_area_location = 'Location: '.$area_location.', Pincode: '.$pincode.', Street: '.$street_name.', Landmark: '.$landmark;
                            $context_data->area_location_name = $selected_area_location;

                            
                            $response_msg .= 'Your selected area location has been successfully set to: ' . $selected_area_location . '.';
                        }//end if
                    }//end if 
                }else if($context_data->building_id == ''){
                    if(!is_numeric($message_text)){
                        # View More Building Option
                        if($message_text == 'more'){
                            $personal_chat = false;
                            $context_data->building_id = '';
                            $context_data->building_name = '';
                            $response_msg .= 'View More Building';
                        }

                        # Customer Support Option
                        if($message_text == 'support'){
                            $personal_chat = false;                            

                            # WhatsApp
                            $template_name = 'thank_you_for_contacting_us';
                            $parameters = array();
                            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                            
                            # Save Quote Request in Database
                            $quote_details = new stdClass();
                            $quote_details->name = $context_data->full_name;
                            $quote_details->phone_number = $context_data->phone_number;
                            $quote_details->email = $context_data->email_id;
                            $quote_details->address = '';
                            $quote_details->required_skills = 'Quick Service Booking Support';
                            $quote_details->required_hourse = '';
                            $quote_details->message = 'Customer Support Request from WhatsApp Chatbot. Please contact the customer for assistance. Building Not Found.';
                            $quote_details_en = json_encode($quote_details);

                            $sql = "INSERT INTO quote_request (quote_details) VALUES ('" .$quote_details_en. "')";                            
                            $result2 = mysqli_query($con, $sql); 
                            exit();
                        }//end if
                    }else{
                        $personal_chat = false;

                        $sql_area_search = "SELECT * FROM service_area WHERE sa_id = '" .$message_text. "' ";
                        $result_area_search = mysqli_query($con, $sql_area_search);
                        if(mysqli_num_rows($result_area_search) > 0){
                            $row_area_search = mysqli_fetch_array($result_area_search);
                            $building_name = $row_area_search['building_name']; 

                            $context_data->building_id = $message_text; 
                            $context_data->building_name = $building_name;

                            $response_msg .= 'Your selected building has been successfully set to: ' . $building_name . '.';
                        }//end if
                    }//end if 
                }else if($context_data->service_id == ''){
                    if(!is_numeric($message_text)){
                        if($message_text == 'more'){
                            $personal_chat = false;
                            $context_data->service_id = '';
                            $context_data->service_name = '';
                            $response_msg .= 'View More Service';
                        }

                        # Customer Support Option
                        if($message_text == 'support'){
                            $personal_chat = false;                            

                            # WhatsApp
                            $template_name = 'thank_you_for_contacting_us';
                            $parameters = array();
                            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                            
                            # Save Quote Request in Database
                            $quote_details = new stdClass();
                            $quote_details->name = $context_data->full_name;
                            $quote_details->phone_number = $context_data->phone_number;
                            $quote_details->email = $context_data->email_id;
                            $quote_details->address = '';
                            $quote_details->required_skills = 'Quick Service Booking Support';
                            $quote_details->required_hourse = '';
                            $quote_details->message = 'Customer Support Request from WhatsApp Chatbot. Please contact the customer for assistance. Service Not Found.';
                            $quote_details_en = json_encode($quote_details);

                            $sql = "INSERT INTO quote_request (quote_details) VALUES ('" .$quote_details_en. "')";                            
                            $result2 = mysqli_query($con, $sql); 
                            exit();
                        }//end if
                    }else{
                        $personal_chat = false;
                        $rate_first = '';
                        $rate_normal = '';  
                        $service_name = '';

                        $area_location_id = $context_data->area_location_id;
                        $building_id = $context_data->building_id;
                        
                        $sql = "SELECT service_rate_chart.src_id, service_rate_chart.qs_id, service_rate_chart.qs_id, service_rate_chart.sa_id, service_rate_chart.sa_id_child, service_rate_chart.rate_first, service_rate_chart.rate_normal, quick_services.service_name, quick_services.svc_included, quick_services.svc_not_included FROM service_rate_chart JOIN quick_services ON service_rate_chart.qs_id = quick_services.qs_id WHERE service_rate_chart.sa_id = '" . $area_location_id . "' AND service_rate_chart.sa_id_child = '" . $building_id . "' AND service_rate_chart.src_id = '" .$message_text. "' ";
                        $result = $con->query($sql);

                        if ($result->num_rows > 0) {
                            $row = $result->fetch_array();
                            $src_id = $row['src_id'];   
                            $qs_id = $row['qs_id'];   
                            $service_name = $row['service_name'];   
                            $rate_first = $row['rate_first'];   
                            $rate_normal = $row['rate_normal'];

                            $context_data->service_id = $qs_id;
                            $context_data->service_name = $service_name; 
                            
                        }//end if
                        $response_msg .= 'Service has been set to: ' . $service_name . '.';
                        
                        #check first time or not
                        $first_order = true;
                        $select_sql = "SELECT * FROM schedule_log WHERE client_mobile = '" .$phone_number. "' ";
                        $result2 = mysqli_query($con, $select_sql);
                        if(mysqli_num_rows($result2) > 0){ 
                            $first_order = false;
                        }

                        if($first_order == true){
                            $context_data->service_rate_per_hour = $rate_first;
                        }else{
                            $context_data->service_rate_per_hour = $rate_normal;
                        }
                        
                    }//end if

                }else if($context_data->booking_date_f == ''){
                    $booking_date_input = trim($message_text);
                    if(preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $booking_date_input) === 1){
                        $date_parts = explode('/', $booking_date_input);
                        if(checkdate((int)$date_parts[1], (int)$date_parts[0], (int)$date_parts[2])){
                            $context_data->booking_date_f = $booking_date_input;
                            $context_data->booking_date_t = $booking_date_input;
                            $personal_chat = false;
                        }else{
                            $booking_date_invalid = true;
                        }
                    }else{
                        $booking_date_invalid = $booking_date_input != '';
                    }
                }else if($context_data->from_time == ''){
                    $from_time_input = trim($message_text);
                    if(preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $from_time_input) === 1){
                        $context_data->from_time = $from_time_input;
                        $personal_chat = false;
                    }else{
                        $from_time_invalid = $from_time_input != '';
                    }
                }else if($context_data->booking_date_t == ''){
                    $booking_date_input = trim($message_text);
                    if(preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $booking_date_input) === 1){
                        $date_parts = explode('/', $booking_date_input);
                        if(checkdate((int)$date_parts[1], (int)$date_parts[0], (int)$date_parts[2])){
                            $context_data->booking_date_t = $booking_date_input;
                            $personal_chat = false;
                        }else{
                            $booking_date_invalid = true;
                        }
                    }else{
                        $booking_date_invalid = $booking_date_input != '';
                    }
                }else if($context_data->to_time == ''){
                    $to_time_input = trim($message_text);
                    if(preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $to_time_input) === 1){
                        $context_data->to_time = $to_time_input;
                        $personal_chat = false;
                    }else{
                        $to_time_invalid = $to_time_input != '';
                    }
                }else if($context_data->confirm_time == ''){
                    if($message_text == 'Proceed'){  
                        $personal_chat = false;
                        $context_data->confirm_time = $message_text;
                        /*$from_date = date('Y-m-d', strtotime(str_replace('/', '-', $context_data->booking_date_f)));
                        $to_date = date('Y-m-d', strtotime(str_replace('/', '-', $context_data->booking_date_t)));*/
                        
                        $from_date = $context_data->booking_date_f;
                        $to_date = $context_data->booking_date_t;

                        $from_time = $context_data->from_time;
                        $to_time = $context_data->to_time;
                        $from_time = substr($context_data->from_time, 0, 5);
                        $to_time = substr($context_data->to_time, 0, 5);
		                $day_name_entered = '';
		
                        $area_location_id = $context_data->area_location_id;
                        $building_id = $context_data->building_id;
                        $service_id = $context_data->service_id;

                        $available_workers = array();
                        $filtered_workers = array();

                        # Get day name
                        $day_name_entered = date('l', strtotime($from_date));

                        $sql = "SELECT worker_schedule_laps.from_time, worker_schedule_laps.to_time,
                        user_details.user_id, user_details.full_name, user_details.phone_number
                        FROM worker_schedule_laps 
                        LEFT OUTER JOIN user_details ON worker_schedule_laps.user_id = user_details.user_id
                        WHERE worker_schedule_laps.qs_id = '" . $service_id . "' AND worker_schedule_laps.sa_id = '".$area_location_id."' AND worker_schedule_laps.sa_id_child = '".$building_id."' AND worker_schedule_laps.day_name = '".$day_name_entered."' AND worker_schedule_laps.day_name_status = '1' ";

                        //file_put_contents('webhook_log.txt', $sql . PHP_EOL, FILE_APPEND);

                        $result = $con->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_array()){
                                $data_obj = new stdClass();
                                $data_obj->from_time = $row['from_time'];
                                $data_obj->to_time = $row['to_time'];
                                $data_obj->user_id = $row['user_id'];
                                $data_obj->full_name = $row['full_name']; 
                                $data_obj->phone_number = $row['phone_number']; 

                                $from_add = substr($row['from_time'], 0, 5);
                                $to_add = substr($row['to_time'], 0, 5);
                                if($from_time >= $from_add && $to_time <= $to_add){
                                    array_push($available_workers, $data_obj);
                                }
                            }
                        }//end if
                        
                        
                        if(sizeof($available_workers) > 0){
                            for($i = 0; $i < sizeof($available_workers); $i++){
                                $is_busy = false;
                                $worker_id = $available_workers[$i]->user_id;
                                $sql1 = "SELECT * FROM schedule_log WHERE worker_id = '" .$worker_id. "' AND booking_date_f = '" .$from_date. "'";
                                $result1 = $con->query($sql1);
                                if ($result1->num_rows > 0) {
                                    $status = true;
                                    while($row1 = $result1->fetch_array()){
                                        $booking_from_time = substr($row1['from_time'], 0, 5);
                                        $booking_to_time = substr($row1['to_time'], 0, 5);
                                        $booking_bill_status = $row1['bill_status'];

                                        if($from_time < $booking_to_time && $to_time > $booking_from_time){
                                            if($booking_bill_status == '1' || $booking_bill_status == '2' || $booking_bill_status == '7' || $booking_bill_status == '9'){
                                                $is_busy = true;
                                            }//END IF
                                        }//end if
                                    }//end while
                                }//end if

                                if(!$is_busy){
                                    array_push($filtered_workers, $available_workers[$i]);
                                }//end if
                            }//end for
                        }//end if 0


                        if(sizeof($filtered_workers) > 0){
                            $context_data->available_workers = $filtered_workers;
                            $worker = $filtered_workers[0];
                            $context_data->worker_id = $worker->user_id;
                            $context_data->worker_name = $worker->full_name;
                            $context_data->worker_mobile = $worker->phone_number;
                            $response_msg .= 'Worker assigned: ' . $worker->full_name . '. Mobile: ' . $worker->phone_number. "\n";
                        }else{
                            $context_data->confirm_time = '';
                            $context_data->booking_date_f = '';
                            $context_data->booking_date_t = '';
                            $context_data->from_time = '';
                            $context_data->to_time = '';

                            $context_data->available_workers = array();
                            $response_msg .= 'No available workers for the selected time slot. Please try a different time.'; 
                    
                            # WhatsApp
                            $template_name = 'no_available_workers';
                            $parameters = array();
                            $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);                           		
                        }  //end if 1 

                        ## Calculate total hour
                        $from_datetime = strtotime($from_date . ' ' . $from_time);
                        $to_datetime = strtotime($to_date . ' ' . $to_time);
                        $total_hours = round(($to_datetime - $from_datetime) / 3600, 2);
                        $context_data->total_hours = $total_hours;

                        ## Tax Calculation GST mandatory
                        $bill_type = $context_data->bill_type;
                        $cgst_percent = $context_data->cgst_percent;
                        $sgst_percent = $context_data->sgst_percent;
                        $cgst_amount = 0;
                        $sgst_amount = 0;
                        $service_rate_per_hour = $context_data->service_rate_per_hour;

                        # GST Calculation
                        $cgst_amount = ($total_hours * $service_rate_per_hour) * ($cgst_percent / 100);
                        $sgst_amount = ($total_hours * $service_rate_per_hour) * ($sgst_percent / 100);
                        $context_data->cgst_amount = $cgst_amount;
                        $context_data->sgst_amount = $sgst_amount;

                        $total_amount = ($total_hours * $service_rate_per_hour);
                        $total_amount_with_tax = $total_amount + $cgst_amount + $sgst_amount;

                        $context_data->total_amount = $total_amount;
                        $context_data->total_amount_with_tax = $total_amount_with_tax;

                    }else if($message_text == 'Re-enter'){
                        $context_data->booking_date_f = '';
                        $context_data->from_time = '';
                        $context_data->booking_date_t = '';
                        $context_data->to_time = '';
                    }else{
                        $response_msg .= 'Invalid input. Please enter 1 to proceed or 0 to re-enter the start and end date/time.';
                        
                        # WhatsApp
                        $template_name = 'reenter_date_time';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);  
                    }
                }else if($context_data->proceed_to_pay == ''){
                    if($message_text == "Cancel"){
                        $personal_chat = false;
                        $context_data->proceed_to_pay = $message_text;
                        $context_data_json = json_encode($context_data);
                        $update_sql_002 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "', read_unread = '0' WHERE id = '" . $id . "'";
                        mysqli_query($con, $update_sql_002);

                        # WhatsApp
                        $template_name = 'thank_you_for_contacting_us';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                        
                        # Save Quote Request in Database
                        $quote_details = new stdClass();
                        $quote_details->name = $context_data->full_name;
                        $quote_details->phone_number = $context_data->phone_number;
                        $quote_details->email = $context_data->email_id;
                        $quote_details->address = '';
                        $quote_details->required_skills = 'Quick Service Booking Support';
                        $quote_details->required_hourse = '';
                        $quote_details->message = 'Customer Support Request from WhatsApp Chatbot. Before Payment Cancelled by customer.';
                        $quote_details_en = json_encode($quote_details);

                        $sql = "INSERT INTO quote_request (quote_details) VALUES ('" .$quote_details_en. "')";                            
                        $result2 = mysqli_query($con, $sql); 
                        exit();
                    }

                    if($message_text == '1'){
                        $personal_chat = false;
                        $context_data->proceed_to_pay = $message_text;
                    }
                }else if($context_data->transaction_reference != '' && $context_data->clint_strt_otp == ''){
                    if($message_text == "Cancel"){
                        $personal_chat = false;
                        $context_data->clint_strt_otp = $message_text;
                        $context_data_json = json_encode($context_data);
                        $update_sql_002 = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "', read_unread = '0' WHERE id = '" . $id . "'";
                        mysqli_query($con, $update_sql_002);

                        # WhatsApp
                        $template_name = 'thank_you_for_contacting_us';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                        
                        # Save Quote Request in Database
                        $quote_details = new stdClass();
                        $quote_details->name = $context_data->full_name;
                        $quote_details->phone_number = $context_data->phone_number;
                        $quote_details->email = $context_data->email_id;
                        $quote_details->address = '';
                        $quote_details->required_skills = 'Quick Service Booking Support';
                        $quote_details->required_hourse = '';
                        $quote_details->message = 'Customer Support Request from WhatsApp Chatbot. After Payment Cancelled by customer.';
                        $quote_details_en = json_encode($quote_details);

                        $sql = "INSERT INTO quote_request (quote_details) VALUES ('" .$quote_details_en. "')";                            
                        $result2 = mysqli_query($con, $sql); 
                        exit();
                    }

                    $wrkr_strt_otp = $context_data->wrkr_strt_otp;
                    if(strtolower($message_text) == strtolower($wrkr_strt_otp)){
                        $personal_chat = false;
                        $context_data->clint_strt_otp = $message_text; 
                        
                        $response_msg .= '✅ *Work Start Verified Successfully!* Your six-digit verification code has been verified successfully. The assigned worker is now authorized to start the work. Thank you for your cooperation! 🙏';
                        
                        # WhatsApp
                        $template_name = 'work_start_verified_success';
                        $parameters = array();
                        // $param1 = (string) $total_amount_with_tax; 
                        // array_push($parameters, $param1); 
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);

                        # Send a Work Done Request Message to assigned Worker from here
                        $response_msg .= 'Have you completed the assigned work? Click Work Done to notify the client and request work completion confirmation.';
                        $worker_name = $context_data->worker_name;
                        $worker_mobile = $context_data->worker_mobile;
                        //$worker_mobile = '8420359853'; // For testing purpose
                        $to = '+91'.$worker_mobile;
                        # Text message
                        $template_name = 'work_done_request_btn'; 
                        
                        # Button Message
                        # work done request page link: assets/php/work_done.php?reference=
                        $transaction_reference = $context_data->transaction_reference;
                        $whatsapp_response = sendWhatsAppButtonParameter($to, $template_name, $transaction_reference);

                        # Update order status
                        $bill_status = '9';
                        $bill_status_name = 'Work Start Verified';
                        $transaction_id = $context_data->transaction_id;
                        $sql12 = "UPDATE schedule_log SET bill_status = '" .$bill_status. "', bill_status_name = '" .$bill_status_name. "' WHERE transaction_id = '" .$transaction_id. "' ";
                        $result = $con->query($sql12);

                    }
                }else if($context_data->transaction_reference != '' && $context_data->clint_strt_otp != 'Cancel' && $context_data->work_done_requested != '' && $context_data->work_done_approved == ''){ 
                    # it will be finalize by button click response.
                    if($message_text == 'Completed'){
                        $personal_chat = false;
                        $context_data->work_done_approved = $message_text;
                        $context_data->work_done_approved_at = date('Y-m-d H:i:s');
                        $transaction_reference = $context_data->transaction_reference;
                        
                        $bill_status = '10';
                        $bill_status_name = 'Work done approved';
                        $work_done_approved = 1;
                        $work_done_approved_at = date('Y-m-d H:i:s');
                        $update_sql_10 = "UPDATE schedule_log SET bill_status = '" .$bill_status."', bill_status_name = '" .$bill_status_name."', work_done_approved = '" .$work_done_approved."', work_done_approved_at = '" .$work_done_approved_at. "' WHERE transaction_id = '" .$transaction_reference. "' ";
                        mysqli_query($con, $update_sql_10);
                    }//end if

                    
                    if($message_text == 'Not Completed'){
                        $personal_chat = false;
                        $context_data->work_done_approved = $message_text;
                        $context_data->work_done_approved_at = date('Y-m-d H:i:s');
                        $transaction_reference = $context_data->transaction_reference;
                        
                        $bill_status = '6';
                        $bill_status_name = 'Incomplete Service';
                        $work_done_approved = 1;
                        $work_done_approved_at = date('Y-m-d H:i:s');
                        $update_sql_19 = "UPDATE schedule_log SET bill_status = '" .$bill_status."', bill_status_name = '" .$bill_status_name."', work_done_approved = '" .$work_done_approved."', work_done_approved_at = '" .$work_done_approved_at. "' WHERE transaction_id = '" .$transaction_reference. "' ";
                        mysqli_query($con, $update_sql_19);
                    }
                }else if($context_data->work_done_approved == 'Completed' && $context_data->review_comment == ''){ 
                    $personal_chat = false;
                    $context_data->review_comment = $message_text;
                    # Update DB
                    $transaction_id = $context_data->transaction_id;
                    $sql_review_comm = "UPDATE schedule_log SET review_comment = '" .$message_text. "' WHERE transaction_id = '" .$transaction_id. "' ";
                    $result = $con->query($sql_review_comm);
                }else if($context_data->work_done_approved == 'Completed' && $context_data->rating_number == ''){ 
                    if($message_text == 'Excellent' || $message_text == 'Great' || $message_text == 'Good' || $message_text == 'Average' || $message_text == 'Unsatisfactory'){
                        $personal_chat = false;
                        $rating_number = '';
                        if($message_text == 'Excellent'){
                            $rating_number = '5';
                        }else if($message_text == 'Great'){
                            $rating_number = '4';
                        }else if($message_text == 'Good'){
                            $rating_number = '3';
                        }else if($message_text == 'Average'){
                            $rating_number = '2';
                        }else if($message_text == 'Unsatisfactory'){
                            $rating_number = '1';
                        }
                        $context_data->rating_number = $rating_number;
                        # Update DB
                        $transaction_id = $context_data->transaction_id;
                        $sql_review_rating = "UPDATE schedule_log SET rating_number = '" .$rating_number. "' WHERE transaction_id = '" .$transaction_id. "' ";
                        $result = $con->query($sql_review_rating);

                        $response_msg .= "Thank you for taking the time to share your valuable feedback and rate our service. We truly appreciate your trust and support. Your feedback motivates us to continuously improve our services and provide you with an even better experience. We look forward to serving you again!";
                        # WhatsApp
                        $template_name = 'thanks_for_review_rating';
                        $parameters = array();
                        //$param1 = ''; 
                        //array_push($parameters, $param1); 
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }
                }else{}

                ## Check Form Validation and show message
                if($context_data->full_name == ''){
                    $response_msg .= 'Please enter your name';

                    # WhatsApp
                    $template_name = 'enter_name';
                    $parameters = array();
                    $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                }else if($context_data->area_location_id == ''){
                    $whatsapp_response_n = showTypingIndicator($message_id);

                    # Fetch area location name from database                    
                    $header_text = 'Choose Location';
                    $body_text = 'We provide our services in the following locations.';
                    $footer_text = 'Please select an option to proceed.';
                    $button_text = 'Select Location';
                    $section_title = 'Service Locations:';
                    $section_rows = array(); 
                    $area_loc_current_page = $context_data->area_loc_current_page;
                    $limit = 8;
                    $total_records = 0;
                    $area_loc_total_page = 0;
                    $offset = ($area_loc_current_page - 1) * $limit;
                    
                    $sql_area_all = "SELECT * FROM service_area WHERE parent_sa_id = '0' AND sa_status = '1'";
                    $result_area_all = mysqli_query($con, $sql_area_all);
                    if(mysqli_num_rows($result_area_all) > 0){
                        $total_records = mysqli_num_rows($result_area_all);
                        $area_loc_total_page = ceil($total_records / $limit);
                        $context_data->area_loc_total_page = $area_loc_total_page;
                    }//end total record
                    

                    $sql_area = "SELECT * FROM service_area WHERE parent_sa_id = '0' AND sa_status = '1' LIMIT $limit OFFSET $offset";
                    $result_area = mysqli_query($con, $sql_area);
                    if(mysqli_num_rows($result_area) > 0){
                        $response_msg .= 'Our service is available in the following areas: '. "\n";
                        $sl = 1;

                        while($row_area = mysqli_fetch_array($result_area)){
                            $sa_id = $row_area['sa_id'];
                            $area_location = $row_area['area_location'];
                            $pincode = $row_area['pincode'];
                            $street_name = $row_area['street_name'];
                            $landmark = $row_area['landmark'];    

                            # 1st part is working for WhatsApp List Message
                            $section_row = new stdClass();
                            $section_row->id = $sa_id;
                            $section_row->title = mb_substr((string) $area_location, 0, 24, 'UTF-8');
                            $description = "Pin: ".$pincode . ", Street:" . $street_name . ", Landmark: " . $landmark;
                            $section_row->description = mb_substr($description, 0, 72, 'UTF-8');
                            array_push($section_rows, $section_row);

                            # 2nd part is for postman testing
                            $response_msg .= $sl_array[$sl] . ' ' . $area_location . '(Pin: ' . $pincode . '), Landmark: '.$landmark. "\n";
                            $sl++;
                        }//end while

                        # Customer Support Option                              
                        $section_row = new stdClass();
                        $section_row->id = 'support';
                        $section_row->title = 'Customer Support.';
                        $section_row->description = 'If your location not listed, select Customer Support. Team will call U';
                        array_push($section_rows, $section_row);


                        # Add View more option
                        if($area_loc_current_page < $area_loc_total_page){                                
                            $section_row = new stdClass();
                            $section_row->id = 'more';
                            $section_row->title = 'View More Location';
                            $section_row->description = 'You can check more locations by clicking this option.';
                            array_push($section_rows, $section_row);

                            # increase current page number
                            $context_data->area_loc_current_page = $area_loc_current_page + 1;
                        }//end if

                        // Remove the trailing comma and space
                        $response_msg = rtrim($response_msg, ', ');
                        # WhatsApp
                        $whatsapp_response = sendOptionListMessage($to, $header_text, $body_text, $footer_text, $button_text, $section_title, $section_rows);
                    }//end if

                    $response_msg .= 'Please enter serial number of your area location from the above list.';

                }else if($context_data->building_id == ''){
                    # Fetch Building name from database based on location
                    $area_location_id = $context_data->area_location_id;
                    $building_current_page = $context_data->building_current_page;
                    
                    $limit = 8;
                    $total_records = 0;
                    $building_total_page = 0;
                    $offset = ($building_current_page - 1) * $limit;
                    
                    $sql_build_all = "SELECT * FROM service_area WHERE parent_sa_id = '" . $area_location_id . "' AND sa_status = '1'";
                    $result_build_all = mysqli_query($con, $sql_build_all);
                    if(mysqli_num_rows($result_build_all) > 0){
                        $total_records = mysqli_num_rows($result_build_all);
                        $building_total_page = ceil($total_records / $limit);
                        $context_data->building_total_page = $building_total_page;
                    }//end total record
                                       
                    $header_text = 'Choose Building';
                    $body_text = 'We provide our services in the following Buildings.';
                    $footer_text = 'Please select an option to proceed.';
                    $button_text = 'Select Building';
                    $section_title = 'Service Building:';
                    $section_rows = array();

                    $sql_area = "SELECT * FROM service_area WHERE parent_sa_id = '" . $area_location_id . "' AND sa_status = '1' LIMIT $limit OFFSET $offset";
                    $result_area = mysqli_query($con, $sql_area);
                    if(mysqli_num_rows($result_area) > 0){
                        $sl = 1;
                        while($row_area = mysqli_fetch_array($result_area)){
                            $sa_id = $row_area['sa_id'];
                            $building_name = $row_area['building_name'];

                            # 1st part is working for WhatsApp List Message
                            $section_row = new stdClass();
                            $section_row->id = $sa_id;
                            $section_row->title = mb_substr((string) $building_name, 0, 24, 'UTF-8');
                            array_push($section_rows, $section_row);

                            # 2nd part is for postman testing
                            $response_msg .= $sl_array[$sl] . ' ' . $building_name . ''. "\n";
                            $sl++; 
                        }//end while                                  

                        # Customer Support Option                              
                        $section_row = new stdClass();
                        $section_row->id = 'support';
                        $section_row->title = 'Customer Support.';
                        $section_row->description = 'If your building not listed, select Customer Support. Team will call U';
                        array_push($section_rows, $section_row);          

                        # View More Option
                        if($building_current_page < $building_total_page){                                
                            $section_row = new stdClass();
                            $section_row->id = 'more';
                            $section_row->title = 'View More Building';
                            $section_row->description = 'You can check more buildings by clicking this option.';
                            array_push($section_rows, $section_row);

                            # increase current page number
                            $context_data->building_current_page = $building_current_page + 1;
                        }//end if
                        
                        // Remove the trailing comma and space
                        $response_msg = rtrim($response_msg, ', ');
                        $response_msg .= 'Please enter serial number of your building from the above list.';

                        # WhatsApp
                        $whatsapp_response = sendOptionListMessage($to, $header_text, $body_text, $footer_text, $button_text, $section_title, $section_rows);

                    }//end if
                }else if($context_data->service_id == ''){
                    # fetch Service name from database based on location and building
                    $area_location_id = $context_data->area_location_id;
                    $building_id = $context_data->building_id;
                    $service_current_page = $context_data->service_current_page;
                    
                    $limit = 8;
                    $total_records = 0;
                    $service_total_page = 0;
                    $offset = ($service_current_page - 1) * $limit;
                    
                    $sql_service_all = "SELECT service_rate_chart.src_id, service_rate_chart.qs_id, service_rate_chart.qs_id, service_rate_chart.sa_id, service_rate_chart.sa_id_child, service_rate_chart.rate_first, service_rate_chart.rate_normal, quick_services.service_name, quick_services.svc_included, quick_services.svc_not_included FROM service_rate_chart JOIN quick_services ON service_rate_chart.qs_id = quick_services.qs_id WHERE service_rate_chart.sa_id = '" . $area_location_id . "' AND service_rate_chart.sa_id_child = '" . $building_id . "' AND quick_services.svc_status = '1' ";
                    $result_service_all = mysqli_query($con, $sql_service_all);
                    if(mysqli_num_rows($result_service_all) > 0){
                        $total_records = mysqli_num_rows($result_service_all);
                        $service_total_page = ceil($total_records / $limit);
                        $context_data->service_total_page = $service_total_page;
                    }//end total record
                                       
                    $header_text = 'Choose Service';
                    $body_text = 'Kindly select the service you would like to avail from the options listed below.';
                    $footer_text = 'Please select an option to proceed.';
                    $button_text = 'Select Service';
                    $section_title = 'Services:';
                    $section_rows = array(); 
                    
                    //if(sizeof($services) == 0){
                    $sql = "SELECT service_rate_chart.src_id, service_rate_chart.qs_id, service_rate_chart.qs_id, service_rate_chart.sa_id, service_rate_chart.sa_id_child, service_rate_chart.rate_first, service_rate_chart.rate_normal, quick_services.service_name, quick_services.svc_included, quick_services.svc_not_included FROM service_rate_chart JOIN quick_services ON service_rate_chart.qs_id = quick_services.qs_id WHERE service_rate_chart.sa_id = '" . $area_location_id . "' AND service_rate_chart.sa_id_child = '" . $building_id . "' AND quick_services.svc_status = '1' LIMIT $limit OFFSET $offset";
                    $result = $con->query($sql);

                    if ($result->num_rows > 0) {
                        $status = true; 
                        $sl = 1;
                        while($row = $result->fetch_array()){
                            $src_id = $row['src_id'];   
                            $service_name = $row['service_name'];  

                            # 1st part is working for WhatsApp List Message
                            $section_row = new stdClass();
                            $section_row->id = $src_id;
                            $section_row->title = mb_substr((string) $service_name, 0, 24, 'UTF-8');
                            array_push($section_rows, $section_row);

                            # 2nd part for postman testing
                            $response_msg .= $sl_array[$sl] . ' ' . $service_name . ''. "\n"; 
                            $sl++;
                        }                                 

                        # Customer Support Option                              
                        $section_row = new stdClass();
                        $section_row->id = 'support';
                        $section_row->title = 'Customer Support.';
                        $section_row->description = 'If your service not listed, select Customer Support. Team will call U';
                        array_push($section_rows, $section_row);          

                        # View More Option
                        if($service_current_page < $service_total_page){                                
                            $section_row = new stdClass();
                            $section_row->id = 'more';
                            $section_row->title = 'View More Service';
                            $section_row->description = 'You can check more services by clicking this option.';
                            array_push($section_rows, $section_row);

                            # increase current page number
                            $context_data->service_current_page = $service_current_page + 1;
                        }//end if

                        $response_msg .= 'Please select a service from the list above.';
                        # WhatsApp
                        $whatsapp_response = sendOptionListMessage($to, $header_text, $body_text, $footer_text, $button_text, $section_title, $section_rows);
                    }//end if

                }else if($context_data->booking_date_f == ''){                    
                    $template_name = 'booking_schedule_request'; 
                    
                    # Button Message
                    # Date input page link: https://www.sahaservices.in/administrators/assets/php/input_start_date_time.php
                    $transaction_reference = base64_encode($id);
                    $whatsapp_response = sendWhatsAppButtonParameter($to, $template_name, $transaction_reference);
                    /*if($booking_date_invalid){
                        $response_msg .= 'The date entered is invalid. Please provide a valid date in DD/MM/YYYY format to proceed.';

                        # WhatsApp
                        $template_name = 'invalid_date';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }else{
                        $response_msg .= 'Please enter your preferred Start Date to proceed with this quick service. Kindly use the **DD/MM/YYYY** format. Type Exit to end this session.';

                        # WhatsApp
                        $template_name = 'enter_start_date';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }*/
                }else if($context_data->from_time == ''){
                    if($from_time_invalid){
                        $response_msg .= 'The time entered is invalid. Please provide a valid start time in 24-hour HH:MM format (00:00 to 23:59).';

                        # WhatsApp
                        $template_name = 'valid_start_time';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }else{
                        $response_msg .= 'Please enter your preferred Start Time in 24-hour (HH:MM) format. Examples: - 07:30 AM → Enter 07:30 - 07:30 PM → Enter 19:30. Type Exit to terminate this session.';
                        
                        # WhatsApp
                        $template_name = 'valid_start_time_explaination';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }
                }else if($context_data->booking_date_t == ''){
                    if($booking_date_invalid){
                        $response_msg .= 'The date entered is invalid. Please provide a valid date in DD/MM/YYYY format to proceed.';

                        # WhatsApp
                        $template_name = 'invalid_date';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }else{
                        $response_msg .= 'Please provide the End Date for your requested quick service. Ensure the date is entered in DD/MM/YYYY format. Type Exit to terminate this session.';

                        # WhatsApp
                        $template_name = 'invalid_to_date_explanation';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }
                }else if($context_data->to_time == ''){
                    if($to_time_invalid){
                        $response_msg .= 'The end time entered is invalid. Please provide a valid end time in 24-hour (HH:MM) format, between 00:00 and 23:59';
                        
                        # WhatsApp
                        $template_name = 'valid_end_time';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }else{
                        $response_msg .= 'Please enter your preferred **End Time** in 24-hour (HH:MM) format. Examples: - 07:30 AM → Enter 07:30 - 07:30 PM → Enter 19:30 Type Exit to terminate this session.';
                        
                        # WhatsApp
                        $template_name = 'valid_end_time_explanation';
                        $parameters = array();
                        $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                    }
                }else if($context_data->confirm_time == ''){
                    $response_msg .= 'Your Service start and date time is as followes: From '.$context_data->booking_date_f.' '.date('h:m A', strtotime($context_data->from_time)).' to '.$context_data->booking_date_t.' '.date('h:m A', strtotime($context_data->to_time)).'. Please enter 1 to proceed to next step. Enter \'Exit\' to terminate this session.';                    

                    # WhatsApp
                    $template_name = 'confirm_date_time';
                    $parameters = array();
                    $param1 = date('d-F-Y', strtotime($context_data->booking_date_f));
                    $param2 = $context_data->from_time; //date('h:m A', strtotime($context_data->from_time));
                    $param3 = date('d-F-Y', strtotime($context_data->booking_date_t));
                    $param4 = $context_data->to_time; //date('h:m A', strtotime($context_data->to_time));

                    array_push($parameters, $param1);
                    array_push($parameters, $param2);
                    array_push($parameters, $param3);
                    array_push($parameters, $param4);
                    $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                }else if($context_data->proceed_to_pay == ''){
                    // $context_data->proceed_to_pay = '1';
                    $response_msg .= 'Payment is required to confirm your booking. Enter 1 to proceed with the payment, or type **Exit** to cancel the booking.';
                        
                    # WhatsApp
                    $template_name = 'confirm_or_cancel_payment';// 'proceed_or_cancel_payment';// 'proceed_to_pay_new';
                    $parameters = array();
                    $param1 = $context_data->area_location_name; // Service Location
                    $param2 = $context_data->building_name; // Building Name
                    $param3 = $context_data->service_name; // Service Name
                    $param4 = (string) $context_data->total_hours; // Total Hours
                    $param5 = (string) $context_data->total_amount; // Service Charge
                    $param6 = (string) $context_data->cgst_amount; // CGST
                    $param7 = (string) $context_data->sgst_amount; //SGST 
                    $param8 = (string) $context_data->total_amount_with_tax; // Total Payable Amount
                    $param9 = $context_data->worker_name; // Worker Name
                    //$param10 = (string) $context_data->worker_mobile; // Worker Mobile

                    array_push($parameters, $param1);
                    array_push($parameters, $param2);
                    array_push($parameters, $param3);
                    array_push($parameters, $param4);
                    array_push($parameters, $param5);
                    array_push($parameters, $param6);
                    array_push($parameters, $param7);
                    array_push($parameters, $param8);
                    array_push($parameters, $param9);
                    //array_push($parameters, $param10);
                    
                    $cta_parameter = $user_id .''. generateTransactionReference(8);
                    $whatsapp_response = sendTextCtaButtonMessage($to, $template_name, $parameters, $cta_parameter);

                    $total_amount_with_tax = $context_data->total_amount_with_tax;
                    $response_msg .= 'Please complete your payment of ₹' . $total_amount_with_tax . ' securely by Clicking on the RazorPay button. Once the payment is successful, you will receive a payment confirmation. Thank you for choosing our service!';
                    
                    # Display payment button with a random transaction reference
                    /*$template_name = 'proceed_with_razorpay_button';//'proceed_to_pay_button_new';  
                    $transaction_reference = $user_id .''. generateTransactionReference(8);
                    $whatsapp_response = sendWhatsAppButtonParameter($to, $template_name, $transaction_reference);*/

                    $update_sql3 = "UPDATE whatsapp_context SET total_amount_with_tax = '" . $total_amount_with_tax . "', transaction_reference = '" . $transaction_reference . "' WHERE id = '" . $id . "'";
                    mysqli_query($con, $update_sql3);

                }else if($context_data->transaction_reference != '' && $context_data->clint_strt_otp == ''){ 
                    $response_msg .= '⚠️ *Verification Required* You have not entered the six-digit work starting code yet. Please ask the assigned worker for the code and enter it to authorize the start of the work. The work cannot be started until the verification is completed. Thank you for your cooperation! 🙏';
                    
                    # WhatsApp
                    $template_name = 'verification_required_work_starting_code';
                    $parameters = array();
                    // $param1 = (string) $total_amount_with_tax; 
                    // array_push($parameters, $param1); 
                    $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                }else if($context_data->transaction_reference != '' && $context_data->clint_strt_otp != 'Cancel' && $context_data->work_done_requested != '' && $context_data->work_done_approved == ''){ 
                    $response_msg .= "If you have successfully received the service, kindly click the \'Service Received\' button to confirm.";
                    # WhatsApp
                    $template_name = 'press_service_received_button';
                    $parameters = array();
                    //$param1 = ''; 
                    //array_push($parameters, $param1); 
                    $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters); 
                }else if($context_data->work_done_approved == 'Completed' && $context_data->review_comment == ''){ 
                    $response_msg .= "We would appreciate it if you could share your valuable feedback about our service. Your comments will help us improve and serve you better.";

                    # WhatsApp
                    $template_name = 'please_share_review_comment';
                    $parameters = array();                    
                    $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                }else if($context_data->work_done_approved == 'Completed' && $context_data->rating_number == ''){ 
                    $response_msg .= "We kindly request you to rate our service on a scale of 1 to 5, where 5 represents the highest level of satisfaction. Please reply with your preferred rating (5, 4, 3, 2, or 1).";
                    
                    # WhatsApp
                    $template_name = 'review_rating_with_button_click'; // OLD: please_enter_rating_number
                    $parameters = array();
                    //$param1 = ''; 
                    //array_push($parameters, $param1); 
                    $whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
                }else{}


                ### Call API as per needs

                #### Update the context data in the database
                $context_data_json = json_encode($context_data);
                if($id == 0){
                    $insert_sql = "INSERT INTO whatsapp_context (user_id, full_name, phone_number, context_data, read_unread) VALUES ('" . $user_id . "', '" . $full_name . "', '" . $from_number . "', '" . $context_data_json . "', '0')";
                    mysqli_query($con, $insert_sql);
                }else{
                    $update_sql = "UPDATE whatsapp_context SET context_data = '" . $context_data_json . "', read_unread = '0' WHERE id = '" . $id . "'";
                    mysqli_query($con, $update_sql);
                }
            }//emnd do_exit check
        }//end message object check

        # save message as personal chat
        if($personal_chat == 'true'){
            $incoming_message_date_time = date('Y-m-d H:i:s');
            $insert_sql_n1 = "INSERT INTO whatsapp_chat (contact_number, contact_name, incoming_message, incoming_message_date_time) VALUES ('" . $phone_number . "', '" . $full_name . "', '" . $message_text . "', '" . $incoming_message_date_time . "')";
            mysqli_query($con, $insert_sql_n1);
        }

        # Clear the context data if the user has exited the session
        if($context_data->rating_number != ''){            
            $update_sql = "DELETE FROM whatsapp_context WHERE id = '" . $id . "'";
            mysqli_query($con, $update_sql);
        }//end if
    
        // Always reply with a 200 OK status immediately to acknowledge receipt to Meta
        http_response_code(200);
        echo $response_msg;
        echo $whatsapp_response;
        // file_put_contents('webhook_log.txt', $response_msg . PHP_EOL, FILE_APPEND);
        // file_put_contents('webhook_log.txt', $whatsapp_response . PHP_EOL, FILE_APPEND); 
        
    }

    
?>