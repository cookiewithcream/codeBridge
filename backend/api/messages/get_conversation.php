<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/MessageController.php";

try {
    if (
        !isset($_GET["user1"], $_GET["user2"]) ||
        !filter_var($_GET["user1"], FILTER_VALIDATE_INT) ||
        !filter_var($_GET["user2"], FILTER_VALIDATE_INT) ||
        $_GET["user1"] <= 0 ||
        $_GET["user2"] <= 0 ||
        $_GET["user1"] == $_GET["user2"]
    ) {
        sendResponse(false, "Two different valid user IDs are required", null, 400);
    }

    $controller = new MessageController($pdo);

    $messages = $controller->getConversation(
        $_GET["user1"],
        $_GET["user2"]
    );

    sendResponse(true, "Conversation retrieved successfully", $messages, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve conversation", null, 500);
}
