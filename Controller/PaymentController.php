<?php
session_start();
 
if(!isset($_SESSION["receptionist_email"])){
    echo json_encode(["status" => "fail", "message" => "Unauthorized"]);
    exit;
}

include_once("../Model/PaymentModel.php");
header("Content-Type: application/json");

$PaymentModel = new PaymentModel();


if($_SERVER["REQUEST_METHOD"] === "GET"){

    if(isset($_GET["action"]) && $_GET["action"] === "GetBill"){
        $booking_id = $_GET["booking_id"] ?? "";

        $data = $PaymentModel->getBill($booking_id);

        if($data){
            echo json_encode(["status" => "success", "data" => $data]);
        }else{
            echo json_encode(["status" => "fail", "message" => "No bill found for this booking"]);
        }

        exit;
    }
}

if($_SERVER["REQUEST_METHOD"] === "POST"){

    if(isset($_POST["action"]) && $_POST["action"] === "ApplyLoyalty"){

        $billing_id = $_POST["billing_id"]  ?? "";
        $guest_id = $_POST["guest_id"] ?? "";
        $booking_id = $_POST["booking_id"] ?? "";
        $redeem_points = $_POST["redeem_points"] ?? 0;

        $result = $PaymentModel->applyLoyaltyDiscount($billing_id, $guest_id, $booking_id, $redeem_points);

        if($result){
            echo json_encode(["status" => "success", "message" => "Discount applied"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Could not apply discount. Check points balance."]);
        }

        exit;
    }

    if(isset($_POST["action"]) && $_POST["action"] === "ProcessPayment"){

        $billing_id = $_POST["billing_id"] ?? "";
        $payment_method  = $_POST["payment_method"]  ?? "";

        $result = $PaymentModel->processPayment($billing_id, $payment_method);

        if($result){
            echo json_encode(["status" => "success", "message" => "Payment processed successfully"]);
        }else{
            echo json_encode(["status" => "fail", "message" => "Payment failed"]);
        }

        exit;
    }
}

echo json_encode(["status" => "fail", "message" => "Invalid Request"]);

?>