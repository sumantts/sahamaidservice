<?php
require_once __DIR__ . '/sql_conn.php';

$bookingDate = date('Y-m-d');
$sent = 0;
$failed = 0;
$bookingsFound = 0;
$runError = null;

try {
    $sql = "SELECT * FROM schedule_log WHERE booking_date_f = '$bookingDate'";
    $result = $mysqli->query($sql);
    if ($result === false) {
        throw new RuntimeException('Failed to query schedule_log: ' . $mysqli->error);
    }

    $bookingsFound = $result->num_rows;
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $log_id = $row['log_id'];
            $booking_id = str_pad($log_id, 4, '0', STR_PAD_LEFT);

            # MSG to Worker
            $worker_name = $row['worker_name'];
            $worker_mobile = $row['worker_mobile'];
            $service_name = $row['service_name'];
            $client_name = $row['client_name'];
            $client_mobile = $row['client_mobile'];
            $area_location_name = $row['area_location_name'];
            $building_name = $row['building_name'];
            $booking_date_f = $row['booking_date_f'];
            $from_time = $row['from_time'];
            $to_time = $row['to_time'];
            $wrkr_strt_otp = $row['wrkr_strt_otp'];

            //$worker_mobile = '8420359853';
            $to = '+91'.$worker_mobile;
            $template_name = 'worker_booking_reminder_notification';
            $parameters = array();

            $param1 = $worker_name;
            $param2 = '#'.$booking_id;
            $param3 = $service_name;

            $param4 = $client_name;
            $param5 = $client_mobile;
            $param6 = $area_location_name;
            $param7 = $building_name;

            $param8 = $booking_date_f.' '.$from_time.' to '.$to_time;
            $param9 = $wrkr_strt_otp;

            array_push($parameters, $param1);
            array_push($parameters, $param2);
            array_push($parameters, $param3);
            array_push($parameters, $param4);
            array_push($parameters, $param5);
            array_push($parameters, $param6);
            array_push($parameters, $param7);
            array_push($parameters, $param8);
            array_push($parameters, $param9);

            //echo json_encode($parameters);
            $worker_whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);
            $responseData = is_string($worker_whatsapp_response)
                ? json_decode($worker_whatsapp_response, true)
                : null;

            if (
                $worker_whatsapp_response === false
                || !is_array($responseData)
                || isset($responseData['error'])
            ) {
                $failed++;
                error_log("Failed worker reminder for booking #{$log_id}.");
                continue;
            }

            $sent++;
        }
    }
    $result->free();
} catch (Throwable $error) {
    $runError = $error;
    $failed++;
    error_log('Worker reminder job failed: ' . $error->getMessage());
}

$jobName = 'cron_job_worker_reminder';
$status = $runError !== null
    ? 'failed'
    : ($failed > 0 ? 'completed_with_errors' : 'completed');
$jobReport = sprintf(
    '%s; booking date %s; %d bookings found; %d reminders sent; %d failures',
    $status,
    $bookingDate,
    $bookingsFound,
    $sent,
    $failed
);
if ($runError !== null) {
    $jobReport .= '; error: ' . $runError->getMessage();
}

$trackerStatement = $mysqli->prepare(
    'INSERT INTO cron_job_tracker (job_name, job_report) VALUES (?, ?)'
);
if ($trackerStatement === false) {
    $trackerError = new RuntimeException('Failed to prepare cron report insert: ' . $mysqli->error);
    error_log($trackerError->getMessage());
    if ($runError !== null) {
        throw $runError;
    }
    throw $trackerError;
}

$trackerStatement->bind_param('ss', $jobName, $jobReport);
if (!$trackerStatement->execute()) {
    $trackerError = new RuntimeException('Failed to save cron report: ' . $trackerStatement->error);
    $trackerStatement->close();
    error_log($trackerError->getMessage());
    if ($runError !== null) {
        throw $runError;
    }
    throw $trackerError;
}
$trackerStatement->close();

echo $jobReport . "\n";

if ($runError !== null) {
    throw $runError;
}