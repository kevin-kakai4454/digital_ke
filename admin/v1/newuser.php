<?php
include("db.php");
include("query.php");

$db = new Db();

$connect = $db->connect();

$user = new Query($connect);
$user->name = "kelvin kakai";
$user->email = "admin@example.com";
$user->phone = "+254700101155";
$user->pass = "password123";

if($user->register()){
        echo "Registration completed!";
    }else{
        echo "Registration Not completed ! Error occured";
    }