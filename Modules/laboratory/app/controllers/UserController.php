<?php
require_once __DIR__ . '/../helpers/activity_log.php';
require_once __DIR__ . '/../models/User.php';

class UserController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // admin access

    private function requireAdmin()
    {
        // Check if the user is logged in.
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "/login");
            exit;
        }

        // Get the latest account information from the database.
        $currentUser = $this->user->getById(
            (int) $_SESSION['user_id']
        );

        // Reject missing or inactive accounts.
        if (!$currentUser || (int) $currentUser['is_active'] !== 1) {
            $_SESSION = [];
            session_destroy();

            header("Location: " . BASE_URL . "/login");
            exit;
        }

        // Refresh the session role from the database.
        $_SESSION['user_role'] = $currentUser['role'];

        // Only administrators can access User Management.
        if ($currentUser['role'] !== 'administrator') {
            http_response_code(403);
            exit('403 Forbidden - Administrator access required.');
        }
    }


    // csrf token
    private function generateCsrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function verifyCsrfToken()
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token']) ||
            !is_string($token) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Invalid or expired form token. Please go back and try again.');
        }
    }


    // helper method
    private function redirect($path = '')
    {
        header("Location: " . BASE_URL . "/users" . $path);
        exit;
    }

    private function setFlash($type, $message)
    {
        $_SESSION['user_flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    private function validateUser($data, $excludeId = null)
    {
        $errors = [];

        if (trim($data['full_name'] ?? '') === '') {
            $errors[] = 'Full name is required.';
        }

        if (trim($data['username'] ?? '') === '') {
            $errors[] = 'Username is required.';
        } elseif (strlen($data['username']) > 100) {
            $errors[] = 'Username must not exceed 100 characters.';
        } elseif (
            $this->user->usernameExists(
                $data['username'],
                $excludeId
            )
        ) {
            $errors[] = 'Username already exists.';
        }

        if (
            !filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Please enter a valid email address.';
        } elseif (
            $this->user->emailExists(
                $data['email'],
                $excludeId
            )
        ) {
            $errors[] = 'Email address already exists.';
        }

        if (
            !in_array(
                $data['role'] ?? '',
                ['administrator', 'regular_user'],
                true
            )
        ) {
            $errors[] = 'Please select a valid user role.';
        }

        if (strlen($data['full_name'] ?? '') > 150) {
            $errors[] = 'Full name must not exceed 150 characters.';
        }

        if (strlen($data['email'] ?? '') > 150) {
            $errors[] = 'Email must not exceed 150 characters.';
        }

        if (strlen($data['employee_id'] ?? '') > 50) {
            $errors[] = 'Employee ID must not exceed 50 characters.';
        }

        return $errors;
    }


    // DISPLAY ALL USERS
    // URL: /users
    public function index()
    {
        $this->requireAdmin();

        $users = $this->user->getAll();

        $csrfToken = $this->generateCsrfToken();

        require __DIR__ . '/../views/users/index.php';
    }


    // DISPLAY CREATE USER FORM
    // URL: /users/create
    public function create()
    {
        $this->requireAdmin();

        $csrfToken = $this->generateCsrfToken();

        require __DIR__ . '/../views/users/create.php';
    }



    // SAVE NEW USER
    // URL: POST /users/store
    public function store()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $this->verifyCsrfToken();

        $data = [
            'employee_id' => trim($_POST['employee_id'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'role' => $_POST['role'] ?? ''
        ];

        $confirmPassword = $_POST['confirm_password'] ?? '';

        // Validate user information
        $errors = $this->validateUser($data);

        // Validate password
        if (strlen($data['password']) < 8) {
            $errors[] = 'Password must contain at least 8 characters.';
        }

        if ($data['password'] !== $confirmPassword) {
            $errors[] = 'Password and confirm password do not match.';
        }

        // If validation fails, return to User Management
        if (!empty($errors)) {
            $this->setFlash('danger', implode(' ', $errors));
            $this->redirect();
        }

        try {
            if ($this->user->create($data)) {
                $this->setFlash(
                    'success',
                    'User account created successfully.'
                );
            } else {
                $this->setFlash(
                    'danger',
                    'Unable to create user account. Please try again.'
                );
            }
        } catch (PDOException $e) {
            error_log('User creation error: ' . $e->getMessage());

            $this->setFlash(
                'danger',
                'A database error occurred while creating the user account.'
            );
        }

        // Always return to User Management
        $this->redirect();
    }



    // DISPLAY EDIT USER FORM
    // URL: /users/edit/{id}

    public function edit($id)
    {
        $this->requireAdmin();

        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect();
        }

        $user = $this->user->getById($id);

        if (!$user) {
            $this->setFlash('error', 'User account not found.');
            $this->redirect();
        }

        $csrfToken = $this->generateCsrfToken();

        require __DIR__ . '/../views/users/edit.php';
    }

    // UPDATE USER
    // URL: POST /users/update/{id}

    public function update($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $this->verifyCsrfToken();

        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect();
        }

        $existingUser = $this->user->getById($id);

        if (!$existingUser) {
            $this->setFlash('error', 'User account not found.');
            $this->redirect();
        }

        $data = [
            'employee_id' => trim($_POST['employee_id'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'role' => $_POST['role'] ?? ''
        ];

        $errors = $this->validateUser($data, $id);

        $newPassword = $_POST['password'] ?? '';

        if ($newPassword !== '' && strlen($newPassword) < 8) {
            $errors[] = 'New password must contain at least 8 characters.';
        }

        // Prevent an administrator from changing their own role.
        if (
            (int) $id === (int) $_SESSION['user_id'] &&
            $data['role'] !== $existingUser['role']
        ) {
            $errors[] = 'You cannot change your own administrator role.';
        }

        if (!empty($errors)) {
            $_SESSION['user_errors'] = $errors;
            $_SESSION['user_old'] = $data;

            $this->redirect('/edit/' . $id);
        }

        $updated = $this->user->update($id, $data);

        if ($updated && $newPassword !== '') {
            $updated = $this->user->updatePassword(
                $id,
                $newPassword
            );
        }

        if ($updated) {

            // Keep the current administrator session updated.
            if ((int) $id === (int) $_SESSION['user_id']) {
                $_SESSION['user_name'] = $data['full_name'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['user_email'] = $data['email'];
            }

            $this->setFlash(
                'success',
                'User account updated successfully.'
            );

            $this->redirect();
        }

        $this->setFlash('error', 'Unable to update user account.');
        $this->redirect('/edit/' . $id);
    }

    // DISPLAY INACTIVE USERS
    public function indexInactive()
    {
        // Verify administrator access and account status.
        $this->requireAdmin();

        // Retrieve inactive users.
        $users = $this->user->getInactiveUsers();

        // Generate CSRF token.
        $csrfToken = $this->generateCsrfToken();

        // Load inactive users page.
        require __DIR__ . '/../views/users/inactive.php';
    }

    // DEACTIVATE USER
    // URL: POST /users/deactivate/{id}

    public function deactivate($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $this->verifyCsrfToken();

        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect();
        }

        // Prevent administrator from deactivating their own account.
        if ((int) $id === (int) $_SESSION['user_id']) {
            $this->setFlash(
                'error',
                'You cannot deactivate your own account.'
            );

            $this->redirect();
        }

        $user = $this->user->getById($id);

        if (!$user) {
            $this->setFlash('error', 'User account not found.');
            $this->redirect();
        }

        if ((int) $user['is_active'] === 0) {
            $this->setFlash('error', 'This account is already inactive.');
            $this->redirect();
        }

        if ($this->user->deactivate($id)) {
            $this->setFlash('success', 'User account deactivated successfully.');
        } else {
            $this->setFlash('error', 'Unable to deactivate account.');
        }

        // Return to Active Users.
        $this->redirect();
    }

    // ACTIVATE USER
    // URL: POST /users/activate/{id}

    public function activate($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $this->verifyCsrfToken();

        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect();
        }

        $user = $this->user->getById($id);

        if (!$user) {
            $this->setFlash('error', 'User account not found.');
            $this->redirect();
        }

        if ($this->user->activate($id)) {
            $this->setFlash('success', 'User account activated.');
        } else {
            $this->setFlash('error', 'Unable to activate account.');
        }

        $this->redirect();
    }

    // PERMANENTLY DELETE USER
    // URL: POST /users/delete/{id}

    public function delete($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect();
        }

        $this->verifyCsrfToken();

        $id = filter_var($id, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            $this->redirect();
        }

        if ((int) $id === (int) $_SESSION['user_id']) {
            $this->setFlash(
                'error',
                'You cannot delete your own account.'
            );

            $this->redirect();
        }

        $user = $this->user->getById($id);

        if (!$user) {
            $this->setFlash('error', 'User account not found.');
            $this->redirect();
        }

        try {
            if ($this->user->delete($id)) {
                $this->setFlash(
                    'success',
                    'User account permanently deleted.'
                );
            } else {
                $this->setFlash(
                    'error',
                    'Unable to delete user account.'
                );
            }
        } catch (PDOException $e) {
            $this->setFlash(
                'error',
                'This user cannot be deleted because related records exist. Deactivate the account instead.'
            );
        }

        $this->redirect();
    }
}
