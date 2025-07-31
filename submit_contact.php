<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Adjust if using manual PHPMailer
require 'config.php'; // Load SMTP credentials

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?status=error&message=' . urlencode('Invalid request method'));
    exit;
}

$name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
$service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_STRING);
$message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

if (empty($name) || empty($email) || empty($service) || empty($message)) {
    header('Location: index.php?status=error&message=' . urlencode('Please fill all required fields'));
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?status=error&message=' . urlencode('Invalid email address'));
    exit;
}

// Save to database
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    header('Location: index.php?status=error&message=' . urlencode('Database connection failed: ' . $conn->connect_error));
    exit;
}

$stmt = $conn->prepare('INSERT INTO contacts (name, email, phone, service, message, is_read) VALUES (?, ?, ?, ?, ?, 0)');
if (!$stmt) {
    header('Location: index.php?status=error&message=' . urlencode('Database prepare failed: ' . $conn->error));
    exit;
}

$stmt->bind_param('sssss', $name, $email, $phone, $service, $message);
if (!$stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: index.php?status=error&message=' . urlencode('Database error: ' . $stmt->error));
    exit;
}

$stmt->close();
$conn->close();

// Send emails using PHPMailer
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

    // Admin notification email
    $mail->setFrom(SMTP_USERNAME, FROM_NAME);
    $mail->addAddress(ADMIN_EMAIL);
    $mail->Subject = 'New Contact Form Submission';
    $mail->Body = "Dear Admin,\n\n" .
                  "A new contact form submission has been received:\n" .
                  "Name: $name\n" .
                  "Email: $email\n" .
                  "Phone: $phone\n" .
                  "Service: $service\n" .
                  "Message: $message\n" .
                  "Submitted: " . date('Y-m-d H:i:s') . "\n\n" .
                  "Please review in the admin panel: http://localhost/admin/inbox.php";
    $mail->send();

    // Client auto-response email
    $mail->clearAddresses();
    $mail->addAddress($email, $name);
    $mail->Subject = 'Thank You for Contacting Digital Kenya';
    $mail->Body = "Dear $name,\n\n" .
                  "Thank you for contacting Digital Kenya! We have received your request for $service. " .
                  "Our team will reach out to you soon to discuss your needs. Feel free to contact us at " .
                  SMTP_USERNAME . " if you have any questions.\n\n" .
                  "Best regards,\nDigital Kenya Team";
    $mail->send();

    header('Location: index.html?status=success&message=' . urlencode('Thank you for your submission! We will contact you soon.'));
    exit;
} catch (Exception $e) {
    header('Location: index.php?status=error&message=' . urlencode('Failed to send email: ' . $mail->ErrorInfo));
    exit;
}
?>