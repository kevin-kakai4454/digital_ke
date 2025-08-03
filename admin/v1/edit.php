<?php
include("db.php");
include("query.php");


// include headers
header("Access-Control-Allow-Origin: *");
header("Content-Type:application/json;Charset:UTF-8");
header("Access-Control-Allow-Methods:POST");
header("Access-Control-Allow-Headers:Access-Control-Allow-Headers,Content-Type,Access-Control-Allow-Methods,Authorization,X-Requested-With");


$db = new Db();

$connect = $db->connect();

$user = new Query($connect);
// $data = json_decode(file_get_contents("php://input"));
// echo json_encode($data);
// $user->email = $data->email;
// $user->pass = $data->pass;


$user_data = $user->contact_view();

    if($user_data->num_rows > 0){
        while ($row = $user_data->fetch_assoc()) {
            $contacts_array[] = $row;
        }
        // if(password_verify($pass, $row['pass'])) {
        // Login success - generate JWT
        // $token = bin2hex(random_bytes(32)); // Or use JWT if preferred
        echo json_encode([
            "status" => "success",
            "data" => $contacts_array,
        ]);
    } else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "User not found"]);
}


/*
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $service = filter_input(INPUT_POST, 'service', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (empty($name) || empty($service) || empty($message)) {
        $error = 'Please fill all required fields.';
    } else {
        $stmt = $conn->prepare('UPDATE contacts SET name = ?, email = ?, phone = ?, service = ?, message = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $name, $email, $phone, $service, $message, $id);
        if ($stmt->execute()) {
            header('Location: contacts.php?status=updated');
            exit;
        } else {
            $error = 'Error updating contact: ' . $stmt->error;
        }
        $stmt->close();
    }
}
$stmt = $conn->prepare('SELECT * FROM contacts WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$contact = $result->fetch_assoc();
$stmt->close();


### 7. `send-email.php`
Save in `C:\xampp\htdocs\digitalke\admin\send-email.php`:

```php
<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'digital_ke');
if ($conn->connect_error) {
    header('Location: index.php?status=error&message=' . urlencode('Database connection failed'));
    exit;
}
$to = isset($_GET['to']) ? array_map('trim', explode(',', $_GET['to'])) : [];
$sql = 'SELECT DISTINCT email, name FROM contacts ORDER BY email';
$result = $conn->query($sql);
$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}
?>
*\