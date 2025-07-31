<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

$result = $conn->query('SELECT id, name, email, created_at FROM contacts WHERE is_read = 0 ORDER BY created_at DESC');
$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'email' => $row['email'],
        'created_at' => $row['created_at']
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'count' => count($notifications),
    'notifications' => $notifications
]);
$conn->close();
?>