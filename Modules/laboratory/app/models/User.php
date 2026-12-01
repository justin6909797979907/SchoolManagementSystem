<?php

require_once __DIR__ . '/../../config/Database.php';

class User
{
    private $conn;
    private $table = "lab_users";

    public function __construct()
    {
        $this->conn = Database::connect();
    }

    // GET ACTIVE USERS
    public function getAll()
    {
        $sql = "SELECT
                    id,
                    employee_id,
                    full_name,
                    username,
                    email,
                    role,
                    profile_picture,
                    is_active,
                    last_login,
                    created_at
                FROM {$this->table}
                WHERE is_active = 1
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET INACTIVE USERS
    public function getInactiveUsers()
    {
        $sql = "SELECT
                    id,
                    employee_id,
                    full_name,
                    username,
                    email,
                    role,
                    profile_picture,
                    is_active,
                    last_login,
                    created_at
                FROM {$this->table}
                WHERE is_active = 0
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // GET USER BY ID
    public function getById($id)
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => (int) $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // CHECK IF USERNAME EXISTS
    public function usernameExists($username, $excludeId = null)
    {
        $sql = "SELECT COUNT(*)
                FROM {$this->table}
                WHERE username = :username";

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
        }

        $stmt = $this->conn->prepare($sql);

        $params = [':username' => $username];

        if ($excludeId !== null) {
            $params[':exclude_id'] = (int) $excludeId;
        }

        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    // CHECK IF EMAIL EXISTS
    public function emailExists($email, $excludeId = null)
    {
        $sql = "SELECT COUNT(*)
                FROM {$this->table}
                WHERE email = :email";

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
        }

        $stmt = $this->conn->prepare($sql);

        $params = [':email' => $email];

        if ($excludeId !== null) {
            $params[':exclude_id'] = (int) $excludeId;
        }

        $stmt->execute($params);

        return $stmt->fetchColumn() > 0;
    }

    // CREATE USER
    public function create($data)
    {
        $sql = "INSERT INTO {$this->table}
                (
                    employee_id,
                    full_name,
                    username,
                    email,
                    password,
                    role,
                    is_active
                )
                VALUES
                (
                    :employee_id,
                    :full_name,
                    :username,
                    :email,
                    :password,
                    :role,
                    1
                )";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':employee_id' => !empty($data['employee_id'])
                ? trim($data['employee_id'])
                : null,

            ':full_name' => trim($data['full_name']),
            ':username' => trim($data['username']),
            ':email' => trim($data['email']),

            ':password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),

            ':role' => $data['role']
        ]);
    }

    // UPDATE USER
    // If password is empty, the existing password remains unchanged.
    public function update($id, $data)
    {
        $params = [
            ':id' => (int) $id,

            ':employee_id' => !empty($data['employee_id'])
                ? trim($data['employee_id'])
                : null,

            ':full_name' => trim($data['full_name']),
            ':username' => trim($data['username']),
            ':email' => trim($data['email']),
            ':role' => $data['role']
        ];

        $sql = "UPDATE {$this->table}
                SET
                    employee_id = :employee_id,
                    full_name = :full_name,
                    username = :username,
                    email = :email,
                    role = :role";

        // Update password only when a new password is provided.
        if (!empty($data['password'])) {
            $sql .= ", password = :password";

            $params[':password'] = password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            );
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($params);
    }

    // UPDATE USER PASSWORD SEPARATELY
    public function updatePassword($id, $password)
    {
        $sql = "UPDATE {$this->table}
                SET password = :password
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            ':id' => (int) $id
        ]);
    }

    // DEACTIVATE USER
    public function deactivate($id)
    {
        $sql = "UPDATE {$this->table}
                SET is_active = 0
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => (int) $id]);
    }

    // ACTIVATE USER
    public function activate($id)
    {
        $sql = "UPDATE {$this->table}
                SET is_active = 1
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => (int) $id]);
    }

    // DELETE USER PERMANENTLY
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => (int) $id]);
    }
}