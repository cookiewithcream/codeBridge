<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/TaskController.php";

try {
    $controller = new TaskController($pdo);

    $tasks = $controller->getTasks();

    sendResponse(true, "Tasks retrieved successfully", $tasks, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve tasks", null, 500);
}
