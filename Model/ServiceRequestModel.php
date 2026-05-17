<?php
include_once("../DB/DBConnect.php");

class ServiceRequestModel {
    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }

    public function getServiceRequests($status){
        $sql = " SELECT
                sr.id,
                sr.service_type,
                sr.description,
                sr.status,
                sr.requested_at,
                u.name AS guest_name,
                r.room_number
            FROM service_requests sr
            JOIN users u ON sr.guest_id = u.id
            JOIN rooms r ON sr.room_id = r.id
            WHERE 1=1
        ";

        $params = [];
        $types = "";

        if(!empty($status)){
            $sql .= " AND sr.status = ?";
            $params[] = $status;
            $types .= "s";
        }

        $sql .= " ORDER BY sr.requested_at DESC";
        $stmt = $this->conn->prepare($sql);

        if(!empty($params)){
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $data = [];
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }

        return $data;
    }

    public function updateServiceStatus($request_id, $new_status){

        $sql = "UPDATE service_requests SET status = ? WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $new_status, $request_id);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }
}

?>