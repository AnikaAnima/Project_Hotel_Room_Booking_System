<?php
session_start();
 
if(!isset($_SESSION["receptionist_email"])){
    echo json_encode(["status" => "fail", "message" => "Unauthorized"]);
    exit;
}
include_once("../Model/RoomStatusModel.php");
header("Content-Type: application/json");
$RoomStatusModel = new RoomStatusModel();


if($_SERVER["REQUEST_METHOD"] === "GET"){

    if(isset($_GET["action"]) && $_GET["action"] === "GetRoomStatus"){

        $status = $_GET["status"] ?? "";
        $room_type_id = $_GET["room_type_id"] ?? "";

        $data = $RoomStatusModel->getRoomStatus($status, $room_type_id);

        echo json_encode([
            "status" => "success",
            "data" => $data
        ]);

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>