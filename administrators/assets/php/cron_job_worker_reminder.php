<?php
/*if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}*/

require_once __DIR__ . '/sql_conn.php';

$bookingDate = date('Y-m-d');
$sql = "
    SELECT
        s.log_id,
        s.client_name,
        s.client_mobile,
        s.area_location_name,
        s.building_name,
        s.service_name,
        s.booking_date_f,
        s.from_time,
        s.to_time,
        s.worker_name,
        s.worker_mobile,
        (
            SELECT context_data
            FROM whatsapp_context
            WHERE transaction_reference = s.transaction_id
            ORDER BY id DESC
            LIMIT 1
        ) AS context_data
    FROM schedule_log AS s
    WHERE s.booking_date_f = ?
      AND s.bill_status = 1
      AND s.worker_id > 0
      AND s.worker_mobile <> ''
    ORDER BY s.from_time, s.log_id
";

$statement = $mysqli->prepare($sql);
$statement->bind_param('s', $bookingDate);
$statement->execute();
$statement->bind_result(
    $logId,
    $clientName,
    $clientMobile,
    $areaLocationName,
    $buildingName,
    $serviceName,
    $scheduledDate,
    $fromTime,
    $toTime,
    $workerName,
    $workerMobile,
    $contextJson
);

$sent = 0;
$failed = 0;
$skipped = 0;
$workerMobile = '9733935161'; // Hardcoded for testing purposes

while ($statement->fetch()) {
    $contextData = json_decode((string) $contextJson);
    if (!is_object($contextData) || empty($contextData->wrkr_strt_otp)) {
        fwrite(STDERR, "Skipped booking #{$logId}: worker start OTP is unavailable.\n");
        $skipped++;
        continue;
    }

    $workerMobile = trim((string) $workerMobile);
    if (preg_match('/^\d{10}$/', $workerMobile) !== 1) {
        fwrite(STDERR, "Skipped booking #{$logId}: worker mobile number is invalid.\n");
        $skipped++;
        continue;
    }

    $bookingId = str_pad((string) $logId, 4, '0', STR_PAD_LEFT);
    $parameters = array(
        $workerName,
        '#' . $bookingId,
        $serviceName,
        $clientName,
        $clientMobile,
        $areaLocationName,
        $buildingName,
        $scheduledDate . ' ' . $fromTime . ' to ' . $toTime,
        $contextData->wrkr_strt_otp
    );

    $response = sendWhatsAppMessage(
        '+91' . $workerMobile,
        'worker_booking_assigned_notification',
        $parameters
    );
    echo $response;
    $responseData = is_string($response) ? json_decode($response, true) : null;

    if ($response === false || !is_array($responseData) || isset($responseData['error'])) {
        $errorMessage = is_array($responseData) && is_array($responseData['error'] ?? null) && isset($responseData['error']['message'])
            ? $responseData['error']['message']
            : 'WhatsApp provider returned an unsuccessful response.';
        fwrite(STDERR, "Failed booking #{$logId}: {$errorMessage}\n");
        $failed++;
        continue;
    }

    fwrite(STDOUT, "Reminder sent for booking #{$logId}.\n");
    $sent++;
}

$statement->close();
//fwrite(STDOUT, "Worker reminder run complete for {$bookingDate}: {$sent} sent, {$skipped} skipped, {$failed} failed.\n");

echo "Worker reminder run complete for $bookingDate: $sent sent, $skipped skipped, $failed failed.\n";

if ($failed > 0 || $skipped > 0) {
    exit(1);
}