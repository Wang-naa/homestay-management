<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BookingModel.php'; // Bạn sẽ cần tạo file này

class BookingController {
    private $bookingModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->bookingModel = new BookingModel($db);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Lấy dữ liệu từ form
            $data = $_POST;
            
            // Kiểm tra trùng lịch (Logic này sẽ nằm trong Model)
            if ($this->bookingModel->isRoomAvailable($data['room_id'], $data['check_in_date'], $data['check_out_date'])) {
                $this->bookingModel->saveBooking($data);
                echo "Đặt phòng thành công!";
            } else {
                echo "Phòng đã bị đặt trong khoảng thời gian này, vui lòng chọn ngày khác.";
            }
        } else {
            require_once __DIR__ . '/../views/client/booking_form.php';
        }
    }
}
?>