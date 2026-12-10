<?php

require_once __DIR__ . "/../models/Message.php";

class MessageController
{
    private $messageModel;

    public function __construct($db)
    {
        $this->messageModel = new Message($db);
    }

    // Get all messages
    public function getMessages()
    {
        return $this->messageModel->getAll();
    }

    // Get conversation between two users
    public function getConversation($user1, $user2)
    {
        return $this->messageModel->getConversation($user1, $user2);
    }

    // Get one message
    public function getMessage($id)
    {
        return $this->messageModel->getById($id);
    }
}
