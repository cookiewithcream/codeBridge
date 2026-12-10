
<?php

class User
{
    private $pdo;

    // Receive database connection
    public function __construct($db)
    {
        $this->pdo = $db;
    }

    // Get all users
    public function getAll()
    {$sql = "SELECT user_id, username, email,
               display_name, role, account_type, created_at
        FROM app_users
        WHERE is_deleted = 0";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Get user by ID
    public function getById($id)
    {
        $sql = "SELECT user_id, username, email,
               display_name, role, account_type, created_at
        FROM app_users
        WHERE user_id = :id
        AND is_deleted = 0";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["id" => $id]);

        return $stmt->fetch();
    }

    // Create user
    public function create($data)
    {
        $sql = "INSERT INTO app_users
                (username, email, password_hash, display_name,
                 role, account_type)
                VALUES
                (:username, :email, :password_hash, :display_name,
                 'learner', 'real')";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            "username" => $data["username"],
            "email" => $data["email"],
            "password_hash" => $data["password_hash"],
            "display_name" => $data["display_name"]
        ]);
    }

    // Update user
    public function update($id, $data)
    {
        $allowedFields = ["username", "email", "display_name"];
        $updates = [];

        foreach ($allowedFields as $field) {
            if (array_key_exists($field, $data)) {
                $updates[$field] = $data[$field];
            }
        }

        if (empty($updates)) {
            return false;
        }

        $setParts = [];

        foreach ($updates as $field => $value) {
            $setParts[] = "$field = :$field";
        }

        $sql = "UPDATE app_users SET " .
               implode(", ", $setParts) .
               " WHERE user_id = :id AND is_deleted = 0";

        $stmt = $this->pdo->prepare($sql);

        $updates["id"] = $id;

        return $stmt->execute($updates);
    }

    // Delete user
    
    // Soft delete user
    public function delete($id)
    {
        $sql = "UPDATE app_users
                SET is_deleted = 1
                WHERE user_id = :id
                AND is_deleted = 0";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute(["id" => $id])
            && $stmt->rowCount() > 0;
    }


// Check if email already exists
    public function emailExists($email)
    {
        $sql = "SELECT user_id FROM app_users WHERE email = :email";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(["email" => $email]);

        return $stmt->fetch() !== false;
    }

    // Check if email belongs to another user
    public function emailExistsForOtherUser($email, $id)
    {
        $sql = "SELECT user_id
                FROM app_users
                WHERE email = :email
                AND user_id != :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            "email" => $email,
            "id" => $id
        ]);

        return $stmt->fetch() !== false;
    }


}
