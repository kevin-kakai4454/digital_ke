<?php
include("db.php");
include("query.php");

$db = new Db();

$connect = $db->connect();

$user = new Query($connect);
$user->name = "kelvin kakai";
$user->phone = "+254700101155";
$user->pass = "password123";
$user->email = "admin@example.com";

if($user_data->num_rows > 0){
        echo "Registration Not completed ! Error occured";
}else{
    if($user->register()){
        echo "Registration completed!";
    }else{
        echo "Registration Not completed ! Error occured";
    }
}