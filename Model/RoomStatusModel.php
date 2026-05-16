<?php
include_once("../DB/DBConnect.php");

class RoomStatusModel {
    private $conn;

    public function __construct(){
        $db = new DBConnect();
        $this->conn = $db->connect();
    }
    public function getRoomStatus($status, $room_type_id){

        $sql = " SELECT
                r.id,
                r.room_number,
                r.floor,
                r.status,
                r.notes,
                rt.name AS room_type_name
            FROM rooms r
            JOIN room_types rt ON r.room_type_id = rt.id
            WHERE 1=1
        ";

        $params = [];
        $types  = "";

        if(!empty($status)){
            $sql .= " AND r.status = ?";
            $params[] = $status;
            $types   .= "s";
        }

        if(!empty($room_type_id)){
            $sql .= " AND r.room_type_id = ?";
            $params[] = $room_type_id;
            $types   .= "i";
        }

        $sql .= " ORDER BY r.floor ASC, r.room_number ASC";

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
}

?>