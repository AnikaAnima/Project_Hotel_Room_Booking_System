<?php
session_start();
include_once("../Model/ReceptionistModel.php");
header("Content-Type: application/json");

if($_SERVER["REQUEST_METHOD"] === "POST"){

    if(isset($_POST["action"]) && $_POST["action"] === "Login"){

        $email    = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";

        $LoginModel = new Login_Model();
        $result = $LoginModel->LoginReceptionist($email, $password);

        if($result){
            $_SESSION["receptionist_email"] = $email;
            echo json_encode(["status" => "success", "message" => "Login successful"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Invalid email or password"]);
        }

        exit;
    }

}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>