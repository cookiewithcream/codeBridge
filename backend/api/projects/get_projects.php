<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../config/bootstrap.php";
require_once __DIR__ . "/../../controllers/ProjectController.php";

try {
    $controller = new ProjectController($pdo);
    $projects = $controller->getProjects();

    sendResponse(
        true,
        "Projects retrieved successfully",
        $projects,
        200
    );

} catch (PDOException $e) {
    sendResponse(
        false,
        "Failed to retrieve projects",
        null,
        500
    );
}
