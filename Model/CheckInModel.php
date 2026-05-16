<?php

include_once("../DB/DBConnect.php");

class CheckInModel {

    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }

    public function getTodayCheckIns(){

        $today = date("Y-m-d");

        $sql = "SELECT u.id,u.name, u.email,u.phone,b.id AS booking_id,
                b.checkin_date,
                b.checkout_date,
                b.status,
                b.total_price
                FROM users u
                LEFT JOIN bookings b ON u.id = b.guest_id
                WHERE u.role = 'guest'";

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

    public function searchCheckIn($search){

        $like = "%" . $search . "%";

        $sql = "
            SELECT
                b.id,
                b.guest_id,
                b.room_id,
                b.room_type_id,
                b.checkin_date,
                b.checkout_date,
                b.num_guests,
                b.status,
                u.name AS guest_name,
                rt.name AS room_type_name
            FROM bookings b
            JOIN users u ON b.guest_id = u.id
            JOIN room_types rt ON b.room_type_id = rt.id
            WHERE (b.id = ? OR u.name LIKE ?)
            AND b.status IN ('pending','confirmed')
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


    public function getAvailableRooms($room_type_id){

        $sql = "SELECT id, room_number, floor
            FROM rooms
            WHERE room_type_id = ?
            AND status = 'available'
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $room_type_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }

    public function doCheckIn($booking_id, $room_id){

        $sql = "UPDATE bookings SET status = 'checked_in', room_id = ?
                WHERE id = ? AND status IN ('pending','confirmed')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $room_id, $booking_id);
        $stmt->execute();

        if($stmt->affected_rows < 1){
            return false;
        }

        $sql2 = "UPDATE rooms SET status = 'occupied' WHERE id = ?";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bind_param("i", $room_id);
        $stmt2->execute();

        return true;
    }
}

?>