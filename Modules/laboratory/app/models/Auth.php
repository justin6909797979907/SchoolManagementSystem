<?php

require_once __DIR__ . '/../../config/Database.php';

class Auth
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::connect();
    }

    /**
     * Find user by username
     */
    public function findByUsername($username)
    {
        $sql = "SELECT *
                FROM lab_users
                WHERE username = :username
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':username' => $username
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Verify user password
     */
    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }

    /**
     * Update user's last login
     */
    public function updateLastLogin($userId)
    {
        $sql = "UPDATE lab_users
                SET last_login = NOW()
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $userId
        ]);
    }

    /**
     * Find user by ID
     */
    public function findById($userId)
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
                FROM lab_users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $userId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * Increment failed login attempts
     */
    public function incrementFailedLoginAttempts($userId)
    {
        $sql = "UPDATE lab_users
            SET failed_login_attempts = failed_login_attempts + 1
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);

        return $this->getFailedLoginAttempts($userId);
    }

    /**
     * Get failed login attempt information
     */
    public function getFailedLoginAttempts($userId)
    {
        $sql = "SELECT failed_login_attempts,
                   failed_login_notified_at
            FROM lab_users
            WHERE id = :id
            LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mark email notification as sent
     */
    public function markFailedLoginNotificationSent($userId)
    {
        $sql = "UPDATE lab_users
            SET failed_login_notified_at = NOW()
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $userId]);
    }

    /**
     * Reset failed login attempts after successful login
     */
    public function resetFailedLoginAttempts($userId)
    {
        $sql = "UPDATE lab_users
            SET failed_login_attempts = 0,
                failed_login_notified_at = NULL
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $userId]);
    }

    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Clear all session data
        $_SESSION = [];

        // Remove session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Destroy session
        session_destroy();

        // Redirect to login
        header("Location: " . BASE_URL . "/login");
        exit;
    }
}
