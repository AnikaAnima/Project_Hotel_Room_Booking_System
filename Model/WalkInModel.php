<?php
include_once("../DB/DBConnect.php");

class WalkInModel {
    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }

    public function checkAvailability($room_type_id, $checkin, $checkout){      
        $sql = "SELECT r.id, r.room_number, r.floor, rt.name AS room_type_name, rt.price_per_night
            FROM rooms r
            JOIN room_types rt ON r.room_type_id = rt.id
            WHERE r.room_type_id = ?
            AND r.status = 'available'
            AND r.id NOT IN (
            SELECT room_id FROM bookings
            WHERE status IN ('confirmed','checked_in','pending')
            AND checkin_date < ?
            AND checkout_date > ?
            )
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $room_type_id, $checkout, $checkin);
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }

    public function searchGuestByEmail($email){

        $sql = "SELECT id, name, email, phone, nationality, id_number
                FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0){
            return $result->fetch_assoc();
        }

        return null;
    }
    public function registerGuest($name, $email, $password, $phone, $nationality, $id_number){

        $sql = "INSERT INTO users (name, email, password_hash, phone, nationality, id_number, role)
                VALUES (?, ?, ?, ?, ?, ?, 'guest')";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $name, $email, $password, $phone, $nationality, $id_number);
        $stmt->execute();

        if($stmt->affected_rows > 0){
            return $this->conn->insert_id;
        }

        return null;
    }
    public function createWalkInBooking($guest_id, $room_id, $room_type_id, $checkin, $checkout, $num_guests){

      
        $sql = "SELECT price_per_night FROM room_types WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $room_type_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if(!$result){
            return false;
        }

        $price_per_night = $result["price_per_night"];

        $d1 = new DateTime($checkin);
        $d2 = new DateTime($checkout);
        $nights = $d2->diff($d1)->days;

        if($nights < 1){
            return false;
        }

        $total_price = $price_per_night * $nights;

        $sql2 = "INSERT INTO bookings
                    (guest_id, room_id, room_type_id, checkin_date, checkout_date, num_guests, total_price, status, source)
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'checked_in', 'walk_in')";

        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bind_param("iiissid", $guest_id, $room_id, $room_type_id, $checkin, $checkout, $num_guests, $total_price);
        $stmt2->execute();

        if($stmt2->affected_rows < 1){
            return false;
        }

        $sql3 = "UPDATE rooms SET status = 'occupied' WHERE id = ?";
        $stmt3 = $this->conn->prepare($sql3);
        $stmt3->bind_param("i", $room_id);
        $stmt3->execute();

        return true;
    }
}

?>