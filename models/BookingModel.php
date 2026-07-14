<?php
class BookingModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Kiểm tra xem phòng có trống trong khoảng ngày chọn không
    public function isRoomAvailable($room_id, $check_in, $check_out) {
        $query = "SELECT COUNT(*) FROM booking 
                  WHERE room_id = :room_id 
                  AND status != 'da_huy'
                  AND (:check_in < check_out_date AND :check_out > check_in_date)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':room_id', $room_id);
        $stmt->bindParam(':check_in', $check_in);
        $stmt->bindParam(':check_out', $check_out);
        $stmt->execute();
        
        return $stmt->fetchColumn() == 0; // Nếu bằng 0 nghĩa là không có đơn nào trùng
    }

    // Lưu đơn đặt phòng vào CSDL
    public function saveBooking($data) {
        $query = "INSERT INTO booking (room_id, guest_name, guest_phone, check_in_date, check_out_date, status) 
                  VALUES (:room_id, :guest_name, :guest_phone, :check_in, :check_out, 'cho_duyet')";
        
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':room_id' => $data['room_id'],
            ':guest_name' => $data['guest_name'],
            ':guest_phone' => $data['guest_phone'],
            ':check_in' => $data['check_in_date'],
            ':check_out' => $data['check_out_date']
        ]);
    }
}
?>