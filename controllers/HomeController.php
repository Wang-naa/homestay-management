<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/RoomModel.php';

class HomeController {
    private $roomModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->roomModel = new RoomModel($db);
    }

    // Giao diện mặc định của trang chủ
    public function index() {
        // Lấy toàn bộ danh sách phòng để hiển thị cho khách [cite: 157]
        $rooms = $this->roomModel->getAllRooms();
        
        // Gọi file giao diện khách hàng
        require_once __DIR__ . '/../views/client/home.php';
    }
}
?>