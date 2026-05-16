<?php
include_once("../DB/DBConnect.php");

class DailyReportModel {

    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }


    
    public function getDailyReport($date){

        $report = [];

        
        $sql = "SELECT COUNT(*) AS total FROM bookings
                WHERE checkin_date = ? AND status IN ('checked_in','checked_out')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $report["total_arrivals"] = $stmt->get_result()->fetch_assoc()["total"];


        
        $sql = "SELECT COUNT(*) AS total FROM bookings
                WHERE checkout_date = ? AND status = 'checked_out'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $report["total_departures"] = $stmt->get_result()->fetch_assoc()["total"];


        
        $sql = "SELECT COUNT(*) AS total FROM bookings
                WHERE checkin_date = ? AND source = 'walk_in'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $report["total_walkins"] = $stmt->get_result()->fetch_assoc()["total"];


        
        $sql = "SELECT COALESCE(SUM(bi.total_amount), 0) AS revenue
                FROM billing bi
                JOIN bookings b ON bi.booking_id = b.id
                WHERE DATE(bi.paid_at) = ?
                AND bi.payment_status = 'paid'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $report["revenue_collected"] = $stmt->get_result()->fetch_assoc()["revenue"];


        
        $sql = "SELECT COUNT(*) AS total FROM rooms WHERE status = 'occupied'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $report["rooms_occupied"] = $stmt->get_result()->fetch_assoc()["total"];


        
        $sql = "SELECT COUNT(*) AS total FROM rooms WHERE status = 'available'";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $report["rooms_available"] = $stmt->get_result()->fetch_assoc()["total"];

        return $report;
    }
}

?>