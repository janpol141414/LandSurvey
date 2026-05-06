<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Message.php';
require_once '../helpers/AIHelper.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$db = (new Database())->getConnection();
$messageModel = new Message($db);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'send':
        $data = json_decode(file_get_contents('php://input'), true);
        $receiver_id = intval($data['receiver_id'] ?? 0);
        $message = trim($data['message'] ?? '');

        if (!$receiver_id || !$message) {
            echo json_encode(['success' => false, 'error' => 'Invalid data']);
            exit;
        }

        $messageId = $messageModel->send($_SESSION['user_id'], $receiver_id, $message);

        if ($messageId) {
            // Generate AI reply
            $aiReply = AIHelper::generateResponse($message);
            $aiId = $messageModel->send($receiver_id, $_SESSION['user_id'], $aiReply, 1);

            echo json_encode([
                'success' => true,
                'id' => $messageId,
                'ai_reply' => $aiReply,
                'ai_id' => $aiId
            ]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Failed to send']);
        }
        break;

    case 'poll':
        $contact_id = intval($_GET['contact_id'] ?? 0);
        $last_id = intval($_GET['last_id'] ?? 0);

        if (!$contact_id) {
            echo json_encode(['success' => false]);
            exit;
        }

        $messages = $messageModel->getNewMessages($_SESSION['user_id'], $contact_id, $last_id);
        echo json_encode(['success' => true, 'messages' => $messages]);
        break;

    case 'mark_read':
        $sender_id = intval($_GET['sender_id'] ?? 0);
        $messageModel->markAsRead($sender_id, $_SESSION['user_id']);
        echo json_encode(['success' => true]);
        break;

    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
