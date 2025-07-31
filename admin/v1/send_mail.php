<?php

include("new/db.php");
include("new/query.php");


// include headers
header("Access-Control-Allow-Origin: *");
header("Content-Type:application/json;Charset:UTF-8");
header("Access-Control-Allow-Methods:POST");
header("Access-Control-Allow-Headers:Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With");


$db = new Db();

$connect = $db->connect();

$user = new Query($connect);
$data = json_decode(file_get_contents("php://input"));
// echo json_encode($data);


// Check for POST request
// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     $_SESSION['form_status'] = 'error';
//     $_SESSION['form_message'] = 'Invalid request method';
//     header('Location: send-email.php');
//     exit;
// }


// Load PHPMailer and config
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Adjust if using manual PHPMailer
require '../config.php'; // Load SMTP credentials

// Validate inputs
// $to = array_filter(array_map('trim', $_POST['to'] ?? []), function($email) {
//     return filter_var($email, FILTER_VALIDATE_EMAIL);
// });
// $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
// $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

$subject = $data->subject;
$message = $data->message;
$to = $data->to;

if (empty($to) || empty($subject) || empty($message)) {
    $_SESSION['form_status'] = 'error';
    $_SESSION['form_message'] = 'Please fill all required fields and select valid recipients';
    // header('Location: send-email.php');
    echo json_encode("data");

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
    // foreach ($to as $recipient) {
        // $mail->addAddress($recipient);
    // }
    $mail->addAddress($to);


    // Email content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = nl2br(htmlspecialchars($message));
    $mail->AltBody = $message;

    // Send email
    $mail->send();
    json_encode("success");
    // $_SESSION['form_status'] = 'success';
    // $_SESSION['form_message'] = 'Emails sent successfully to ' . count($to) . ' recipient(s)';
} catch (Exception $e) {
    json_encode("error". $mail->ErrorInfo);

    // $_SESSION['form_status'] = 'error';
    // $_SESSION['form_message'] = 'Failed to send email: ' . $mail->ErrorInfo;
}

// Redirect to send-email.php
// header('Location: send-email.php');
// exit;
?>