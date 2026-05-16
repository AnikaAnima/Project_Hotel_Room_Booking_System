<?php
include_once("../Model/CheckInModel.php");
header("Content-Type: application/json");

$CheckInModel = new CheckInModel();

if($_SERVER["REQUEST_METHOD"] === "GET"){

    
    if(isset($_GET["action"]) && $_GET["action"] === "GetTodayCheckIns"){

        $data = $CheckInModel->getTodayCheckIns();

        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }

   
    if(isset($_GET["action"]) && $_GET["action"] === "SearchCheckIn"){

        $search = $_GET["search"] ?? "";
        $data = $CheckInModel->searchCheckIn($search);
        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }

    
    if(isset($_GET["action"]) && $_GET["action"] === "GetAvailableRooms"){

        $room_type_id = $_GET["room_type_id"] ?? "";
       $data = $CheckInModel->getAvailableRooms($room_type_id);

        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }
}


if($_SERVER["REQUEST_METHOD"] === "POST"){

    if(isset($_POST["action"]) && $_POST["action"] === "DoCheckIn"){

        $booking_id = $_POST["booking_id"] ?? "";
        $room_id    = $_POST["room_id"]    ?? "";

        $result = $CheckInModel->doCheckIn($booking_id, $room_id);

        if($result){
            echo json_encode(["status" => "success", "message" => "Guest checked in successfully"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Check-in failed"]);
        }

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>