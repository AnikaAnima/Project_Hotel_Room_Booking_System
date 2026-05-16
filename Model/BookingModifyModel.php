<?php
include_once("../DB/DBConnect.php");
class BookingModifyModel {
    private $conn;
    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }

    public function getBookingById($booking_id){
        $sql = "SELECT b.id, b.guest_id, b.room_id, b.room_type_id,
                       b.checkin_date, b.checkout_date, b.num_guests,
                       b.total_price, b.status,
                       u.name AS guest_name, rt.name AS room_type_name
                FROM bookings b
                JOIN users u ON b.guest_id = u.id
                JOIN room_types rt ON b.room_type_id = rt.id
                WHERE b.id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if($result->num_rows > 0){ return $result->fetch_assoc(); }
        return null;
    }

    public function modifyBookingDates($booking_id, $new_checkin, $new_checkout, $room_type_id){
        $sql = "SELECT COUNT(*) AS conflict FROM bookings b
                JOIN rooms r ON b.room_id = r.id
                WHERE r.room_type_id = ? AND b.id != ?
                AND b.status IN ('confirmed','checked_in','pending')
                AND b.checkin_date < ? AND b.checkout_date > ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiss", $room_type_id, $booking_id, $new_checkout, $new_checkin);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if($result["conflict"] > 0){ return false; }

        $sql2 = "SELECT price_per_night FROM room_types WHERE id = ? LIMIT 1";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bind_param("i", $room_type_id);
        $stmt2->execute();
        $price_row = $stmt2->get_result()->fetch_assoc();
        $d1 = new DateTime($new_checkin);
        $d2 = new DateTime($new_checkout);
        $nights = $d2->diff($d1)->days;
        if($nights < 1){ return false; }
        $total_price = $price_row["price_per_night"] * $nights;

        $sql3 = "UPDATE bookings SET checkin_date = ?, checkout_date = ?, total_price = ? WHERE id = ?";
        $stmt3 = $this->conn->prepare($sql3);
        $stmt3->bind_param("ssdi", $new_checkin, $new_checkout, $total_price, $booking_id);
        $stmt3->execute();
        return $stmt3->affected_rows > 0;
    }

    public function handleEarlyLate($booking_id, $request_type, $datetime){
        $sql = "SELECT checkin_date, checkout_date, room_id FROM bookings WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $booking_id);
        $stmt->execute();
        $booking = $stmt->get_result()->fetch_assoc();
        if(!$booking){ return "Booking not found"; }
        $room_id = $booking["room_id"];

        if($request_type === "early_checkin"){
            $sql2 = "SELECT COUNT(*) AS conflict FROM bookings
                     WHERE room_id = ? AND id != ?
                     AND status IN ('confirmed','checked_in','pending')
                     AND checkout_date > ?";
            $stmt2 = $this->conn->prepare($sql2);
            $stmt2->bind_param("iis", $room_id, $booking_id, $datetime);
            $stmt2->execute();
            $conflict = $stmt2->get_result()->fetch_assoc();
            if($conflict["conflict"] > 0){
                return "Early check-in DECLINED — room is occupied before your booking";
            }
            return "Early check-in APPROVED for " . $datetime;

        } elseif($request_type === "late_checkout"){
            $sql3 = "SELECT COUNT(*) AS conflict FROM bookings
                     WHERE room_id = ? AND id != ?
                     AND status IN ('confirmed','pending')
                     AND checkin_date < ?";
            $stmt3 = $this->conn->prepare($sql3);
            $stmt3->bind_param("iis", $room_id, $booking_id, $datetime);
            $stmt3->execute();
            $conflict = $stmt3->get_result()->fetch_assoc();
            if($conflict["conflict"] > 0){
                return "Late check-out DECLINED — room is booked after your checkout";
            }
            return "Late check-out APPROVED until " . $datetime;
        }
        return "Invalid request type";
    }
}
?>