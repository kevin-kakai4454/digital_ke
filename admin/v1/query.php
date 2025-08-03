<?php
class Query{
    // users
    public $name, $phone, $email, $pass,$id ;
    private $conn;
    private $users_tbl, $contact_tbl;

    public function __construct($db){
        $this->conn = $db;
        $this->users_tbl = "users";
        $this->contact_tbl = "contacts";
    }

    
    public function register(){
        $register_query = "INSERT INTO $this->users_tbl(user_name,phone,email,pass) VALUES(?,?,?,?)";

        $stmt = $this->conn->prepare($register_query);
        if(!$stmt){
            echo "Error preparing statement: " . $this->conn->error;
            return false;
        }
        
        $stmt->bind_param("ssss", $this->name, $this->phone, $this->email, $this->pass);
        
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
        
    }
    public function login(){
        $login_query = "SELECT * FROM $this->users_tbl WHERE email = ? ";
        $stmt = mysqli_stmt_init($this->conn);
        mysqli_stmt_prepare($stmt,$login_query);
        mysqli_stmt_bind_param($stmt,"s",  $this->email);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function contact_view(){
        $contact_query = "SELECT * FROM $this->contact_tbl ";   
        $stmt = mysqli_stmt_init($this->conn);
        mysqli_stmt_prepare($stmt,$contact_query);
        $stmt->execute();
        return $stmt->get_result();     
    }

    
    public function contact(){
        $contact_query = "SELECT * FROM $this->contact_tbl WHERE id = ?";   
        $stmt = mysqli_stmt_init($this->conn);
        mysqli_stmt_prepare($stmt,$contact_query);
        $stmt->bind_param("i", $this->id);

        $stmt->execute();
        return $stmt->get_result();     
    }

    
    public function mail_check(){
        $contact_query = "SELECT * FROM $this->contact_tbl WHERE email = ?";   
        $stmt = mysqli_stmt_init($this->conn);
        mysqli_stmt_prepare($stmt,$contact_query);
        $stmt->bind_param("s", $this->email);

        $stmt->execute();
        return $stmt->get_result();     
    }
    
    public function delete(){
    $del_query = "DELETE FROM $this->contact_tbl WHERE id = ?";
    $stmt = $this->conn->prepare($del_query);
        if(!$stmt){
            echo "Error preparing statement: " . $this->conn->error;
            return false;
        }
        
    $stmt->bind_param("i", $this->id);
        
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    
    
    }

}