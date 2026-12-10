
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

    // Validate user ID
    $id = $_GET["id"] ?? "";

    if (!ctype_digit((string)$id) || (int)$id <= 0) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Valid user ID is required"
        ]);

        exit;
    }

    // Create controller
    $controller = new UserController($pdo);

    // Get user
    $result = $controller->getUser((int)$id);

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
