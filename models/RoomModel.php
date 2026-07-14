<?php
class RoomModel {
    private $conn;

    // Hàm khởi tạo nhận kết nối CSDL từ file database.php
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // 1. Lấy danh sách tất cả các phòng (kèm tên loại phòng)
    public function getAllRooms() {
        $query = "SELECT r.*, t.type_name 
                  FROM room r 
                  LEFT JOIN room_type t ON r.type_id = t.type_id 
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Lấy thông tin chi tiết của 1 phòng theo ID
    public function getRoomById($room_id) {
        $query = "SELECT * FROM room WHERE room_id = :room_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_id', $room_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // 3. Thêm phòng mới
    public function createRoom($type_id, $room_name, $price, $capacity, $description, $image_url, $status) {
        $query = "INSERT INTO room (type_id, room_name, price, capacity, description, image_url, status) 
                  VALUES (:type_id, :room_name, :price, :capacity, :description, :image_url, :status)";
        
        $stmt = $this->conn->prepare($query);
        
        // Làm sạch và gán dữ liệu (Binding)
        $stmt->bindParam(':type_id', $type_id, PDO::PARAM_INT);
        $stmt->bindParam(':room_name', $room_name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':capacity', $capacity, PDO::PARAM_INT);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':status', $status);

        return $stmt->execute(); // Trả về true nếu thành công, false nếu thất bại
    }

    // 4. Cập nhật thông tin phòng
    public function updateRoom($room_id, $type_id, $room_name, $price, $capacity, $description, $image_url, $status) {
        $query = "UPDATE room 
                  SET type_id = :type_id, room_name = :room_name, price = :price, 
                      capacity = :capacity, description = :description, 
                      image_url = :image_url, status = :status 
                  WHERE room_id = :room_id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':room_id', $room_id, PDO::PARAM_INT);
        $stmt->bindParam(':type_id', $type_id, PDO::PARAM_INT);
        $stmt->bindParam(':room_name', $room_name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':capacity', $capacity, PDO::PARAM_INT);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':image_url', $image_url);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }

    // 5. Xóa phòng
    public function deleteRoom($room_id) {
        $query = "DELETE FROM room WHERE room_id = :room_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_id', $room_id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>