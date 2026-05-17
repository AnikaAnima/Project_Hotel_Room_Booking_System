<?php
include_once("../DB/DBConnect.php");


class Login_Model {
    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }
    
    public function LoginReceptionist(string $email, string $password){

        $sql = "SELECT password_hash FROM users WHERE email = ?
            AND role = ?
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        $role = "receptionist";
        $stmt->bind_param("ss", $email, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            if($row["password_hash"] === $password){
                return true;
            }
        }

        return false;
    }

}

?>