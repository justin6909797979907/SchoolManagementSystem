<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Reset error
$error = $_SESSION['reset_error'] ?? '';
unset($_SESSION['reset_error']);

// Escape output
function escapeReset($value)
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

    <title>Reset Password | Laboratory Management System</title>

    <link rel="stylesheet"
        href="<?= BASE_URL ?>/css/auth.css?v=2">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

    <div class="login-container">

        <!-- LEFT PANEL -->
        <section class="login-left">

            <div class="login-card">

                <!-- LOGO -->
                <div class="login-logo">

                    <img
                        src="<?= BASE_URL ?>/assets/bcp-logo.png"
                        alt="BCP Logo">

                </div>

                <!-- HEADING -->
                <div class="login-header">

                    <h2>Create New Password</h2>

                    <p>Laboratory Management System</p>

                    <span>
                        Enter your new password below.
                    </span>

                </div>

                <!-- ERROR MESSAGE -->
                <?php if (!empty($error)): ?>

                    <div class="login-error">

                        <i class="bi bi-exclamation-circle"></i>

                        <span><?= escapeReset($error) ?></span>

                    </div>

                <?php endif; ?>

                <!-- RESET PASSWORD FORM -->
                <form
                    action="<?= BASE_URL ?>/reset-password/update"
                    method="POST"
                    autocomplete="off">

                    <!-- TOKEN -->
                    <input
                        type="hidden"
                        name="token"
                        value="<?= escapeReset($token ?? '') ?>">

                    <!-- CSRF TOKEN -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= escapeReset(
                            $_SESSION['reset_password_csrf'] ?? ''
                        ) ?>">

                    <!-- NEW PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            New Password <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter new password"
                                minlength="8"
                                autocomplete="new-password"
                                required>

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="password"
                                aria-label="Show password">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                    </div>

                    <!-- CONFIRM PASSWORD -->
                    <div class="form-group">

                        <label for="confirm_password">
                            Confirm New Password <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm new password"
                                minlength="8"
                                autocomplete="new-password"
                                required>

                            <button
                                type="button"
                                class="toggle-password"
                                data-target="confirm_password"
                                aria-label="Show password">

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                    </div>

                    <!-- PASSWORD REQUIREMENT -->
                    <p class="password-hint">
                        <i class="bi bi-info-circle"></i>
                        Password must contain at least 8 characters.
                    </p>

                    <!-- SUBMIT BUTTON -->
                    <button
                        type="submit"
                        class="login-button">

                        <span>Reset Password</span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>

                <!-- BACK TO LOGIN -->
                <div class="back-to-login">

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

                    <span>Laboratory Management System</span>

                </div>

            </div>

        </section>

        <!-- RIGHT PANEL -->
        <section class="login-right">

            <!-- DECORATIVE CIRCLES -->
            <div class="right-decoration circle-one"></div>
            <div class="right-decoration circle-two"></div>
            <div class="right-decoration circle-three"></div>

            <!-- DOT PATTERN -->
            <div class="dot-pattern"></div>

            <!-- RIGHT CONTENT -->
            <div class="right-content">

                <h1>
                    Student Management<br>
                    System
                </h1>

                <a href="#" class="admission-link">
                    Student admission click here
                </a>

            </div>

        </section>

    </div>

    <!-- SHOW / HIDE PASSWORD -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            document.querySelectorAll('.toggle-password').forEach(button => {

                button.addEventListener('click', function() {

                    const input = document.getElementById(
                        this.dataset.target
                    );

                    const show = input.type === 'password';

                    input.type = show ? 'text' : 'password';

                    this.innerHTML = show ?
                        '<i class="bi bi-eye-slash"></i>' :
                        '<i class="bi bi-eye"></i>';

                    this.setAttribute(
                        'aria-label',
                        show ? 'Hide password' : 'Show password'
                    );

                });

            });

        });
    </script>

</body>

</html>
