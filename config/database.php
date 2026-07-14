<?php
class Database {
    private $host = "localhost";
    private $db_name = "homestay_management";
    private $username = "root"; // Mặc định của XAMPP
    private $password = "";     // Mặc định của XAMPP thường để trống
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // echo "Kết nối thành công!"; // Bỏ comment dòng này để test thử
        } catch(PDOException $exception) {
            echo "Lỗi kết nối: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>