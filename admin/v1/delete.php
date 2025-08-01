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
echo json_encode($data);
// $user->email = $data->email;
// $user->pass = $data->pass;

$user_dat->id = $data->id;

    if($user_data->delete()){
        echo json_encode([
            "status" => "success",
            "data" => "Deleted successfully ",
        ]);
    }else{
    http_response_code(404);
    echo json_encode(["status" => "error", "message" => "User not found"]);
}
