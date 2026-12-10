<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/MessageController.php";

try {
    $controller = new MessageController($pdo);

    $messages = $controller->getMessages();

    sendResponse(true, "Messages retrieved successfully", $messages, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve messages", null, 500);
}
