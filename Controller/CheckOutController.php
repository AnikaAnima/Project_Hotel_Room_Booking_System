<?php

session_start();
include_once("../Model/CheckOutModel.php");

header("Content-Type: application/json");

$CheckOutModel = new CheckOutModel();


// ===============================
// GET REQUESTS
// ===============================
if($_SERVER["REQUEST_METHOD"] === "GET"){

    // Today's expected check-outs
    if(isset($_GET["action"]) && $_GET["action"] === "GetTodayCheckOuts"){

        $data = $CheckOutModel->getTodayCheckOuts();

        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }

    // Search booking for check-out
    if(isset($_GET["action"]) && $_GET["action"] === "SearchCheckOut"){

        $search = $_GET["search"] ?? "";

        $data = $CheckOutModel->searchCheckOut($search);

        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }
}


// ===============================
// POST — DO CHECK-OUT
// ===============================
if($_SERVER["REQUEST_METHOD"] === "POST"){

    if(isset($_POST["action"]) && $_POST["action"] === "DoCheckOut"){

        $booking_id = $_POST["booking_id"] ?? "";
        $room_id    = $_POST["room_id"]    ?? "";

        $result = $CheckOutModel->doCheckOut($booking_id, $room_id);

        if($result){
            echo json_encode(["status" => "success", "message" => "Guest checked out successfully"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Check-out failed. Please ensure the bill is paid first."]);
        }

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>