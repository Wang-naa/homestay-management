<?php
// Bật hiển thị lỗi để dễ debug trong quá trình code (khi web chạy thật thì nên tắt)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Lấy thông tin controller từ URL (Ví dụ: index.php?controller=room)
// Nếu không có, mặc định sẽ gọi 'room'
$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'room';

// Điều hướng (Routing)
if ($controllerName === 'room') {
    require_once 'controllers/RoomController.php';
    $controller = new RoomController();
    $controller->handleRequest();
} else {
    echo "<h1>Lỗi 404 - Không tìm thấy trang (Controller không tồn tại).</h1>";
}
?>