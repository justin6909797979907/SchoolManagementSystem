<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Messages
$message = $_SESSION['forgot_message'] ?? '';
$error = $_SESSION['reset_error'] ?? '';

unset($_SESSION['forgot_message']);
unset($_SESSION['reset_error']);

// Escape output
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
        href="<?= BASE_URL ?>/css/auth.css?v=3">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <div class="login-container">

        <!-- LEFT PANEL -->
        <section class="login-left">

            <div class="login-card forgot-card">

                <!-- LOGO -->
                <div class="login-logo">

                    <img
                        src="<?= BASE_URL ?>/assets/bcp-logo.png"
                        alt="BCP Logo">

                </div>

                <!-- HEADER -->
                <div class="login-header forgot-header">

                    <div class="forgot-icon">

                        <i class="bi bi-shield-lock"></i>

                    </div>

                    <h2>Forgot Password?</h2>

                    <p class="forgot-subtitle">
                        Don't worry, we've got you covered.
                    </p>

                    <span>
                        Enter the email address associated with your
                        account. We'll send you a link to reset your password.
                    </span>

                </div>

                <!-- SUCCESS MESSAGE -->
                <?php if (!empty($message)): ?>

                    <div class="login-success">

                        <i class="bi bi-check-circle-fill"></i>

                        <span>
                            <?= escapeForgot($message) ?>
                        </span>

                    </div>

                <?php endif; ?>

                <!-- ERROR MESSAGE -->
                <?php if (!empty($error)): ?>

                    <div class="login-error">

                        <i class="bi bi-exclamation-circle-fill"></i>

                        <span>
                            <?= escapeForgot($error) ?>
                        </span>

                    </div>

                <?php endif; ?>

                <!-- FORGOT PASSWORD FORM -->
                <form
                    action="<?= BASE_URL ?>/forgot-password/send"
                    method="POST"
                    id="forgotPasswordForm">

                    <!-- CSRF TOKEN -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= escapeForgot(
                                    $_SESSION['password_reset_csrf'] ?? ''
                                ) ?>">

                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">
                            Registered Email Address
                            <span>*</span>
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

                    <!-- SUBMIT BUTTON -->
                    <button
                        type="submit"
                        class="login-button"
                        id="resetButton">

                        <span>Send Reset Link</span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>

                <!-- BACK TO LOGIN -->
                <div class="forgot-back">

                    <a href="<?= BASE_URL ?>/login">

                        <i class="bi bi-arrow-left"></i>

                        Back to Login

                    </a>

                </div>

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

        </section>

        <!-- RIGHT PANEL -->
        <section class="login-right">

            <div class="right-decoration circle-one"></div>
            <div class="right-decoration circle-two"></div>
            <div class="right-decoration circle-three"></div>

            <div class="dot-pattern"></div>

            <div class="right-content">

                <div class="forgot-right-icon">

                    <i class="bi bi-shield-check"></i>

                </div>

                <h1>
                    Account<br>
                    Recovery
                </h1>

                <p>
                    Securely recover access to your
                    Laboratory Management System account.
                </p>

                <div class="recovery-features">

                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        Secure password recovery
                    </div>

                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        Email-based verification
                    </div>

                    <div>
                        <i class="bi bi-check-circle-fill"></i>
                        Protected account access
                    </div>

                </div>

            </div>

        </section>

    </div>

</body>

</html>