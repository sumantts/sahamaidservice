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
	$result = $mysqli->query("SELECT cs_id, name, phone, message, ticket_log_date FROM customer_support WHERE phone <> '' ORDER BY cs_id ASC");
	if (!$result) {
		http_response_code(500);
		echo json_encode(array('status' => false, 'message' => 'Unable to load conversations right now.'));
		exit;
	}

	$contacts = array();

	while ($row = $result->fetch_assoc()) {
		$phone = trim($row['phone']);
		$contact_id = preg_replace('/\D+/', '', $phone);
		if ($contact_id === '') {
			continue;
		}

		if (!isset($contacts[$contact_id])) {
			$contacts[$contact_id] = array(
				'id' => $contact_id,
				'name' => trim($row['name']) !== '' ? trim($row['name']) : 'Unknown contact',
				'phone' => $phone,
				'messages' => array()
			);
		} else if (trim($row['name']) !== '') {
			$contacts[$contact_id]['name'] = trim($row['name']);
			$contacts[$contact_id]['phone'] = $phone;
		}

		if (trim($row['message']) !== '') {
			$contacts[$contact_id]['messages'][] = array(
				'text' => $row['message'],
				'time' => $row['ticket_log_date']
			);
		}
	}

	echo json_encode(array('status' => true, 'data' => array_values($contacts)));
} catch (mysqli_sql_exception $e) {
	http_response_code(500);
	echo json_encode(array('status' => false, 'message' => 'Unable to load conversations right now.'));
}
?>
