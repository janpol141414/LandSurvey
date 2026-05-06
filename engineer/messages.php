<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Message.php';
require_once '../models/Engineer.php';

if (!isLoggedIn() || !hasRole('engineer')) redirect('/auth/login.php');

$db = (new Database())->getConnection();
$messageModel  = new Message($db);
$engineerModel = new Engineer($db);
$engineer = $engineerModel->getByUserId($_SESSION['user_id']);

$contacts = $messageModel->getContacts($_SESSION['user_id']);

$contactId   = intval($_GET['contact'] ?? 0);
$conversation = [];
$contactUser  = null;

if ($contactId) {
    $conversation = $messageModel->getConversation($_SESSION['user_id'], $contactId);
    $messageModel->markAsRead($contactId, $_SESSION['user_id']);
    $stmt = $db->prepare("SELECT id, name, profile_photo, role FROM users WHERE id=:id");
    $stmt->execute([':id'=>$contactId]);
    $contactUser = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get clients who have appointments with this engineer
$clientsStmt = $db->prepare("SELECT DISTINCT u.id, u.name, u.profile_photo FROM appointments a
    JOIN users u ON a.client_id=u.id WHERE a.engineer_id=:eid ORDER BY u.name");
$clientsStmt->execute([':eid'=>$engineer['id']]);
$myClients = $clientsStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Messages – Engineer | GeoSurvey</title>
<link rel="stylesheet" href="../assets/css/main.css">
<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/messages.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="app-body">
<?php include '../includes/header.php'; ?>
<div class="app-layout">
<?php include '../includes/sidebar_engineer.php'; ?>
<main class="main-content no-padding">
<div class="messages-layout">

    <!-- Contacts -->
    <div class="contacts-panel">
        <div class="contacts-header">
            <h3>Messages</h3>
            <button class="btn-new-chat" onclick="toggleNewChat()" title="New message"><i class="fas fa-edit"></i></button>
        </div>
        <div class="contacts-search">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search conversations..." id="contactSearch">
        </div>

        <div class="new-chat-panel" id="newChatPanel" style="display:none">
            <p>Message a client:</p>
            <div class="engineer-contact-list">
                <?php foreach ($myClients as $cl): ?>
                <a href="messages.php?contact=<?= $cl['id'] ?>" class="engineer-contact-item">
                    <img src="<?= UPLOADS_URL ?>/profiles/<?= $cl['profile_photo'] ?? 'default_avatar.png' ?>" alt=""
                         onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                    <div><strong><?= htmlspecialchars($cl['name']) ?></strong><span>Client</span></div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="contacts-list">
            <?php if (empty($contacts)): ?>
            <div class="contacts-empty">
                <i class="fas fa-comments"></i>
                <p>No conversations yet</p>
                <button onclick="toggleNewChat()" class="btn-start-chat">Message a Client</button>
            </div>
            <?php else: foreach ($contacts as $contact): ?>
            <a href="messages.php?contact=<?= $contact['contact_id'] ?>"
               class="contact-item <?= $contactId==$contact['contact_id'] ? 'active' : '' ?>">
                <div class="contact-avatar">
                    <img src="<?= UPLOADS_URL ?>/profiles/<?= $contact['contact_photo'] ?? 'default_avatar.png' ?>" alt=""
                         onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                    <?php if ($contact['unread_count'] > 0): ?><span class="unread-dot"></span><?php endif; ?>
                </div>
                <div class="contact-info">
                    <div class="contact-name-row">
                        <strong><?= htmlspecialchars($contact['contact_name']) ?></strong>
                        <span class="contact-time"><?= $contact['last_message_time'] ? date('h:i A', strtotime($contact['last_message_time'])) : '' ?></span>
                    </div>
                    <p class="contact-last-msg"><?= htmlspecialchars(substr($contact['last_message'] ?? '', 0, 40)) ?>...</p>
                </div>
            </a>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <!-- Chat -->
    <div class="chat-area">
        <?php if (!$contactId || !$contactUser): ?>
        <div class="chat-placeholder">
            <div class="chat-placeholder-content">
                <i class="fas fa-comments"></i>
                <h3>Select a conversation</h3>
                <p>Choose a client to start messaging</p>
            </div>
        </div>
        <?php else: ?>
        <div class="chat-header">
            <div class="chat-contact-info">
                <img src="<?= UPLOADS_URL ?>/profiles/<?= $contactUser['profile_photo'] ?? 'default_avatar.png' ?>" alt=""
                     onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                <div>
                    <strong><?= htmlspecialchars($contactUser['name']) ?></strong>
                    <span><?= ucfirst($contactUser['role']) ?></span>
                </div>
            </div>
        </div>

        <div class="chat-messages" id="chatMessages">
            <?php if (empty($conversation)): ?>
            <div class="chat-start-msg"><p>Start your conversation with <?= htmlspecialchars($contactUser['name']) ?></p></div>
            <?php else:
                $lastDate = '';
                foreach ($conversation as $msg):
                    $msgDate = date('M d, Y', strtotime($msg['created_at']));
                    if ($msgDate !== $lastDate): $lastDate = $msgDate; ?>
                    <div class="date-divider"><span><?= $msgDate ?></span></div>
                    <?php endif; ?>
                <div class="message-wrapper <?= $msg['sender_id']==$_SESSION['user_id'] ? 'sent' : 'received' ?>">
                    <?php if ($msg['sender_id'] != $_SESSION['user_id']): ?>
                    <img src="<?= UPLOADS_URL ?>/profiles/<?= $msg['sender_photo'] ?? 'default_avatar.png' ?>" alt="" class="msg-avatar"
                         onerror="this.src='<?= ASSETS_URL ?>/images/default_avatar.png'">
                    <?php endif; ?>
                    <div class="message-bubble-wrapper">
                        <?php if ($msg['is_ai_reply']): ?><div class="ai-badge"><i class="fas fa-robot"></i> AI Reply</div><?php endif; ?>
                        <div class="message-bubble"><p><?= nl2br(htmlspecialchars($msg['message'])) ?></p></div>
                        <span class="msg-time"><?= date('h:i A', strtotime($msg['created_at'])) ?></span>
                    </div>
                </div>
                <?php endforeach; endif; ?>
        </div>

        <div class="chat-input-area">
            <div class="chat-input-wrapper">
                <input type="text" id="messageInput" placeholder="Type a message..."
                       onkeypress="if(event.key==='Enter') sendMessage()">
                <button class="chat-send-btn" onclick="sendMessage()"><i class="fas fa-paper-plane"></i></button>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</main></div>

<script>
const CURRENT_USER_ID = <?= $_SESSION['user_id'] ?>;
const CONTACT_ID = <?= $contactId ?>;
const BASE_URL = '<?= BASE_URL ?>';
let lastMessageId = <?= !empty($conversation) ? end($conversation)['id'] : 0 ?>;

function sendMessage() {
    const input = document.getElementById('messageInput');
    const message = input.value.trim();
    if (!message || !CONTACT_ID) return;
    input.value = '';
    fetch(BASE_URL + '/api/messages.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({action: 'send', receiver_id: CONTACT_ID, message: message})
    }).then(r => r.json()).then(data => {
        if (data.success) {
            appendMessage(message, true, data.id);
            lastMessageId = data.id;
        }
    });
}

function appendMessage(text, isSent, id, isAI = false) {
    const container = document.getElementById('chatMessages');
    const div = document.createElement('div');
    div.className = 'message-wrapper ' + (isSent ? 'sent' : 'received');
    div.innerHTML = `<div class="message-bubble-wrapper">${isAI ? '<div class="ai-badge"><i class="fas fa-robot"></i> AI Reply</div>' : ''}<div class="message-bubble"><p>${text.replace(/\n/g,'<br>')}</p></div><span class="msg-time">Just now</span></div>`;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}

function toggleNewChat() {
    const p = document.getElementById('newChatPanel');
    p.style.display = p.style.display === 'none' ? 'block' : 'none';
}

const chatMessages = document.getElementById('chatMessages');
if (chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;

if (CONTACT_ID) {
    setInterval(() => {
        fetch(BASE_URL + '/api/messages.php?action=poll&contact_id=' + CONTACT_ID + '&last_id=' + lastMessageId)
            .then(r => r.json()).then(data => {
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(msg => {
                        if (msg.sender_id != CURRENT_USER_ID) {
                            appendMessage(msg.message, false, msg.id, msg.is_ai_reply == 1);
                            lastMessageId = msg.id;
                        }
                    });
                }
            });
    }, 3000);
}
</script>
</body></html>
