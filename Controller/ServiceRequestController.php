<?php
session_start();
 
if(!isset($_SESSION["receptionist_email"])){
    echo json_encode(["status" => "fail", "message" => "Unauthorized"]);
    exit;
}
include_once("../Model/ServiceRequestModel.php");
header("Content-Type: application/json");

$ServiceRequestModel = new ServiceRequestModel();

if($_SERVER["REQUEST_METHOD"] === "GET"){

    if(isset($_GET["action"]) && $_GET["action"] === "GetServiceRequests"){

        $status = $_GET["status"] ?? "";
        $data = $ServiceRequestModel->getServiceRequests($status);

        echo json_encode([
            "status" => "success",
            "data"   => $data
        ]);

        exit;
    }
}

if($_SERVER["REQUEST_METHOD"] === "POST"){

    if(isset($_POST["action"]) && $_POST["action"] === "UpdateServiceStatus"){

        $request_id = $_POST["request_id"] ?? "";
        $new_status = $_POST["new_status"] ?? "";

        $result = $ServiceRequestModel->updateServiceStatus($request_id, $new_status);

        if($result){
            echo json_encode(["status" => "success", "message" => "Status updated"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Update failed"]);
        }

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>