<?php

include_once("../DB/DBConnect.php");

class CheckOutModel {

    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }


    // ===============================
    // GET TODAY'S CHECK-OUT LIST
    // ===============================
    public function getTodayCheckOuts(){

        $today = date("Y-m-d");

        $sql = "
            SELECT
                b.id,
                b.room_id,
                b.checkout_date,
                u.name AS guest_name,
                r.room_number,
                COALESCE(bi.payment_status, 'no bill') AS payment_status
            FROM bookings b
            JOIN users u ON b.guest_id = u.id
            JOIN rooms r ON b.room_id = r.id
            LEFT JOIN billing bi ON bi.booking_id = b.id
            WHERE b.checkout_date = ?
            AND b.status = 'checked_in'
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $today);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }


    // ===============================
    // SEARCH BOOKING FOR CHECK-OUT
    // ===============================
    public function searchCheckOut($search){

        $like = "%" . $search . "%";

        $sql = "
            SELECT
                b.id,
                b.room_id,
                b.checkout_date,
                u.name AS guest_name,
                r.room_number,
                COALESCE(bi.payment_status, 'no bill') AS payment_status
            FROM bookings b
            JOIN users u ON b.guest_id = u.id
            JOIN rooms r ON b.room_id = r.id
            LEFT JOIN billing bi ON bi.booking_id = b.id
            WHERE (r.room_number = ? OR u.name LIKE ?)
            AND b.status = 'checked_in'
            LIMIT 10
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $search, $like);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }


    // ===============================
    // DO CHECK-OUT
    // ===============================
    public function doCheckOut($booking_id, $room_id){

        // Make sure payment is settled first
        $sql = "SELECT payment_status FROM billing
                WHERE booking_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            if($row["payment_status"] !== "paid"){
                return false;
            }
        }

        // Update booking status to checked_out
        $sql2 = "UPDATE bookings SET status = 'checked_out'
                 WHERE id = ? AND status = 'checked_in'";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bind_param("i", $booking_id);
        $stmt2->execute();

        if($stmt2->affected_rows < 1){
            return false;
        }

        // Update room status to dirty (triggers housekeeping)
        $sql3 = "UPDATE rooms SET status = 'dirty' WHERE id = ?";
        $stmt3 = $this->conn->prepare($sql3);
        $stmt3->bind_param("i", $room_id);
        $stmt3->execute();

        return true;
    }
}

?>