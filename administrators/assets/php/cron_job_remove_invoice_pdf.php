<?php
require_once __DIR__ . '/sql_conn.php';

$today = date('Y-m-d');
$startDate = date('Y-m-d', strtotime('-12 days', strtotime($today)));
$endDate = date('Y-m-d', strtotime('-7 days', strtotime($today)));

$statement = $mysqli->prepare(
    'SELECT log_id, file_name, file_path
     FROM schedule_log
     WHERE booking_date_f BETWEEN ? AND ?
       AND file_name <> \'\'
       AND file_path <> \'\''
);
if ($statement === false) {
    throw new RuntimeException('Failed to prepare booking query: ' . $mysqli->error);
}

$statement->bind_param('ss', $startDate, $endDate);
if (!$statement->execute() || !$statement->bind_result($logId, $fileName, $filePath)) {
    throw new RuntimeException('Failed to fetch bookings: ' . $statement->error);
}

$bookings = array();
$fetchStatus = $statement->fetch();
while ($fetchStatus === true) {
    $bookings[] = array(
        'log_id' => $logId,
        'file_name' => $fileName,
        'file_path' => $filePath
    );
    $fetchStatus = $statement->fetch();
}
if ($fetchStatus === false) {
    throw new RuntimeException('Failed while reading bookings: ' . $statement->error);
}
$statement->close();

$pdfDirectory = realpath(dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'pdf');
if ($pdfDirectory === false) {
    throw new RuntimeException('Invoice PDF directory does not exist.');
}

$updateStatement = $mysqli->prepare(
    'UPDATE schedule_log SET file_name = \'\', file_path = \'\' WHERE log_id = ?'
);
if ($updateStatement === false) {
    throw new RuntimeException('Failed to prepare invoice path update: ' . $mysqli->error);
}

$deleted = 0;
$failed = 0;

foreach ($bookings as $booking) {
    $logId = (int) $booking['log_id'];
    $fileName = (string) $booking['file_name'];
    $filePath = str_replace('\\', '/', (string) $booking['file_path']);

    if (
        $fileName === ''
        || basename($fileName) !== $fileName
        || strpos($fileName, '\\') !== false
        || strtolower(pathinfo($fileName, PATHINFO_EXTENSION)) !== 'pdf'
        || $filePath !== 'uploads/pdf/' . $fileName
    ) {
        error_log("Skipped booking #{$logId}: invoice path is outside uploads/pdf or invalid.");
        $failed++;
        continue;
    }

    $targetPath = $pdfDirectory . DIRECTORY_SEPARATOR . $fileName;
    if (is_link($targetPath)) {
        error_log("Skipped booking #{$logId}: invoice path is a symbolic link.");
        $failed++;
        continue;
    }

    $resolvedPath = realpath($targetPath);
    if ($resolvedPath !== false) {
        $directoryPrefix = $pdfDirectory . DIRECTORY_SEPARATOR;
        if (stripos($resolvedPath, $directoryPrefix) !== 0 || !is_file($resolvedPath)) {
            error_log("Skipped booking #{$logId}: invoice file is outside uploads/pdf.");
            $failed++;
            continue;
        }

        if (!unlink($resolvedPath)) {
            error_log("Failed to remove invoice PDF for booking #{$logId}.");
            $failed++;
            continue;
        }
        $deleted++;
    }

    $updateStatement->bind_param('i', $logId);
    if (!$updateStatement->execute()) {
        error_log("Failed to clear invoice path for booking #{$logId}: " . $updateStatement->error);
        $failed++;
    }
}

$updateStatement->close();
echo "Invoice PDF cleanup complete for {$startDate} through {$endDate}: {$deleted} deleted, {$failed} failed.\n";

if ($failed > 0) {
    exit(1);
}
