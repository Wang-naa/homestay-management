<?php
// Sử dụng __DIR__ để lấy đường dẫn tuyệt đối từ thư mục controllers
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/RoomModel.php';

class RoomController {
    private $roomModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->roomModel = new RoomModel($db);
    }

    public function handleRequest() {
        $action = isset($_GET['action']) ? $_GET['action'] : 'index';

        switch ($action) {
            case 'create':
                $this->create();
                break;
            case 'edit':
                $this->edit();
                break;
            case 'delete':
                $this->delete();
                break;
            case 'index':
            default:
                $this->index();
                break;
        }
    }

    private function index() {
        $rooms = $this->roomModel->getAllRooms();
        // Sửa lại đường dẫn gọi View
        require_once __DIR__ . '/../views/admin/room_list.php';
    }

    private function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type_id = $_POST['type_id'];
            $room_name = $_POST['room_name'];
            $price = $_POST['price'];
            $capacity = $_POST['capacity'];
            $description = $_POST['description'];
            $status = $_POST['status'];
            
            $image_url = 'default.jpg'; 

            if ($this->roomModel->createRoom($type_id, $room_name, $price, $capacity, $description, $image_url, $status)) {
                header("Location: index.php?controller=room&action=index");
                exit();
            } else {
                $error = "Có lỗi xảy ra khi thêm phòng.";
                // Sửa lại đường dẫn gọi View
                require_once __DIR__ . '/../views/admin/room_form.php';
            }
        } else {
            // Sửa lại đường dẫn gọi View
            require_once __DIR__ . '/../views/admin/room_form.php';
        }
    }

    private function edit() {
        $room_id = $_GET['id'];
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type_id = $_POST['type_id'];
            $room_name = $_POST['room_name'];
            $price = $_POST['price'];
            $capacity = $_POST['capacity'];
            $description = $_POST['description'];
            $status = $_POST['status'];
            $image_url = $_POST['old_image']; 

            if ($this->roomModel->updateRoom($room_id, $type_id, $room_name, $price, $capacity, $description, $image_url, $status)) {
                header("Location: index.php?controller=room&action=index");
                exit();
            }
        } else {
            $room = $this->roomModel->getRoomById($room_id);
            // Sửa lại đường dẫn gọi View
            require_once __DIR__ . '/../views/admin/room_form.php';
        }
    }

    private function delete() {
        if (isset($_GET['id'])) {
            $this->roomModel->deleteRoom($_GET['id']);
        }
        header("Location: index.php?controller=room&action=index");
        exit();
    }
}
?>