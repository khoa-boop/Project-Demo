<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'engverse_db'; // Tên DB của bạn
    private $username = 'root';       // User mặc định của Laragon
    private $password = '';           // Pass mặc định của Laragon
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            
            $this->conn = new PDO($dsn, $this->username, $this->password);
            
            // Cấu hình hiển thị lỗi và chế độ lấy dữ liệu
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
        } catch(PDOException $exception) {
            die("Lỗi kết nối cơ sở dữ liệu: " . $exception->getMessage());
        }

        return $this->conn;
    }
}
?>