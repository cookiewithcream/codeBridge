
<?php

require_once __DIR__ . "/../../config/database.php";

header("Content-Type: application/json; charset=UTF-8");

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Only POST requests are allowed"
    ]);

    exit;
}

// Read JSON data
$input = json_decode(file_get_contents("php://input"), true);

// Validate required fields
$username = trim($input["username"] ?? "");
$email = trim($input["email"] ?? "");
$password = $input["password"] ?? "";
$display_name = trim($input["display_name"] ?? "");

if ($username === "" || $email === "" || $password === "" || $display_name === "") {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);

    exit;
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid email address"
    ]);

    exit;
}

// Validate password length
if (strlen($password) < 8) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Password must be at least 8 characters"
    ]);

    exit;
}

try {

    // Check if email already exists
    $check = $pdo->prepare(
        "SELECT user_id FROM app_users WHERE email = :email"
    );

    $check->execute(["email" => $email]);

    if ($check->fetch()) {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "Email already exists"
        ]);

        exit;
    }

    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $sql = "INSERT INTO app_users
            (username, email, password_hash, display_name, role, account_type)
            VALUES
            (:username, :email, :password_hash, :display_name, 'learner', 'real')";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        "username" => $username,
        "email" => $email,
        "password_hash" => $password_hash,
        "display_name" => $display_name
    ]);

    http_response_code(201);

    echo json_encode([
        "success" => true,
        "message" => "User created successfully",
        "data" => [
            "user_id" => $pdo->lastInsertId(),
            "username" => $username,
            "email" => $email,
            "display_name" => $display_name,
            "role" => "learner",
            "account_type" => "real"
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Failed to create user"
    ]);

}
