<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    header('Location: inbox.php?status=error&message=' . urlencode('Database connection failed'));
    exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
if (!$id) {
    header('Location: inbox.php?status=error&message=' . urlencode('Invalid contact ID'));
    exit;
}
$stmt = $conn->prepare('DELETE FROM contacts WHERE id = ?');
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    $stmt->close();
    $conn->close();
    header('Location: inbox.php?status=deleted');
    exit;
}
$stmt->close();
$conn->close();
header('Location: inbox.php?status=error&message=' . urlencode('Failed to delete contact'));
exit;
?>