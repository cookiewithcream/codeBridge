<?php

class Message
{
    private $pdo;

    public function __construct($db)
    {
        $this->pdo = $db;
    }

    // Get all messages
    public function getAll()
    {
        $sql = "SELECT
                    message_id,
                    sender_user_id,
                    receiver_user_id,
                    message_text,
                    created_at,
                    demo_record
                FROM messages
                ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get messages between two users
    // Get messages between two users
public function getConversation($user1, $user2)
{
    $sql = "SELECT
                message_id,
                sender_user_id,
                receiver_user_id,
                message_text,
                created_at,
                demo_record
            FROM messages
            WHERE
                (sender_user_id = :sender1 AND receiver_user_id = :receiver1)
                OR
                (sender_user_id = :sender2 AND receiver_user_id = :receiver2)
            ORDER BY created_at ASC";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        "sender1" => $user1,
        "receiver1" => $user2,
        "sender2" => $user2,
        "receiver2" => $user1
    ]);

    return $stmt->fetchAll();
}

    // Get one message by ID
    public function getById($id)
    {
        $sql = "SELECT
                    message_id,
                    sender_user_id,
                    receiver_user_id,
                    message_text,
                    created_at,
                    demo_record
                FROM messages
                WHERE message_id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }
}
