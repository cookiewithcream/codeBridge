<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/MessageController.php";

try {
    if (
        !isset($_GET["id"]) ||
        !filter_var($_GET["id"], FILTER_VALIDATE_INT) ||
        $_GET["id"] <= 0
    ) {
        sendResponse(false, "A valid message ID is required", null, 400);
    }

    $controller = new MessageController($pdo);

    $message = $controller->getMessage($_GET["id"]);

    if (!$message) {
        sendResponse(false, "Message not found", null, 404);
    }

    sendResponse(true, "Message retrieved successfully", $message, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve message", null, 500);
}
