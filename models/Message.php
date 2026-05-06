<?php
require_once __DIR__ . '/../config/database.php';

class Message {
    private $conn;
    private $table = 'messages';

    public function __construct($db) {
        $this->conn = $db;
    }

    public function send($sender_id, $receiver_id, $message, $is_ai = 0, $attachment = null) {
        $query = "INSERT INTO " . $this->table . " (sender_id, receiver_id, message, is_ai_reply, attachment)
                  VALUES (:sender_id, :receiver_id, :message, :is_ai_reply, :attachment)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sender_id', $sender_id);
        $stmt->bindParam(':receiver_id', $receiver_id);
        $stmt->bindParam(':message', $message);
        $stmt->bindParam(':is_ai_reply', $is_ai);
        $stmt->bindParam(':attachment', $attachment);
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getConversation($user1_id, $user2_id) {
        $query = "SELECT m.*, 
                         su.name as sender_name, su.profile_photo as sender_photo,
                         ru.name as receiver_name
                  FROM " . $this->table . " m
                  JOIN users su ON m.sender_id = su.id
                  JOIN users ru ON m.receiver_id = ru.id
                  WHERE (m.sender_id = :user1 AND m.receiver_id = :user2)
                     OR (m.sender_id = :user2b AND m.receiver_id = :user1b)
                  ORDER BY m.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user1', $user1_id);
        $stmt->bindParam(':user2', $user2_id);
        $stmt->bindParam(':user1b', $user1_id);
        $stmt->bindParam(':user2b', $user2_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getContacts($user_id) {
        $query = "SELECT DISTINCT 
                    CASE WHEN m.sender_id = :user_id THEN m.receiver_id ELSE m.sender_id END as contact_id,
                    u.name as contact_name, u.profile_photo as contact_photo, u.role as contact_role,
                    (SELECT message FROM messages WHERE (sender_id = :user_id2 AND receiver_id = contact_id) OR (sender_id = contact_id AND receiver_id = :user_id3) ORDER BY created_at DESC LIMIT 1) as last_message,
                    (SELECT created_at FROM messages WHERE (sender_id = :user_id4 AND receiver_id = contact_id) OR (sender_id = contact_id AND receiver_id = :user_id5) ORDER BY created_at DESC LIMIT 1) as last_message_time,
                    (SELECT COUNT(*) FROM messages WHERE sender_id = contact_id AND receiver_id = :user_id6 AND is_read = 0) as unread_count
                  FROM " . $this->table . " m
                  JOIN users u ON u.id = CASE WHEN m.sender_id = :user_id7 THEN m.receiver_id ELSE m.sender_id END
                  WHERE m.sender_id = :user_id8 OR m.receiver_id = :user_id9
                  ORDER BY last_message_time DESC";
        $stmt = $this->conn->prepare($query);
        for ($i = 2; $i <= 9; $i++) {
            $stmt->bindParam(':user_id' . $i, $user_id);
        }
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function markAsRead($sender_id, $receiver_id) {
        $query = "UPDATE " . $this->table . " SET is_read = 1 
                  WHERE sender_id = :sender_id AND receiver_id = :receiver_id AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sender_id', $sender_id);
        $stmt->bindParam(':receiver_id', $receiver_id);
        return $stmt->execute();
    }

    public function getUnreadCount($user_id) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " 
                  WHERE receiver_id = :user_id AND is_read = 0 AND is_ai_reply = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    public function getNewMessages($user_id, $contact_id, $last_id) {
        $query = "SELECT m.*, su.name as sender_name, su.profile_photo as sender_photo
                  FROM " . $this->table . " m
                  JOIN users su ON m.sender_id = su.id
                  WHERE ((m.sender_id = :user_id AND m.receiver_id = :contact_id)
                     OR (m.sender_id = :contact_id2 AND m.receiver_id = :user_id2))
                  AND m.id > :last_id
                  ORDER BY m.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':contact_id', $contact_id);
        $stmt->bindParam(':contact_id2', $contact_id);
        $stmt->bindParam(':user_id2', $user_id);
        $stmt->bindParam(':last_id', $last_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
