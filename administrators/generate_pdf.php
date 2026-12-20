<?php
# Connect DB
include('assets/php/sql_conn.php');

# Connect Vendor AutoLoad
require_once 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Set JSON response header
//header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'status' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

// Get form data
$log_id = $_POST['log_id'];

$client_id = ''; $client_name = ''; $client_mobile = ''; $area_location_id = ''; $area_location_name = ''; $building_id = ''; $building_name = ''; $service_id = ''; $service_name = ''; $service_rate_per_hour = ''; $booking_date_f = ''; $booking_date_t = ''; $from_time = ''; $to_time = ''; $total_hours = ''; $total_amount = ''; $bill_type = ''; $cgst_percent = ''; $cgst_amount = ''; $sgst_percent = ''; $sgst_amount = ''; $total_amount_with_tax = ''; $amount_paid = ''; $amount_due = ''; $worker_id = ''; $worker_name = ''; $worker_mobile = ''; $bill_status = ''; $order_placed_date = ''; $order_placed_time = ''; $order_placed_by = ''; $order_placed_by_name = ''; $order_channel_name = ''; $payment_history = ''; $order_status_history = ''; $paid_date = ''; $payment_mode = ''; $transaction_id = ''; $review_comment = ''; $rating_number = '';  $from_date = '';

$order_id = ''; $payment_id = ''; $created_at = ''; $payment_status = '';

$sql = "SELECT * FROM schedule_log WHERE log_id = '".$log_id. "'";
$result = $con->query($sql);
if ($result->num_rows > 0) {
    $status = true;
    $slno = 1;
    $row = $result->fetch_array();
        
    $log_id = $row['log_id'];
    $client_id = $row['client_id'];
    $client_name = $row['client_name'];
    $client_mobile = $row['client_mobile'];
    $area_location_id = $row['area_location_id'];
    $area_location_name = $row['area_location_name'];
    $building_id = $row['building_id'];
    $building_name = $row['building_name'];
    $service_id = $row['service_id'];
    $service_name = $row['service_name'];
    $service_rate_per_hour = $row['service_rate_per_hour'];
    $booking_date_f = date('d-F-Y', strtotime($row['booking_date_f']));
    $booking_date_t = date('d-F-Y', strtotime($row['booking_date_t']));
    $from_time = date('h:i A', strtotime($row['from_time']));
    $to_time = date('h:i A', strtotime($row['to_time']));
    $total_hours = $row['total_hours'];
    $total_amount = $row['total_amount'];
    $bill_type = $row['bill_type'];
    //$bill_type_name = $row['bill_type_name'];
    $cgst_percent = $row['cgst_percent'];
    $cgst_amount = $row['cgst_amount'];
    $sgst_percent = $row['sgst_percent'];
    $sgst_amount = $row['sgst_amount'];
    $total_amount_with_tax = $row['total_amount_with_tax'];
    $amount_paid = $row['amount_paid'];
    $amount_due = $row['amount_due'];
    $worker_id = $row['worker_id'];
    $worker_name = $row['worker_name'];
    $worker_mobile = $row['worker_mobile'];
    $bill_status = $row['bill_status'];
    $bill_status_name = $row['bill_status_name'];
    $order_placed_date = $row['order_placed_date'];
    $order_placed_time = $row['order_placed_time'];
    $order_placed_by = $row['order_placed_by'];
    $order_placed_by_name = $row['order_placed_by_name'];
    $order_channel_name = $row['order_channel_name'];
    if($row['payment_history'] != ''){
        $payment_history = json_decode($row['payment_history']);  
    }
    if($row['order_status_history'] != ''){  
        $order_status_history = json_decode($row['order_status_history']);
    }	
    $paid_date = $row['paid_date'];
    $payment_mode = $row['payment_mode'];
    $transaction_id = $row['transaction_id'];
    $review_comment = $row['review_comment'];
    $rating_number = $row['rating_number']; 
    
}//end if roes

if($transaction_id != ''){
    $sql2 = "SELECT * FROM payments WHERE transaction_reference = '$transaction_id'"; 
    $result2 = $con->query($sql2);
    if ($result2->num_rows > 0) {
        $status = true; 
        $row2 = $result2->fetch_array();
        
        $payment_id = $row2['payment_id'];
        $order_id = $row2['order_id'];
        $created_at = date('d-F-Y H:i A', strtotime($row2['created_at']));
        $payment_status = $row2['status'];
    }
}//end if 

