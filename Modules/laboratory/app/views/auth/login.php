<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect authenticated users
if (!empty($_SESSION['user_id'])) {
    header("Location: " . BASE_URL);
    exit;
}

// Login error
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

// Cooldown countdown
$cooldownSeconds = (int) ($_SESSION['login_cooldown'] ?? 0);
unset($_SESSION['login_cooldown']);

// Password reset success
$success = $_SESSION['reset_success'] ?? '';
unset($_SESSION['reset_success']);

// Remember username
$oldUsername = $_SESSION['old_username']
    ?? $_COOKIE['remember_username']
    ?? '';

unset($_SESSION['old_username']);

// Escape output
function escapeLogin($value)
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Laboratory Management System</title>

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

                <!-- LOGIN HEADING -->
                <div class="login-header">
                    <h2>Sign in</h2>
                </div>

                <!-- SUCCESS MESSAGE -->
                <?php if (!empty($success)): ?>
                    <div class="login-success">
                        <i class="bi bi-check-circle"></i>
                        <span><?= escapeLogin($success) ?></span>
                    </div>
                <?php endif; ?>

                <!-- ERROR MESSAGE -->
                <?php if (!empty($error)): ?>
                    <div class="login-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <span><?= escapeLogin($error) ?></span>
                    </div>
                <?php endif; ?>

                <!-- COOLDOWN COUNTDOWN -->
                <?php if ($cooldownSeconds > 0): ?>
                    <div class="cooldown-container" id="cooldownContainer">

                        <div class="cooldown-icon">
                            <i class="bi bi-lock-fill"></i>
                        </div>

                        <div class="cooldown-message">
                            <strong>Account temporarily locked</strong>

                            <p>
                                Too many failed login attempts.
                                Please wait before trying again.
                            </p>
                        </div>

                        <div class="cooldown-timer">
                            <span id="cooldownTimer">
                                <?= $cooldownSeconds ?>
                            </span>
                            <small>SECONDS</small>
                        </div>

                    </div>
                <?php endif; ?>

                <!-- LOGIN FORM -->
                <form
                    action="<?= BASE_URL ?>/login"
                    method="POST"
                    autocomplete="on"
                    id="loginForm">

                    <!-- USERNAME -->
                    <div class="form-group">

                        <label for="username">
                            Username <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Enter your username"
                                value="<?= escapeLogin($oldUsername) ?>"
                                autocomplete="username"
                                required
                                autofocus
                                <?= $cooldownSeconds > 0 ? 'disabled' : '' ?>>

                        </div>

                    </div>

                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            Password <span>*</span>
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                                <?= $cooldownSeconds > 0 ? 'disabled' : '' ?>>

                            <button
                                type="button"
                                class="toggle-password"
                                id="togglePassword"
                                aria-label="Show password"
                                <?= $cooldownSeconds > 0 ? 'disabled' : '' ?>>

                                <i class="bi bi-eye"></i>

                            </button>

                        </div>

                    </div>

                    <!-- LOGIN OPTIONS -->
                    <div class="login-options">

                        <label class="remember-option">

                            <input
                                type="checkbox"
                                name="remember_username"
                                value="1"
                                <?= !empty($oldUsername) ? 'checked' : '' ?>
                                <?= $cooldownSeconds > 0 ? 'disabled' : '' ?>>

                            <span>Remember username</span>

                        </label>

                        <a href="<?= BASE_URL ?>/forgot-password">
                            Forgot Password?
                        </a>

                    </div>

                    <!-- LOGIN BUTTON -->
                    <button
                        type="submit"
                        class="login-button"
                        id="loginButton"
                        <?= $cooldownSeconds > 0 ? 'disabled' : '' ?>>

                        <span id="loginButtonText">
                            <?= $cooldownSeconds > 0 ? 'Please wait...' : 'Sign in' ?>
                        </span>

                        <i class="bi bi-arrow-right"></i>

                    </button>

                </form>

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

            <div class="right-decoration circle-one"></div>
            <div class="right-decoration circle-two"></div>
            <div class="right-decoration circle-three"></div>

            <div class="dot-pattern"></div>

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

            const togglePassword =
                document.getElementById('togglePassword');

            const passwordInput =
                document.getElementById('password');

            if (togglePassword && passwordInput) {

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

            }

            // COOLDOWN COUNTDOWN
            const timerElement =
                document.getElementById('cooldownTimer');

            const loginButton =
                document.getElementById('loginButton');

            const loginButtonText =
                document.getElementById('loginButtonText');

            const usernameInput =
                document.getElementById('username');

            const passwordField =
                document.getElementById('password');

            const rememberCheckbox =
                document.querySelector('input[name="remember_username"]');

            if (timerElement) {

                let remaining = parseInt(
                    timerElement.textContent,
                    10
                );

                const countdown = setInterval(function() {

                    remaining--;

                    if (remaining <= 0) {

                        clearInterval(countdown);

                        timerElement.textContent = '0';

                        // Refresh server-side lock status.
                        location.reload();

                        return;
                    }

                    timerElement.textContent = remaining;

                }, 1000);

            }

        });
    </script>

</body>

</html>