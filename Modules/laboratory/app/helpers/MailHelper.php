
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../config/env.php';

function sendFailedLoginNotification($user)
{
    // Check required environment variables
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
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = trim($_ENV['MAIL_USERNAME']);
        $mail->Password   = trim($_ENV['MAIL_PASSWORD']);
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int) $_ENV['MAIL_PORT'];

        $mail->CharSet = 'UTF-8';

        // TEMPORARY SMTP DEBUGGING
        $mail->SMTPDebug = 2;

        $mail->Debugoutput = function ($str, $level) {
            error_log("SMTP DEBUG [$level]: " . $str);
        };

        // Sender
        $mail->setFrom(
            $_ENV['MAIL_FROM_EMAIL'],
            $_ENV['MAIL_FROM_NAME']
        );

        // Recipient
        $mail->addAddress(
            $user['email'],
            $user['full_name']
        );

        // Email content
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

        // Send email
        $mail->send();

        error_log("Failed login notification: Email sent successfully.");

        return true;

    } catch (Exception $e) {

        error_log("PHPMailer Exception: " . $e->getMessage());
        error_log("PHPMailer SMTP Error: " . $mail->ErrorInfo);

        return false;
    }
}
