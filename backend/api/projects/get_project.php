<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/ProjectController.php";

try {
    if (
        !isset($_GET["id"]) ||
        !filter_var($_GET["id"], FILTER_VALIDATE_INT) ||
        $_GET["id"] <= 0
    ) {
        sendResponse(false, "A valid project ID is required", null, 400);
    }

    $controller = new ProjectController($pdo);
    $project = $controller->getProject($_GET["id"]);

    if (!$project) {
        sendResponse(false, "Project not found", null, 404);
    }

    sendResponse(true, "Project retrieved successfully", $project, 200);

} catch (PDOException $e) {
    sendResponse(false, "Failed to retrieve project", null, 500);
}
