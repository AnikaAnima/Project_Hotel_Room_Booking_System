<?php
session_start();
 
if(!isset($_SESSION["receptionist_email"])){
    echo json_encode(["status" => "fail", "message" => "Unauthorized"]);
    exit;
}

include_once("../Model/WalkInModel.php");
header("Content-Type: application/json");

$WalkInModel = new WalkInModel();

if($_SERVER["REQUEST_METHOD"] === "GET"){

    if(isset($_GET["action"]) && $_GET["action"] === "CheckAvailability"){

        $room_type_id = $_GET["room_type_id"] ?? "";
        $checkin  = $_GET["checkin"] ?? "";
        $checkout = $_GET["checkout"] ?? "";

        $data = $WalkInModel->checkAvailability($room_type_id, $checkin, $checkout);

        echo json_encode(["status" => "success","data"   => $data ]);

        exit;
    }

    if(isset($_GET["action"]) && $_GET["action"] === "SearchGuest"){

        $email = $_GET["email"] ?? "";
        $data = $WalkInModel->searchGuestByEmail($email);

        if($data){
            echo json_encode(["status" => "success", "data" => $data]);
        }else{
            echo json_encode(["status" => "not_found", "message" => "Guest not found"]);
        }

        exit;
    }
}


if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(isset($_POST["action"]) && $_POST["action"] === "RegisterGuest"){

        $name = $_POST["name"]  ?? "";
        $email = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";
        $phone = $_POST["phone"] ?? "";
        $nationality = $_POST["nationality"] ?? "";
        $id_number = $_POST["id_number"] ?? "";

        $guest_id = $WalkInModel->registerGuest($name, $email, $password, $phone, $nationality, $id_number);

        if($guest_id){
            echo json_encode(["status" => "success", "guest_id" => $guest_id, "message" => "Guest registered"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Registration failed. Email may already exist."]);
        }

        exit;
    }

    if(isset($_POST["action"]) && $_POST["action"] === "CreateWalkIn"){

        $guest_id  = $_POST["guest_id"]      ?? "";
        $room_id  = $_POST["room_id"]       ?? "";
        $room_type_id = $_POST["room_type_id"]  ?? "";
        $checkin = $_POST["checkin"]       ?? "";
        $checkout  = $_POST["checkout"]      ?? "";
        $num_guests = $_POST["num_guests"]    ?? 1;

        $result = $WalkInModel->createWalkInBooking($guest_id, $room_id, $room_type_id, $checkin, $checkout, $num_guests);

        if($result){
            echo json_encode(["status" => "success", "message" => "Walk-in booking created and checked in"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Could not create walk-in booking"]);
        }

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>