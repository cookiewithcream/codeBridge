
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../controllers/UserController.php";

header("Content-Type: application/json; charset=UTF-8");

// Allow GET requests only
if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Only GET requests are allowed"
    ]);

    exit;
}

try {
    // Create controller
    $controller = new UserController($pdo);

    // Get all users
    $result = $controller->getUsers();

    echo json_encode(
        $result,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}
