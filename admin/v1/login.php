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
$data = json_decode(file_get_contents("php://input"));
// echo json_encode($data);
$user->email = $data->email;
$user->pass = $data->pass;


$user_data = $user->login();

    if($user_data->num_rows > 0){
        $row = $user_data->fetch_assoc();
        // print_r($row);
        
        if($data->pass === $row['pass']) {
        // if(password_verify($pass, $row['pass'])) {
        // Login success - generate JWT
        // $token = bin2hex(random_bytes(32)); // Or use JWT if preferred
        echo json_encode([
            "status" => "success",
            "data" => $row,
        ]);
        // Optionally, store the token in DB for session management
    } else {
        http_response_code(401);
        echo json_encode(["status" => "error", "message" => "Invalid password"]);
    }
    } else {
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "User not found"]);
}

// session_start();
// if ($_SERVER['REQUEST_METHOD'] == 'POST') {
//     $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_EMAIL);
//     $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
//     if ($username === 'admin@example.com' && $password === 'password123') {
//         $_SESSION['logged_in'] = true;
//         header('Location: index.php?status=success');
//         exit;
//     } else {
//         $error = 'Invalid email or password.';
//     }
// }
?>