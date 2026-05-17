<?php
session_start();
 
if(!isset($_SESSION["receptionist_email"])){
    echo json_encode(["status" => "fail", "message" => "Unauthorized"]);
    exit;
}

include_once("../Model/BookingModifyModel.php");
header("Content-Type: application/json");

$BookingModifyModel = new BookingModifyModel();

if($_SERVER["REQUEST_METHOD"] === "GET"){
    if(isset($_GET["action"]) && $_GET["action"] === "GetBooking"){
        $booking_id = $_GET["booking_id"] ?? "";
        $data = $BookingModifyModel->getBookingById($booking_id);
        if($data){
            echo json_encode(["status" => "success", "data" => $data]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Booking not found"]);
        }
        exit;
    }
}

if($_SERVER["REQUEST_METHOD"] === "POST"){
    if(isset($_POST["action"]) && $_POST["action"] === "ModifyDates"){
        $booking_id = $_POST["booking_id"]   ?? "";
        $new_checkin = $_POST["new_checkin"]  ?? "";
        $new_checkout = $_POST["new_checkout"] ?? "";
        $room_type_id = $_POST["room_type_id"] ?? "";
        $result = $BookingModifyModel->modifyBookingDates($booking_id, $new_checkin, $new_checkout, $room_type_id);
        
        if($result){
            echo json_encode(["status" => "success", "message" => "Booking dates updated"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Could not update dates. Room may not be available."]);
        }
        exit;
    }
    if(isset($_POST["action"]) && $_POST["action"] === "EarlyLate"){
        
        $booking_id = $_POST["booking_id"]  ?? "";
        $request_type = $_POST["request_type"] ?? "";
        $datetime = $_POST["datetime"] ?? "";
        $result = $BookingModifyModel->handleEarlyLate($booking_id, $request_type, $datetime);

        echo json_encode(["status" => "success", "message" => $result]);
        exit;
    }
}
echo json_encode(["status" => "fail", "message" => "Invalid Request"]);
?>