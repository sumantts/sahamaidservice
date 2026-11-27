<?php
require_once('../assets/php/sql_conn.php');

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
	http_response_code(401);
	echo json_encode(array('status' => false, 'message' => 'Please sign in to view conversations.'));
	exit;
}

$fn = isset($_GET['fn']) ? $_GET['fn'] : (isset($_POST['fn']) ? $_POST['fn'] : '');
if ($fn !== 'getContacts') {
	http_response_code(400);
	echo json_encode(array('status' => false, 'message' => 'Unknown chat action.'));
	exit;
}

try {
	$result = $mysqli->query("SELECT id, user_id, full_name, phone_number, context_data, started_at FROM whatsapp_context WHERE phone_number <> '' ORDER BY started_at DESC");
	if (!$result) {
		http_response_code(500);
		echo json_encode(array('status' => false, 'message' => 'Unable to load conversations right now.'));
		exit;
	}

	$contacts = array();

	while ($row = $result->fetch_assoc()) {
		$phone = trim($row['phone_number']);
		if ($phone === '') {
			continue;
		}

		$messages = array();
		$context_data = json_decode($row['context_data']);
		if (is_object($context_data) && isset($context_data->first_message) && trim((string) $context_data->first_message) !== '') {
			$messages[] = array(
				'text' => (string) $context_data->first_message,
				'time' => $row['started_at']
			);
		}

		$contacts[] = array(
			'id' => (string) $row['id'],
			'name' => trim($row['full_name']) !== '' ? trim($row['full_name']) : 'Unknown contact',
			'phone' => $phone,
			'messages' => $messages
		);
	}

	echo json_encode(array('status' => true, 'data' => $contacts));
} catch (mysqli_sql_exception $e) {
	http_response_code(500);
	echo json_encode(array('status' => false, 'message' => 'Unable to load conversations right now.'));
}
?>
