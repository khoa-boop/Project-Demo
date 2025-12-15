<?php
class Auth {
    // 1. Kiểm tra xem đã đăng nhập chưa (Trả về True/False)
    public static function check() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    // 2. Yêu cầu phải đăng nhập (Nếu chưa -> Chuyển hướng về Login)
    public static function requireLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
            header("Location: index.php?page=login");
            exit;
        }
    }

    // 3. Yêu cầu phải là Admin (Chặn truy cập nếu không phải admin)
    public static function requireAdmin() {
        self::requireLogin(); 

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?page=home");
            exit;
        }
    }

    // [QUAN TRỌNG] 4. Hàm trả về True/False để check quyền Admin (Sửa lỗi undefined method)
    public static function isAdmin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        // Trả về TRUE nếu đã đăng nhập VÀ role là admin
        return isset($_SESSION['user_id']) && 
               isset($_SESSION['role']) && 
               $_SESSION['role'] === 'admin';
    }

    // 5. Lấy ID user hiện tại
    public static function id() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return $_SESSION['user_id'] ?? null;
    }

    // 6. Lấy thông tin user đầy đủ
    public static function user() {
        if (self::check()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'role' => $_SESSION['role'],
                'avatar' => $_SESSION['avatar'] ?? null
            ];
        }
        return null;
    }
}
?>