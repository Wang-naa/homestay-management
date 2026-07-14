<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// MẶC ĐỊNH bây giờ sẽ là trang chủ ('home')
$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'home';

if ($controllerName === 'room') {
    require_once 'controllers/RoomController.php';
    $controller = new RoomController();
    $controller->handleRequest();
} 
elseif ($controllerName === 'home') {
    require_once 'controllers/HomeController.php';
    $controller = new HomeController();
    $controller->index();
} 
elseif ($controllerName === 'booking') {
    require_once 'controllers/BookingController.php';
    $controller = new BookingController();
    $controller->create();
}
else {
    echo "<h1>Lỗi 404 - Không tìm thấy trang.</h1>";
}
?>