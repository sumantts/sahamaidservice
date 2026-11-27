<?php
require_once('../assets/php/sql_conn.php');

header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] === '') {
	http_response_code(401);
	echo json_encode(array('status' => false, 'message' => 'Please sign in to view conversations.'));
	exit;
}

if (!isset($_SESSION['user_type']) || !in_array((string) $_SESSION['user_type'], array('1', '2', '3'), true)) {
	http_response_code(403);
	echo json_encode(array('status' => false, 'message' => 'You do not have permission to access chats.'));
	exit;
}

$fn = isset($_GET['fn']) ? $_GET['fn'] : (isset($_POST['fn']) ? $_POST['fn'] : '');

try {
	if ($fn === 'markRead') {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			http_response_code(405);
			echo json_encode(array('status' => false, 'message' => 'Use POST to mark a chat as read.'));
			exit;
		}

		$contact_id = isset($_POST['contact_id']) ? filter_var($_POST['contact_id'], FILTER_VALIDATE_INT) : false;
		if ($contact_id === false || $contact_id < 1) {
			http_response_code(400);
			echo json_encode(array('status' => false, 'message' => 'Invalid chat contact.'));
			exit;
		}

		$statement = $mysqli->prepare("UPDATE whatsapp_context SET read_unread = '1' WHERE id = ?");
		if (!$statement) {
			http_response_code(500);
			echo json_encode(array('status' => false, 'message' => 'Unable to update chat status.'));
			exit;
		}
		$statement->bind_param('i', $contact_id);
		$statement->execute();
		$statement->close();

		$count_result = $mysqli->query("SELECT COUNT(*) AS unread_count FROM whatsapp_context WHERE read_unread = '0'");
		if (!$count_result) {
			http_response_code(500);
			echo json_encode(array('status' => false, 'message' => 'Unable to refresh unread chat count.'));
			exit;
		}
		$count_row = $count_result->fetch_assoc();
		echo json_encode(array('status' => true, 'unread_count' => (int) $count_row['unread_count']));
		exit;
	}

	if ($fn !== 'getContacts') {
		http_response_code(400);
		echo json_encode(array('status' => false, 'message' => 'Unknown chat action.'));
		exit;
	}

	$result = $mysqli->query("SELECT id, user_id, full_name, phone_number, context_data, started_at, read_unread FROM whatsapp_context WHERE phone_number <> '' ORDER BY started_at DESC");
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
			'unread' => $row['read_unread'] === '0',
			'messages' => $messages
		);
	}

	echo json_encode(array('status' => true, 'data' => $contacts));
} catch (mysqli_sql_exception $e) {
	http_response_code(500);
	echo json_encode(array('status' => false, 'message' => 'Unable to load conversations right now.'));
}
?>
