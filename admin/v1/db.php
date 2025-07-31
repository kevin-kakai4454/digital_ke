<?php
class  Db {
    private $host;
    private $user;
    private $pwd;
    private $dbName ;

    private $conn;

    public function connect(){
         $this->host = "localhost";
         $this->user = "root";
         $this->pwd = "";
         $this->dbName = "digital_ke";

         $this->conn= new mysqli($this->host,$this->user,$this->pwd,$this->dbName);
         // $connect = new mysqli(hostname: $servername, username: $username, password: $password, database: $dbname);

         if($this->conn->connect_errno){
            print_r($this->conn->connect_error);
            exit;
         }else{
            //  print_r($this->conn);
            return $this->conn;
         }
    }

}

// $db = new Db();
// $db->connect();