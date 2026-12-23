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
     * Increment failed login attempts.
     * Lock the account for 30 seconds on the third consecutive failure.
     * locked_until is assigned first so the CASE uses the old attempt count.
     */
    public function incrementFailedLoginAttempts($userId)
    {
        $sql = "UPDATE lab_users
                SET locked_until = CASE
                        WHEN COALESCE(failed_login_attempts, 0) + 1 >= 3
                        THEN DATE_ADD(NOW(), INTERVAL 30 SECOND)
                        ELSE NULL
                    END,
                    failed_login_attempts =
                        COALESCE(failed_login_attempts, 0) + 1
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);

        return $this->getFailedLoginAttempts($userId);
    }
    /**
     * Get failed login attempt information.
     */
    public function getFailedLoginAttempts($userId)
    {
        $sql = "SELECT
                    failed_login_attempts,
                    failed_login_notified_at,
                    locked_until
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
                failed_login_notified_at = NULL,
                locked_until = NULL
            WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':id' => $userId
        ]);
    }
    /**
     * Reset the attempt counter and notification marker after cooldown expires.
     */
    public function resetExpiredLoginLock($userId)
    {
        $sql = "UPDATE lab_users
                SET failed_login_attempts = 0,
                    failed_login_notified_at = NULL,
                    locked_until = NULL
                WHERE id = :id
                AND locked_until IS NOT NULL
                AND locked_until <= NOW()";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([':id' => $userId]);
    }


    /**
     * Find an active user by registered email
     */
    public function findActiveUserByEmail($email)
    {
        try {
            $sql = "SELECT
                    id,
                    full_name,
                    username,
                    email,
                    is_active
                FROM lab_users
                WHERE TRIM(email) = :email
                AND is_active = 1
                LIMIT 1";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':email' => trim($email)
            ]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            error_log(
                "PASSWORD RESET: Email lookup " .
                    ($user ? "SUCCESS" : "NO ACTIVE ACCOUNT FOUND")
            );

            return $user;
        } catch (PDOException $e) {
            error_log(
                "PASSWORD RESET EMAIL LOOKUP ERROR: " .
                    $e->getMessage()
            );

            return false;
        }
    }

    /**
     * Invalidate previous unused reset tokens
     */
    public function invalidateOldResetTokens($userId)
    {
        $sql = "UPDATE lab_password_resets
            SET used_at = NOW()
            WHERE user_id = :user_id
            AND used_at IS NULL";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':user_id' => $userId
        ]);
    }

    /**
     * Create password reset request
     */
    public function createPasswordReset($userId, $tokenHash)
    {
        try {
            $sql = "INSERT INTO lab_password_resets
                (user_id, token_hash, expires_at)
                VALUES
                (:user_id, :token_hash,
                 DATE_ADD(NOW(), INTERVAL 30 MINUTE))";

            $stmt = $this->conn->prepare($sql);

            $result = $stmt->execute([
                ':user_id' => $userId,
                ':token_hash' => $tokenHash
            ]);

            error_log(
                "PASSWORD RESET: Token insertion " .
                    ($result ? "SUCCESS" : "FAILED")
            );

            return $result;
        } catch (PDOException $e) {
            error_log(
                "PASSWORD RESET INSERT ERROR: " .
                    $e->getMessage()
            );

            return false;
        }
    }

    /**
     * Find valid password reset token
     */
    public function findValidResetToken($tokenHash)
    {
        $sql = "SELECT
                pr.id AS reset_id,
                pr.user_id,
                u.email,
                u.full_name
            FROM lab_password_resets pr
            INNER JOIN lab_users u
                ON u.id = pr.user_id
            WHERE pr.token_hash = :token_hash
            AND pr.expires_at > NOW()
            AND pr.used_at IS NULL
            AND u.is_active = 1
            LIMIT 1";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':token_hash' => $tokenHash
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update password and consume reset token atomically
     */
    public function resetPassword($resetId, $userId, $hashedPassword)
    {
        try {

            $this->conn->beginTransaction();

            // Lock and validate reset token
            $sql = "SELECT id
                FROM lab_password_resets
                WHERE id = :reset_id
                AND user_id = :user_id
                AND expires_at > NOW()
                AND used_at IS NULL
                FOR UPDATE";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':reset_id' => $resetId,
                ':user_id' => $userId
            ]);

            if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->conn->rollBack();
                return false;
            }

            // Update password
            $sql = "UPDATE lab_users
                SET password = :password
                WHERE id = :user_id
                AND is_active = 1";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':password' => $hashedPassword,
                ':user_id' => $userId
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->conn->rollBack();
                return false;
            }

            // Mark token as used
            $sql = "UPDATE lab_password_resets
                SET used_at = NOW()
                WHERE id = :reset_id";

            $stmt = $this->conn->prepare($sql);

            $stmt->execute([
                ':reset_id' => $resetId
            ]);

            // Invalidate any other outstanding tokens
            $this->invalidateOldResetTokens($userId);

            $this->conn->commit();

            return true;
        } catch (PDOException $e) {

            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            error_log("Password reset error: " . $e->getMessage());

            return false;
        }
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

    /**
     * Return whether the account is locked and the remaining cooldown seconds.
     */
    public function getLoginLockStatus($userId)
    {
        $sql = "SELECT
                    failed_login_attempts,
                    locked_until,
                    CASE
                        WHEN locked_until > NOW() THEN 1
                        ELSE 0
                    END AS is_locked,
                    CASE
                        WHEN locked_until > NOW()
                        THEN GREATEST(
                            1,
                            TIMESTAMPDIFF(SECOND, NOW(), locked_until)
                        )
                        ELSE 0
                    END AS remaining_seconds
                FROM lab_users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $userId]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}