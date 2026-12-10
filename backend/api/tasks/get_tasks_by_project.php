<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/TaskController.php";

try {
    if (
        !isset($_GET["project_id"]) ||
        !filter_var($_GET["project_id"], FILTER_VALIDATE_INT) ||
        $_GET["project_id"] <= 0
    ) {
        sendResponse(false, "A valid project ID is required", null, 400);
    }

    $controller = new TaskController($pdo);

    $tasks = $controller->getTasksByProject($_GET["project_id"]);

    sendResponse(true, "Project tasks retrieved successfully", $tasks, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve project tasks", null, 500);
}
