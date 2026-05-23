<?php
/**
 * mailer.php
 * Purpose: Send emails using PHPMailer (SMTP)
 * Location: includes/mailer.php
 *
 * SETUP: Download PHPMailer from https://github.com/PHPMailer/PHPMailer
 *        Extract to: vendor/PHPMailer/src/
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Send email - returns true on success
 */
function sendEmail($toEmail, $toName, $subject, $bodyHtml)
{
    // PHPMailer path
    $phpmailerPath = __DIR__ . '/../vendor/PHPMailer/src/';

    if (!file_exists($phpmailerPath . 'PHPMailer.php')) {
        // If PHPMailer not installed, log to file for demo (XAMPP without SMTP)
        $logFile = __DIR__ . '/../logs/email_log.txt';
        if (!is_dir(dirname($logFile))) {
            mkdir(dirname($logFile), 0755, true);
        }
        $log = "\n--- " . date('Y-m-d H:i:s') . " ---\n";
        $log .= "To: $toName <$toEmail>\nSubject: $subject\n$bodyHtml\n";
        file_put_contents($logFile, $log, FILE_APPEND);
        return true; // Return true so app works in demo mode
    }

    require_once $phpmailerPath . 'Exception.php';
    require_once $phpmailerPath . 'PHPMailer.php';
    require_once $phpmailerPath . 'SMTP.php';

    $mail = new PHPMailer(true);

    try {
        // SMTP settings - CHANGE THESE for your email
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com';      // Your Gmail
        $mail->Password   = 'your-app-password';          // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('your-email@gmail.com', SITE_NAME);
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $bodyHtml;
        $mail->AltBody = strip_tags($bodyHtml);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mail Error: ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Send verification email
 */
function sendVerificationEmail($email, $name, $token)
{
    $link = 'http://' . $_SERVER['HTTP_HOST'] . BASE_URL . 'auth/verify_email.php?token=' . $token;
    $body = "
        <h2>Welcome to " . SITE_NAME . "!</h2>
        <p>Hi <strong>$name</strong>,</p>
        <p>Please verify your email by clicking the link below:</p>
        <p><a href='$link'>Verify My Email</a></p>
        <p>Or copy this link: $link</p>
        <p>This link expires in 24 hours.</p>
    ";
    return sendEmail($email, $name, 'Verify Your Email - ' . SITE_NAME, $body);
}

/**
 * Send password reset email
 */
function sendResetEmail($email, $name, $token)
{
    $link = 'http://' . $_SERVER['HTTP_HOST'] . BASE_URL . 'auth/reset_password.php?token=' . $token;
    $body = "
        <h2>Password Reset</h2>
        <p>Hi <strong>$name</strong>,</p>
        <p>Click below to reset your password:</p>
        <p><a href='$link'>Reset Password</a></p>
        <p>Link expires in 1 hour. Ignore if you did not request this.</p>
    ";
    return sendEmail($email, $name, 'Reset Password - ' . SITE_NAME, $body);
}
