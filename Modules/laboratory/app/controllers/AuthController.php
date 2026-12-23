<?php

require_once __DIR__ . '/../models/Auth.php';
require_once __DIR__ . '/../helpers/MailHelper.php';

class AuthController
{
    private $auth;

    public function __construct()
    {
        $this->auth = new Auth();
    }

    /**
     * Process login with 3 failed attempts and 30-second cooldown
     */

public function login()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: " . BASE_URL . "/login");
        exit;
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate empty fields
    if ($username === '' || $password === '') {

        $_SESSION['login_error'] =
            "Please enter your username and password.";

        $_SESSION['old_username'] = $username;

        header("Location: " . BASE_URL . "/login");
        exit;
    }

    // Find account
    $user = $this->auth->findByUsername($username);

    // Account does not exist
    if (!$user) {

        $_SESSION['login_error'] =
            "Invalid username or password.";

        $_SESSION['old_username'] = $username;

        header("Location: " . BASE_URL . "/login");
        exit;
    }

    // Check inactive account
    if ((int) $user['is_active'] !== 1) {

        $_SESSION['login_error'] =
            "Your account is inactive. Please contact the administrator.";

        $_SESSION['old_username'] = $username;

        header("Location: " . BASE_URL . "/login");
        exit;
    }

    // Reset expired cooldown
    $this->auth->resetExpiredLoginLock($user['id']);

    // Check active cooldown BEFORE password verification
    $lock = $this->auth->getLoginLockStatus($user['id']);

    if ((int) $lock['is_locked'] === 1) {

        $remaining = max(1, (int) $lock['remaining_seconds']);

        $_SESSION['login_error'] =
            "Too many failed login attempts. Your account is temporarily locked.";

        $_SESSION['login_cooldown'] = $remaining;
        $_SESSION['old_username'] = $username;

        header("Location: " . BASE_URL . "/login");
        exit;
    }

    // Verify password
    if (!$this->auth->verifyPassword(
        $password,
        $user['password']
    )) {

        // Increment failed login attempts
        $attemptData =
            $this->auth->incrementFailedLoginAttempts($user['id']);

        $attempts = (int) $attemptData['failed_login_attempts'];

        // Send email notification after 3 failed attempts
        if (
            $attempts >= 3 &&
            empty($attemptData['failed_login_notified_at'])
        ) {

            $emailSent = sendFailedLoginNotification($user);

            // Mark notification only when email succeeds
            if ($emailSent) {

                $this->auth->markFailedLoginNotificationSent(
                    $user['id']
                );
            }
        }

        // Check if cooldown has started
        $lock = $this->auth->getLoginLockStatus($user['id']);

        if ((int) $lock['is_locked'] === 1) {

            $remaining = max(1, (int) $lock['remaining_seconds']);

            $_SESSION['login_error'] =
                "Too many failed login attempts. Your account is temporarily locked.";

            // IMPORTANT: Pass countdown to login page
            $_SESSION['login_cooldown'] = $remaining;

        } else {

            $remainingAttempts = max(0, 3 - $attempts);

            $_SESSION['login_error'] =
                "Invalid username or password. You have "
                . $remainingAttempts
                . " attempt(s) remaining.";

            // Remove any previous countdown
            unset($_SESSION['login_cooldown']);
        }

        $_SESSION['old_username'] = $username;

        header("Location: " . BASE_URL . "/login");
        exit;
    }

    // Successful login: reset all failed login tracking
    $this->auth->resetFailedLoginAttempts($user['id']);

    // Clear cooldown session
    unset($_SESSION['login_cooldown']);

    // Regenerate session ID
    session_regenerate_id(true);

    // Store authenticated user information
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_email'] = $user['email'];

    // Update last login
    $this->auth->updateLastLogin($user['id']);

