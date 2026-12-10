<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = $_SESSION['reset_error'] ?? '';

unset($_SESSION['reset_error']);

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

                <h2>Create New Password</h2>

                <p>Laboratory Management System</p>

                <span>
                    Enter your new password below.
                </span>

            </div>

            <?php if (!empty($error)): ?>

                <div class="login-error">

                    <i class="bi bi-exclamation-circle"></i>

                    <?= escapeReset($error) ?>

                </div>

            <?php endif; ?>

            <form
                action="<?= BASE_URL ?>/reset-password/update"
                method="POST">

                <input
                    type="hidden"
                    name="token"
                    value="<?= escapeReset($token) ?>">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapeReset(
                                $_SESSION['reset_password_csrf'] ?? ''
                            ) ?>">

                <!-- NEW PASSWORD -->

                <div class="form-group">

                    <label for="password">
                        New Password
                    </label>

                    <div class="input-wrapper">

                        <i class="bi bi-lock"></i>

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
                        Confirm New Password
                    </label>

                    <div class="input-wrapper">

                        <i class="bi bi-lock-fill"></i>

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

                <p class="password-hint">
                    Password must contain at least 8 characters.
                </p>

                <button
                    type="submit"
                    class="login-button">

                    <span>Reset Password</span>

                    <i class="bi bi-arrow-right"></i>

                </button>

            </form>

            <div class="login-footer">

                <span>
                    Laboratory Management System
                </span>

            </div>

        </div>

    </div>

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