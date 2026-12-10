
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../config/env.php';

function sendFailedLoginNotification($user)
{
    $required = [
        'MAIL_HOST',
        'MAIL_PORT',
        'MAIL_USERNAME',
        'MAIL_PASSWORD',
        'MAIL_FROM_EMAIL',
        'MAIL_FROM_NAME'
    ];

    foreach ($required as $key) {
        if (empty($_ENV[$key])) {
            error_log("Missing mail configuration: " . $key);
            return false;
        }
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = trim($_ENV['MAIL_USERNAME']);
        $mail->Password   = trim($_ENV['MAIL_PASSWORD']);
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int) $_ENV['MAIL_PORT'];
        $mail->CharSet    = 'UTF-8';

        $mail->SMTPDebug = 0;

        $mail->setFrom(
            $_ENV['MAIL_FROM_EMAIL'],
            $_ENV['MAIL_FROM_NAME']
        );

        $mail->addAddress($user['email'], $user['full_name']);

        $safeName = htmlspecialchars(
            $user['full_name'],
            ENT_QUOTES,
            'UTF-8'
        );

        $mail->isHTML(true);
        $mail->Subject = 'Security Alert: Failed Login Attempts';

        $mail->Body = "
            <h2>Security Alert</h2>
            <p>Hello {$safeName},</p>
            <p>We detected three unsuccessful login attempts
            on your Laboratory Management System account.</p>
            <p>If this was not you, please contact your system administrator.</p>
            <p>Laboratory Management System</p>
        ";

        $mail->AltBody =
            'We detected three unsuccessful login attempts on your account.';

        $mail->send();

        error_log("Failed login notification: Email sent successfully.");

        return true;
    } catch (Exception $e) {
        error_log("Failed login email error: " . $mail->ErrorInfo);
        return false;
    }
}


// ==========================================
// PASSWORD RESET EMAIL
// ==========================================

function sendPasswordResetEmail($user, $resetLink)
{
    $required = [
        'MAIL_HOST',
        'MAIL_PORT',
        'MAIL_USERNAME',
        'MAIL_PASSWORD',
        'MAIL_FROM_EMAIL',
        'MAIL_FROM_NAME'
    ];

    foreach ($required as $key) {
        if (empty($_ENV[$key])) {
            error_log("Missing mail configuration: " . $key);
            return false;
        }
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = trim($_ENV['MAIL_USERNAME']);
        $mail->Password   = trim($_ENV['MAIL_PASSWORD']);
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int) $_ENV['MAIL_PORT'];
        $mail->CharSet    = 'UTF-8';

        $mail->SMTPDebug = 0;

        $mail->setFrom(
            $_ENV['MAIL_FROM_EMAIL'],
            $_ENV['MAIL_FROM_NAME']
        );

        $mail->addAddress($user['email'], $user['full_name']);

        $safeName = htmlspecialchars(
            $user['full_name'],
            ENT_QUOTES,
            'UTF-8'
        );

        $safeLink = htmlspecialchars(
            $resetLink,
            ENT_QUOTES,
            'UTF-8'
        );

        $mail->isHTML(true);

        $mail->Subject =
            'Password Reset Request | Laboratory Management System';

        $mail->Body = "
            <div style='font-family:Arial,sans-serif;
                        max-width:600px;
                        margin:auto;
                        padding:30px;
                        border:1px solid #ddd;
                        border-radius:10px;'>

                <h2 style='color:#25428d;'>
                    Password Reset Request
                </h2>

                <p>Hello {$safeName},</p>

                <p>
                    We received a request to reset the password
                    for your Laboratory Management System account.
                </p>

                <p>
                    Click the button below to create a new password.
                </p>

                <p style='text-align:center;margin:30px 0;'>
                    <a href='{$safeLink}'
                       style='background:#25428d;
                              color:white;
                              padding:14px 25px;
                              text-decoration:none;
                              border-radius:6px;
                              display:inline-block;'>
                        Reset My Password
                    </a>
                </p>

                <p>
                    This link will expire in <strong>30 minutes</strong>
                    and can only be used once.
                </p>

                <p>
                    If you did not request a password reset,
                    you can safely ignore this email.
                </p>

                <hr>

                <p style='color:#777;font-size:12px;'>
                    Laboratory Management System<br>
                    Bestlink College of the Philippines
                </p>

            </div>
        ";

        $mail->AltBody =
            "Hello {$user['full_name']},\n\n" .
            "Reset your password using this link:\n" .
            $resetLink . "\n\n" .
            "This link expires in 30 minutes.";

        $mail->send();

        error_log("Password reset email sent successfully.");

        return true;
    } catch (Exception $e) {
        error_log("Password reset email error: " . $mail->ErrorInfo);
        return false;
    }
}
