
<?php

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../../controllers/UserController.php";

header("Content-Type: application/json; charset=UTF-8");

// Allow PUT requests only
if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Only PUT requests are allowed"
    ]);

    exit;
}

// Get user ID
$id = $_GET["id"] ?? "";

if (!ctype_digit((string)$id) || (int)$id <= 0) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Valid user ID is required"
    ]);

    exit;
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input) || empty($input)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Valid JSON data is required"
    ]);

    exit;
}

try {
    $controller = new UserController($pdo);

    $result = $controller->updateUser((int)$id, $input);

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
