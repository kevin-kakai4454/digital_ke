<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Please log in to send emails';
    header('Location: login.php');
    exit;
}

// Check for POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Invalid request method';
    header('Location: send-email.php');
    exit;
}

// Load PHPMailer and config
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Adjust if using manual PHPMailer
require '../config.php'; // Load SMTP credentials

// Validate inputs
$to = array_filter(array_map('trim', $_POST['to'] ?? []), function($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
});
$subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

if (empty($to) || empty($subject) || empty($message)) {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Please fill all required fields and select valid recipients';
    header('Location: send-email.php');
    exit;
}

// Initialize PHPMailer
$mail = new PHPMailer(true);
try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Sender
    $mail->setFrom(SMTP_USERNAME, FROM_NAME);

    // Add recipients
    foreach ($to as $recipient) {
        $mail->addAddress($recipient);
    }

    // Email content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = nl2br(htmlspecialchars($message));
    $mail->AltBody = $message;

    // Send email
    $mail->send();

    $_SESSION['form_status'] = 'success';
    $_SESSION['form_message'] = 'Emails sent successfully to ' . count($to) . ' recipient(s)';
} catch (Exception $e) {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Failed to send email: ' . $mail->ErrorInfo;
}

// Redirect to send-email.php
header('Location: send-email.php');
exit;
?>