<?php

// session initialization
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// check authentication
if (!empty($_SESSION['user_id'])) {
    header("Location: " . BASE_URL . "");
    exit;
}

// login error message
$error = $_SESSION['login_error'] ?? '';

unset($_SESSION['login_error']);


// remember username
$oldUsername = $_SESSION['old_username']
    ?? $_COOKIE['remember_username']
    ?? '';

unset($_SESSION['old_username']);

//html escape function for login page
function escapeLogin($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<?php

$success = $_SESSION['reset_success'] ?? '';

unset($_SESSION['reset_success']);

?>

<?php if (!empty($success)): ?>

    <div class="login-success">

        <i class="bi bi-check-circle"></i>

        <span>
            <?= escapeLogin($success) ?>
        </span>

    </div>

<?php endif; ?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Laboratory Management System</title>

    <!-- AUTH CSS -->
    <link rel="stylesheet"
        href="<?= BASE_URL ?>/css/auth.css?v=1">
    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <!-- LOGO -->
            <div class="login-logo">

                <img
                    src="<?= BASE_URL ?>/assets/bcp-logo.png"
                    alt="BCP Logo">

            </div>

            <!-- SYSTEM INFORMATION -->
            <div class="login-header">

                <h2>Laboratory Management System</h2>

                <p>Bestlink College of the Philippines</p>

                <span>Sign in to access your account</span>

            </div>

            <!-- ERROR MESSAGE -->
            <?php if (!empty($error)): ?>

                <div class="login-error">

                    <i class="bi bi-exclamation-circle"></i>

                    <span>
                        <?= escapeLogin($error) ?>
                    </span>

                </div>

            <?php endif; ?>

            <!-- LOGIN FORM -->
            <form
                action="<?= BASE_URL ?>/login"
                method="POST"
                autocomplete="on">

                <!-- CSRF TOKEN WILL BE ADDED IN A LATER STEP -->

                <!-- USERNAME -->
                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <div class="input-wrapper">

                        <i class="bi bi-person"></i>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            value="<?= escapeLogin($oldUsername) ?>"
                            autocomplete="username"
                            required
                            autofocus>

                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <div class="input-wrapper">

                        <i class="bi bi-lock"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Show password">

                            <i class="bi bi-eye"></i>

                        </button>

                    </div>

                </div>


                <!-- LOGIN OPTIONS -->
                <div class="login-options">

                    <label>
                        <input
                            type="checkbox"
                            name="remember_username"
                            value="1"
                            <?= !empty($oldUsername) ? 'checked' : '' ?>>
                        Remember username
                    </label>

                    <a href="<?= BASE_URL ?>/forgot-password"
                        class="forgot-password">
                        Forgot Password?
                    </a>

                </div>


                <!-- LOGIN BUTTON -->
                <button
                    type="submit"
                    class="login-button">

                    <span>Sign In</span>

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <!-- FOOTER -->
            <div class="login-footer">

                <p>
                    &copy; <?= date('Y') ?>
                    Bestlink College of the Philippines
                </p>

                <span>
                    Laboratory Management System
                </span>

            </div>

        </div>

    </div>

    <!-- SHOW / HIDE PASSWORD -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const togglePassword =
                document.getElementById('togglePassword');

            const passwordInput =
                document.getElementById('password');

            togglePassword.addEventListener('click', function() {

                const isPassword =
                    passwordInput.type === 'password';

                passwordInput.type =
                    isPassword ? 'text' : 'password';

                this.innerHTML = isPassword ?
                    '<i class="bi bi-eye-slash"></i>' :
                    '<i class="bi bi-eye"></i>';

                this.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );

            });

        });
    </script>

</body>

</html>