try {
        // Initialize Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new Dompdf($options);

        // Escape user input
        /*$student_name = htmlspecialchars(
            $student_name, ENT_QUOTES, 'UTF-8'
        );

        $email = htmlspecialchars(
            $email, ENT_QUOTES, 'UTF-8'
        );

        $course = htmlspecialchars(
            $course, ENT_QUOTES, 'UTF-8'
        );*/

        // HTML content
        $html = '<!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Saha Enterprise</title>

        <style>
            * {
                box-sizing: border-box;
            }

            body {
                font-family: Arial, sans-serif;
                background: #f3f5f7;
                margin: 0;
                padding: 25px 10px;
                color: #333;
            }

            .invoice {
                max-width: 750px;
                margin: auto;
                background: #fff;
                padding: 35px;
                border: 1px solid #ddd;
            }

            .header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 2px solid #198754;
                padding-bottom: 20px;
            }

            .company-name {
                font-size: 24px;
                font-weight: bold;
                color: #198754;
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .company-logo {
                width: 75px;
                height: 75px;
                object-fit: contain;
            }

            .invoice-title {
                font-size: 27px;
                font-weight: bold;
                color: #444;
            }

            .details {
                display: flex;
                justify-content: space-between;
                margin: 25px 0;
                gap: 15px;
            }

            .detail-box {
                width: 50%;
                line-height: 1.8;
            }

            .section-title {
                font-size: 16px;
                font-weight: bold;
                background: #e9f5ee;
                padding: 10px;
                margin-top: 20px;
                color: #198754;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
            }

            th, td {
                border: 1px solid #ddd;
                padding: 12px;
                text-align: left;
                font-size: 14px;
            }

            th {
                background: #f5f7f8;
                width: 40%;
            }

            .payment-status {
                display: inline-block;
                color: #198754;
                background: #e6f5eb;
                padding: 5px 12px;
                border-radius: 20px;
                font-weight: bold;
            }

            .footer {
                margin-top: 35px;
                padding-top: 15px;
                border-top: 1px solid #ddd;
                text-align: center;
                color: #777;
                font-size: 13px;
                line-height: 1.7;
            }

            .print-btn {
                display: block;
                margin: 20px auto;
                padding: 12px 25px;
                background: #198754;
                color: white;
                border: none;
                cursor: pointer;
                border-radius: 5px;
                font-size: 15px;
            }

            @media print {
                @page {
                    size: A4 portrait;
                    margin: 8mm;
                }

                html,
                body {
                    width: 210mm;
                    height: 297mm;
                    margin: 0 !important;
                    padding: 0 !important;
                    background: white;
                }

                body {
                    background: white;
                    padding: 0;
                }

                .invoice {
                    width: 194mm;
                    max-width: 194mm;
                    min-height: 281mm;
                    margin: 0;
                    border: none;
                    padding: 7mm 9mm;
                    page-break-after: avoid;
                    page-break-before: avoid;
                    page-break-inside: avoid;
                    overflow: hidden;
                }

                .header {
                    padding-bottom: 10px;
                }

                .company-name {
                    font-size: 20px;
                }

                .company-logo {
                    width: 55px;
                    height: 55px;
                }

                .invoice-title {
                    font-size: 23px;
                }

                .details {
                    margin: 12px 0;
                    line-height: 1.5;
                }

                .section-title {
                    margin-top: 10px;
                    padding: 7px 9px;
                    font-size: 14px;
                }

                table {
                    margin-top: 6px;
                }

                th,
                td {
                    padding: 6px 8px;
                    font-size: 12px;
                    line-height: 1.25;
                }

                .footer {
                    margin-top: 18px;
                    padding-top: 8px;
                    font-size: 11px;
                    line-height: 1.45;
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                .print-btn {
                    display: none;
                }
            }

            @media (max-width: 550px) {
                .invoice {
                    padding: 18px;
                }

                .header {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 12px;
                }

                .details {
                    flex-direction: column;
                }

                .detail-box {
                    width: 100%;
                }
            }
        </style>
        </head>

        <body>

        <div class="invoice">

            <!-- Header -->
            <div class="header">
                <div class="brand">
                    <img src="../assets/images/logo.png" alt="Saha Enterprise Logo" class="company-logo">
                    <div>
                        <div class="company-name">Saha Enterprise</div>
                        <!-- <small>Service Booking &amp; Management</small> -->
                    </div>
                </div>

                <div class="invoice-title">INVOICE</div>
            </div>

            <!-- Invoice Details -->
            <div class="details">
                <div class="detail-box">
                    <strong>Invoice To:</strong><br>
                    Customer Name: '.$client_name.'<br>
                    Customer Mobile Number: '.$client_mobile.'<br>
                    <!-- Customer Email: ratan.manna@example.com -->
                </div>

                <div class="detail-box">
                    <strong>Invoice Details:</strong><br>
                    Invoice No:'.$order_channel_name.'_'.str_pad($log_id, 4, "0", STR_PAD_LEFT).'<br>
                    Invoice Date: '.$created_at.'<br> 
                </div>
            </div>

            <!-- Booking Information -->
            <div class="section-title">
                Booking Details
            </div>

            <table>
                <tr>
                    <th>Booking ID</th>
                    <td>'. $order_channel_name.'_'.str_pad($log_id, 4, "0", STR_PAD_LEFT).'</td>
                </tr>
                <tr>
                    <th>Area Name</th>
                    <td>'.$area_location_name.'</td>
                </tr>
                <tr>
                    <th>Building Name</th>
                    <td>'.$building_name.'</td>
                </tr>
                <tr>
                    <th>Service Name</th>
                    <td>'.$service_name.'</td>
                </tr>
                <tr>
                    <th>Booking Date</th>
                    <td>'.$booking_date_f.'</td>
                </tr>
                <tr>
                    <th>Booking Time</th>
                    <td>From: '.$from_time.' To: '.$to_time.'</td>
                </tr>
            </table>

            <!-- Payment Information -->
            <div class="section-title">
                Payment Details
            </div>

            <table>
                <tr>
                    <th>Payment ID</th>
                    <td>'.$payment_id.'</td>
                </tr>
                <tr>
                    <th>Order ID</th>
                    <td>'.$order_id.'</td>
                </tr>
                <tr>
                    <th>Transaction Reference ID</th>
                    <td>'.$transaction_id.'</td>
                </tr>
                <tr>
                    <th>Payment Date</th>
                    <td>'.$created_at.'</td>
                </tr>
                <tr>
                    <th>Payment Mode</th>
                    <td>Online (Razorpay) <span class="payment-status">'.strtoupper($payment_status).'</span></td>
                </tr> 
                <tr>
                    <th>Service Rate per Hour</th>
                    <td>Rs. '.$service_rate_per_hour.'</td>
                </tr>
                <tr>
                    <th>Total Hours</th>
                    <td>'.$total_hours.'</td>
                </tr>
                <tr>
                    <th>CGST('.$cgst_percent.'%)</th>
                    <td>Rs. '.$cgst_amount.'</td>
                </tr>
                <tr>
                    <th>SGST('.$sgst_percent.'%)</th>
                    <td>Rs. '.$sgst_amount.'</td>
                </tr>
                <tr>
                    <th><strong>Total Amount Paid</strong></th>
                    <td><strong>'.$total_amount_with_tax.'</strong></td>
                </tr>
            </table>

            <!-- Footer -->
            <div class="footer">
                <strong>Thank You For Choosing Our Service!</strong><br>
                This is a computer-generated invoice.<br>
                For any booking-related queries, Phone: +91 7003662260 Email: kundansahaenterprise@gmail.com<br>
                NCC park, West Burikhali; Opposite of Electric Office, P.O: Santosh Pur Burikhali, Bauria, Howrah: 711310
            </div>

        </div>

        </body>
        </html>';

        // Generate PDF
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Create upload directory if not exists
        $uploadDir = 'uploads/pdf/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Generate unique PDF filename
        $padded_log_id = str_pad((string) $log_id, 4, '0', STR_PAD_LEFT);
        $randomCode = bin2hex(random_bytes(4));
        $timestamp = date('Ymd_His');
        $fileName = 'invoice_'.$randomCode.'_'.$timestamp.'.pdf';
        $filePath = $uploadDir . $fileName;

        // Save PDF file
        $pdfContent = $dompdf->output();
        $saved = file_put_contents($filePath, $pdfContent);

        if ($saved === false) {
            throw new Exception('Unable to save PDF file.');
        }

        $sql_update = "UPDATE schedule_log SET file_name = '" . $fileName . "', file_path = '" . $filePath . "' WHERE log_id = '" . $log_id . "'";
        if (!$con->query($sql_update)) {
            throw new Exception('Failed to update database with PDF path.');
        }

        // Return AJAX success response
        echo json_encode([
            'status' => true,
            'message' => 'PDF generated and saved successfully!',
            'file_name' => $fileName,
            'file_path' => 'uploads/pdf/' . $fileName
        ]);
        exit;

    } catch (Throwable $e) {
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'message' => 'PDF generation failed. Please try again.'
        ]);
        exit;
    }

?>
