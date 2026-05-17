<?php
session_start();
 
if(!isset($_SESSION["receptionist_email"])){
    echo json_encode(["status" => "fail", "message" => "Unauthorized"]);
    exit;
}

include_once("../Model/DailyReportModel.php");
header("Content-Type: application/json");

$DailyReportModel = new DailyReportModel();


if($_SERVER["REQUEST_METHOD"] === "GET"){

    if(isset($_GET["action"]) && $_GET["action"] === "GetDailyReport"){

        $date = $_GET["date"] ?? date("Y-m-d");
        $data = $DailyReportModel->getDailyReport($date);

        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>