    // Redirect to home
    header("Location: " . BASE_URL);
    exit;
}




    /**
     * Display forgot password page
     */
    public function forgotPassword()
    {
        if (!empty($_SESSION['user_id'])) {
            header("Location: " . BASE_URL);
            exit;
        }

        $_SESSION['password_reset_csrf'] =
            bin2hex(random_bytes(32));

        require __DIR__ . '/../views/auth/forgot-password.php';
    }


    /**
     * Process forgot password request
     */
    public function sendPasswordReset()
    {
        error_log("FORGOT PASSWORD: sendPasswordReset() reached.");

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        require_once __DIR__ . '/../helpers/MailHelper.php';

        $csrf = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['password_reset_csrf']) ||
            !hash_equals($_SESSION['password_reset_csrf'], $csrf)
        ) {
            $_SESSION['forgot_message'] =
                "Your request could not be processed. Please try again.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        // One-time form token
        unset($_SESSION['password_reset_csrf']);

        $email = trim($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $_SESSION['forgot_message'] =
                "Please enter a valid email address.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        // Find active account
        $user = $this->auth->findActiveUserByEmail($email);
        error_log("RESET DEBUG: Submitted email = " . $email);
        error_log("RESET DEBUG: User found = " . ($user ? "YES" : "NO"));

        if (!$user) {
            error_log("FORGOT PASSWORD: No active account found for submitted email.");
        } else {
            error_log("FORGOT PASSWORD: Active account found. User ID: " . $user['id']);
        }

        // Use a generic response whether account exists or not
        $_SESSION['forgot_message'] =
            "If an active account is associated with that email address, " .
            "a password reset link will be sent shortly.";

        if ($user) {

            try {

                // Generate secure random token
                $token = bin2hex(random_bytes(32));

                // Store only the SHA-256 hash
                $tokenHash = hash('sha256', $token);

                // Invalidate previous reset requests
                $this->auth->invalidateOldResetTokens($user['id']);

                // Create new reset request
                $created = $this->auth->createPasswordReset(
                    $user['id'],
                    $tokenHash
                );
                error_log("RESET DEBUG: Attempting database insert for user ID " . $user['id']);

                if ($created) {
                    error_log("FORGOT PASSWORD: Reset token successfully inserted.");
                } else {
                    error_log("FORGOT PASSWORD: Reset token insertion FAILED.");
                }

                if ($created) {

                    // Construct reset URL
                    $resetLink =
                        'http://localhost' .
                        BASE_URL .
                        '/reset-password?token=' .
                        urlencode($token);

                    // Send email
                    $sent = sendPasswordResetEmail(
                        $user,
                        $resetLink
                    );

                    if (!$sent) {
                        // Invalidate token if email delivery fails
                        $this->auth->invalidateOldResetTokens(
                            $user['id']
                        );

                        error_log(
                            "Password reset email could not be sent."
                        );
                    }
                }
            } catch (Throwable $e) {

                error_log(
                    "Forgot password error: " . $e->getMessage()
                );
            }
        }

        header("Location: " . BASE_URL . "/forgot-password");
        exit;
    }


    /**
     * Display reset password page
     */
    public function resetPassword()
    {
        $token = $_GET['token'] ?? '';

        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            $_SESSION['reset_error'] =
                "Invalid or expired password reset link.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        $tokenHash = hash('sha256', $token);

        $reset = $this->auth->findValidResetToken($tokenHash);

        if (!$reset) {

            $_SESSION['reset_error'] =
                "This password reset link is invalid, expired, or already used.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        $_SESSION['reset_password_csrf'] =
            bin2hex(random_bytes(32));

        require __DIR__ . '/../views/auth/reset-password.php';
    }


    /**
     * Process new password
     */
    public function updatePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        $token = $_POST['token'] ?? '';
        $csrf = $_POST['csrf_token'] ?? '';

        // Validate CSRF
        if (
            empty($_SESSION['reset_password_csrf']) ||
            !is_string($csrf) ||
            !hash_equals($_SESSION['reset_password_csrf'], $csrf)
        ) {

            $_SESSION['reset_error'] =
                "Your request has expired. Please try again.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        unset($_SESSION['reset_password_csrf']);

        // Validate token format
        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {

            $_SESSION['reset_error'] =
                "Invalid password reset link.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate password
        if (!is_string($password) || strlen($password) < 8) {

            $_SESSION['reset_error'] =
                "Password must contain at least 8 characters.";

            header(
                "Location: " . BASE_URL .
                    "/reset-password?token=" . urlencode($token)
            );
            exit;
        }

        if (
            !is_string($confirmPassword) ||
            !hash_equals($password, $confirmPassword)
        ) {

            $_SESSION['reset_error'] =
                "Password confirmation does not match.";

            header(
                "Location: " . BASE_URL .
                    "/reset-password?token=" . urlencode($token)
            );
            exit;
        }

        // Verify token again
        $tokenHash = hash('sha256', $token);

        $reset = $this->auth->findValidResetToken($tokenHash);

        if (!$reset) {

            $_SESSION['reset_error'] =
                "This reset link is invalid or has expired.";

            header("Location: " . BASE_URL . "/forgot-password");
            exit;
        }

        // Hash password
        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Save password and consume token
        $success = $this->auth->resetPassword(
            $reset['reset_id'],
            $reset['user_id'],
            $hashedPassword
        );

        if ($success) {

            $_SESSION['reset_success'] =
                "Your password has been successfully changed. You can now log in.";

            header("Location: " . BASE_URL . "/login");
            exit;
        }

        $_SESSION['reset_error'] =
            "Unable to reset your password. Please request a new reset link.";

        header("Location: " . BASE_URL . "/forgot-password");
        exit;
    }



    /**
     * Logout
     */
    public function logout()
    {
        // Clear session data
        $_SESSION = [];

        // Destroy session cookie
        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        // Destroy session
        session_destroy();

        header("Location: " . BASE_URL . "/login");
        exit;
    }
}
