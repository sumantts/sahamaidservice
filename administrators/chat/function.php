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

function normalizeChatContactNumber($phone)
{
	$digits = preg_replace('/\D+/', '', (string) $phone);
	if (strlen($digits) === 12 && substr($digits, 0, 2) === '91') {
		$digits = substr($digits, -10);
	}

	return strlen($digits) === 10 ? $digits : '';
}

try {
	if ($fn === 'sendMessage') {
		if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
			http_response_code(405);
			echo json_encode(array('status' => false, 'message' => 'Use POST to send a message.'));
			exit;
		}

		$contact_id = isset($_POST['contact_id']) ? filter_var($_POST['contact_id'], FILTER_VALIDATE_INT) : false;
		$message = isset($_POST['message']) ? trim((string) $_POST['message']) : '';
		$message_length = function_exists('mb_strlen') ? mb_strlen($message, 'UTF-8') : strlen($message);
		if ($contact_id === false || $contact_id < 1 || $message === '' || $message_length > 2000) {
			http_response_code(400);
			echo json_encode(array('status' => false, 'message' => 'Enter a valid contact and message of up to 2000 characters.'));
			exit;
		}

		$contact_statement = $mysqli->prepare("SELECT full_name, phone_number FROM whatsapp_context WHERE id = ?");
		if (!$contact_statement) {
			http_response_code(500);
			echo json_encode(array('status' => false, 'message' => 'Unable to send this message right now.'));
			exit;
		}
		$contact_statement->bind_param('i', $contact_id);
		$contact_statement->execute();
		$contact_statement->bind_result($contact_name, $phone_number);
		$found_contact = $contact_statement->fetch();
		$contact_statement->close();

		if (!$found_contact) {
			http_response_code(404);
			echo json_encode(array('status' => false, 'message' => 'This chat contact could not be found.'));
			exit;
		}

		$contact_number = normalizeChatContactNumber($phone_number);
		if ($contact_number === '') {
			http_response_code(400);
			echo json_encode(array('status' => false, 'message' => 'This contact number cannot be saved because it is not a valid 10-digit Indian number.'));
			exit;
		}

		$contact_name = trim((string) $contact_name);
		if ($contact_name === '') {
			$contact_name = 'Unknown contact';
		}
		$sent_at = time();
		$insert_statement = $mysqli->prepare("INSERT INTO whatsapp_chat (contact_number, contact_name, incoming_message, outgoing_message, incoming_message_date_time, outgoing_message_date_time, read_unread, sent_message_status) VALUES (?, ?, '', ?, ?, NOW(), '1', 1)");
		if (!$insert_statement) {
			http_response_code(500);
			echo json_encode(array('status' => false, 'message' => 'Unable to save this message right now.'));
			exit;
		}
		$insert_statement->bind_param('sssi', $contact_number, $contact_name, $message, $sent_at);
		if (!$insert_statement->execute()) {
			$insert_statement->close();
			http_response_code(500);
			echo json_encode(array('status' => false, 'message' => 'Unable to save this message right now.'));
			exit;
		}
		$insert_statement->close();

		# send whatsapp template message using the WhatsApp API
		$to = '+91'.$contact_number;
		$template_name = 'welcome_text_to_friends';
		$parameters = array();
		$param1 = $message;
		array_push($parameters, $param1);
		$whatsapp_response = sendWhatsAppMessage($to, $template_name, $parameters);



		echo json_encode(array(
			'status' => true,
			'whatsapp_response' => $whatsapp_response,
			'message' => array(
				'text' => $message,
				'time' => date('Y-m-d H:i:s', $sent_at),
				'outgoing' => true
			)
		));
		exit;
	}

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
				'time' => $row['started_at'],
				'outgoing' => false
			);
		}

		$contacts[] = array(
			'id' => (string) $row['id'],
			'name' => trim($row['full_name']) !== '' ? trim($row['full_name']) : 'Unknown contact',
			'phone' => $phone,
			'number_key' => normalizeChatContactNumber($phone),
			'unread' => $row['read_unread'] === '0',
			'messages' => $messages
		);
	}

	$chat_messages_result = $mysqli->query("SELECT chat_sl, contact_number, incoming_message, outgoing_message, incoming_message_date_time, outgoing_message_date_time FROM whatsapp_chat WHERE incoming_message <> '' OR outgoing_message <> '' ORDER BY chat_sl ASC");
	if (!$chat_messages_result) {
		http_response_code(500);
		echo json_encode(array('status' => false, 'message' => 'Unable to load chat messages right now.'));
		exit;
	}

	$messages_by_number = array();
	while ($row = $chat_messages_result->fetch_assoc()) {
		$number_key = normalizeChatContactNumber($row['contact_number']);
		if ($number_key === '') {
			continue;
		}
		if (!isset($messages_by_number[$number_key])) {
			$messages_by_number[$number_key] = array();
		}

		$row_messages = array();
		if (trim($row['incoming_message']) !== '') {
			$row_messages[] = array(
				'text' => $row['incoming_message'],
				'time' => $row['incoming_message_date_time'],
				'outgoing' => false
			);
		}
		if (trim($row['outgoing_message']) !== '') {
			$row_messages[] = array(
				'text' => $row['outgoing_message'],
				'time' => date('Y-m-d H:i:s', (int) $row['outgoing_message_date_time']),
				'outgoing' => true
			);
		}
		usort($row_messages, function ($first, $second) {
			$first_time = strtotime($first['time']);
			$second_time = strtotime($second['time']);
			return $first_time === $second_time ? 0 : ($first_time < $second_time ? -1 : 1);
		});
		$messages_by_number[$number_key] = array_merge($messages_by_number[$number_key], $row_messages);
	}

	foreach ($contacts as &$contact) {
		if ($contact['number_key'] !== '' && isset($messages_by_number[$contact['number_key']])) {
			$contact['messages'] = $messages_by_number[$contact['number_key']];
		}
		unset($contact['number_key']);
	}
	unset($contact);

	echo json_encode(array('status' => true, 'data' => $contacts));
} catch (mysqli_sql_exception $e) {
	http_response_code(500);
	error_log('Chat action ' . $fn . ' failed: ' . $e->getMessage());
	$error_message = $fn === 'sendMessage'
		? 'Unable to save this message right now.'
		: 'Unable to load conversations right now.';
	echo json_encode(array('status' => false, 'message' => $error_message));
}
?>
