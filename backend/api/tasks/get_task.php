<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/TaskController.php";

try {
    if (
        !isset($_GET["id"]) ||
        !filter_var($_GET["id"], FILTER_VALIDATE_INT) ||
        $_GET["id"] <= 0
    ) {
        sendResponse(false, "A valid task ID is required", null, 400);
    }

    $controller = new TaskController($pdo);

    $task = $controller->getTask($_GET["id"]);

    if (!$task) {
        sendResponse(false, "Task not found", null, 404);
    }

    sendResponse(true, "Task retrieved successfully", $task, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve task", null, 500);
}
