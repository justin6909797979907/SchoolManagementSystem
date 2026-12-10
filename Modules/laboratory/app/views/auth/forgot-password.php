<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = $_SESSION['forgot_message'] ?? '';
$error = $_SESSION['reset_error'] ?? '';

unset($_SESSION['forgot_message']);
unset($_SESSION['reset_error']);

function escapeForgot($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | Laboratory Management System</title>

    <link rel="stylesheet"
        href="<?= BASE_URL ?>/css/auth.css">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="login-logo">

                <img
                    src="<?= BASE_URL ?>/assets/bcp-logo.png"
                    alt="BCP Logo">

            </div>

            <div class="login-header">

                <h2>Forgot Password?</h2>

                <p>Laboratory Management System</p>

                <span>
                    Enter your registered email address
                    to receive a password reset link.
                </span>

            </div>

            <?php if ($message): ?>

                <div class="login-success">
                    <i class="bi bi-check-circle"></i>

                    <?= escapeForgot($message) ?>
                </div>

            <?php endif; ?>

            <?php if ($error): ?>

                <div class="login-error">
                    <i class="bi bi-exclamation-circle"></i>

                    <?= escapeForgot($error) ?>
                </div>

            <?php endif; ?>

            <form
                action="<?= BASE_URL ?>/forgot-password/send"
                method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapeForgot(
                                $_SESSION['password_reset_csrf'] ?? ''
                            ) ?>">

                <div class="form-group">

                    <label for="email">
                        Registered Email Address
                    </label>

                    <div class="input-wrapper">

                        <i class="bi bi-envelope"></i>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your registered email"
                            autocomplete="email"
                            required>

                    </div>

                </div>

                <button type="submit" class="login-button">

                    <span>Send Reset Link</span>

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <div class="login-footer">

                <p>
                    <a href="<?= BASE_URL ?>/login">
                        <i class="bi bi-arrow-left"></i>
                        Back to Login
                    </a>
                </p>

                <span>
                    Laboratory Management System
                </span>

            </div>

        </div>

    </div>

</body>

</html>