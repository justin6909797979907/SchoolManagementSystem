<?php

require_once __DIR__ . '/../models/Auth.php';

class AuthController
{
    private $auth;

    public function __construct()
    {
        $this->auth = new Auth();
    }

    /**
     * Process login
     */
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate required fields
        if ($username === '' || $password === '') {

            $_SESSION['login_error'] =
                "Please enter your username and password.";

            $_SESSION['old_username'] = $username;

            header("Location: " . BASE_URL . "/login");
            exit;
        }

        // Find user
        $user = $this->auth->findByUsername($username);

        // Check account and password
        if (
            !$user ||
            !$this->auth->verifyPassword(
                $password,
                $user['password']
            )
        ) {

            $_SESSION['login_error'] =
                "Invalid username or password.";

            $_SESSION['old_username'] = $username;

            header("Location: " . BASE_URL . "/login");
            exit;
        }

        // Check account status
        if ((int) $user['is_active'] !== 1) {

            $_SESSION['login_error'] =
                "Your account is inactive. Please contact the administrator.";

            $_SESSION['old_username'] = $username;

            header("Location: " . BASE_URL . "/login");
            exit;
        }

        // Regenerate session ID after successful authentication
        session_regenerate_id(true);

        // Store authenticated user information
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_email'] = $user['email'];

        // Update last login
        $this->auth->updateLastLogin($user['id']);

        // Redirect to dashboard
        header("Location: " . BASE_URL . "");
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