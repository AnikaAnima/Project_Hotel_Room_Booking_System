<?php
include_once("../DB/DBConnect.php");

class PaymentModel {
    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }

    public function getBill($booking_id){

        $sql = " SELECT
                bi.id AS billing_id,
                bi.booking_id,
                bi.guest_id,
                bi.base_amount,
                bi.extras_amount,
                bi.discount_amount,
                bi.total_amount,
                bi.payment_status,
                bi.payment_method,
                lp.balance AS loyalty_balance
            FROM billing bi
            LEFT JOIN (
                SELECT guest_id, SUM(balance) AS balance
                FROM loyalty_points
                GROUP BY guest_id
            ) lp ON lp.guest_id = bi.guest_id
            WHERE bi.booking_id = ?
            LIMIT 1
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            return $result->fetch_assoc();
        }

        return null;
    }

    public function applyLoyaltyDiscount($billing_id, $guest_id, $booking_id, $redeem_points){

        $sql = "SELECT SUM(balance) AS balance FROM loyalty_points WHERE guest_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $guest_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        $balance = $result["balance"] ?? 0;

        if($redeem_points > $balance){
            return false;
        }

        $discount = $redeem_points;

        $sql2 = "UPDATE billing
                 SET discount_amount = discount_amount + ?,
                     total_amount = total_amount - ?
                 WHERE id = ?";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bind_param("ddi", $discount, $discount, $billing_id);
        $stmt2->execute();

        if($stmt2->affected_rows < 1){
            return false;
        }

        $sql3 = "INSERT INTO loyalty_points (guest_id, booking_id, points_earned, points_used, balance)
                 VALUES (?, ?, 0, ?, ?)";
        $negative_balance = -$redeem_points;
        $stmt3 = $this->conn->prepare($sql3);
        $stmt3->bind_param("iiii", $guest_id, $booking_id, $redeem_points, $negative_balance);
        $stmt3->execute();

        return true;
    }

    public function processPayment($billing_id, $payment_method){

        $paid_at = date("Y-m-d H:i:s");

        $sql = "UPDATE billing
                SET payment_method = ?,
                    payment_status = 'paid',
                    paid_at = ?
                WHERE id = ? AND payment_status = 'pending'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $payment_method, $paid_at, $billing_id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }
}

?>