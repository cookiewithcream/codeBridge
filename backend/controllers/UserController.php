
<?php

require_once __DIR__ . "/../models/User.php";

class UserController
{
    private $pdo;
    private $userModel;

    public function __construct($db)
    {
        $this->pdo = $db;
        $this->userModel = new User($db);
    }

    // Get all users
    public function getUsers()
    {
        $users = $this->userModel->getAll();

        return [
            "success" => true,
            "message" => "Users retrieved successfully",
            "data" => $users
        ];
    }

    // Get one user
    public function getUser($id)
    {
        $user = $this->userModel->getById($id);

        if (!$user) {
            http_response_code(404);

            return [
                "success" => false,
                "message" => "User not found"
            ];
        }

        return [
            "success" => true,
            "message" => "User retrieved successfully",
            "data" => $user
        ];
    }

    // Create user
    public function createUser($data)
    {
        $requiredFields = [
            "username",
            "email",
            "password",
            "display_name"
        ];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) ||
                !is_string($data[$field]) ||
                trim($data[$field]) === "") {

                http_response_code(400);

                return [
                    "success" => false,
                    "message" => "All fields are required"
                ];
            }
        }

        $data["username"] = trim($data["username"]);
        $data["email"] = trim($data["email"]);
        $data["display_name"] = trim($data["display_name"]);

        // Validate email
        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);

            return [
                "success" => false,
                "message" => "Invalid email address"
            ];
        }

        // Validate password
        if (strlen($data["password"]) < 8) {
            http_response_code(400);

            return [
                "success" => false,
                "message" => "Password must be at least 8 characters"
            ];
        }

        // Check duplicate email
        if ($this->userModel->emailExists($data["email"])) {
            http_response_code(409);

            return [
                "success" => false,
                "message" => "Email already exists"
            ];
        }

        // Hash password
        $data["password_hash"] = password_hash(
            $data["password"],
            PASSWORD_DEFAULT
        );

        // Create user
        $created = $this->userModel->create($data);

        if (!$created) {
            http_response_code(500);

            return [
                "success" => false,
                "message" => "Failed to create user"
            ];
        }

        $id = $this->pdo->lastInsertId();
        $user = $this->userModel->getById($id);

        http_response_code(201);

        return [
            "success" => true,
            "message" => "User created successfully",
            "data" => $user
        ];
    }

    // Update user
    public function updateUser($id, $data)
    {
        // Check if user exists
        $user = $this->userModel->getById($id);

        if (!$user) {
            http_response_code(404);

            return [
                "success" => false,
                "message" => "User not found"
            ];
        }

        // Check allowed fields
        $allowedFields = [
            "username",
            "email",
            "display_name"
        ];

        $updates = [];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                if (!is_string($data[$field]) ||
                    trim($data[$field]) === "") {

                    http_response_code(400);

                    return [
                        "success" => false,
                        "message" => "$field cannot be empty"
                    ];
                }

                $updates[$field] = trim($data[$field]);
            }
        }

        if (empty($updates)) {
            http_response_code(400);

            return [
                "success" => false,
                "message" => "No valid fields to update"
            ];
        }

        // Validate email
        if (isset($updates["email"])) {

            if (!filter_var($updates["email"], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);

                return [
                    "success" => false,
                    "message" => "Invalid email address"
                ];
            }

            // Check duplicate email
            if ($this->userModel->emailExistsForOtherUser(
                $updates["email"],
                $id
            )) {
                http_response_code(409);

                return [
                    "success" => false,
                    "message" => "Email already exists"
                ];
            }
        }

        // Update database
        $updated = $this->userModel->update($id, $updates);

        if (!$updated) {
            http_response_code(500);

            return [
                "success" => false,
                "message" => "Failed to update user"
            ];
        }

        return [
            "success" => true,
            "message" => "User updated successfully",
            "data" => $this->userModel->getById($id)
        ];
    }

    // Soft delete user
    public function deleteUser($id)
    {
        // Check if user exists
        $user = $this->userModel->getById($id);

        if (!$user) {
            http_response_code(404);

            return [
                "success" => false,
                "message" => "User not found"
            ];
        }

        // Soft delete user
        $deleted = $this->userModel->delete($id);

        if (!$deleted) {
            http_response_code(500);

            return [
                "success" => false,
                "message" => "Failed to deactivate user"
            ];
        }

        return [
            "success" => true,
            "message" => "User deactivated successfully"
        ];
    }
}
