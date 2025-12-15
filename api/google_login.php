<?php
session_start();

// 1. IMPORT CẤU HÌNH & DATABASE (Thứ tự quan trọng)
require_once '../config/config.php';   // Để lấy DB_HOST, DB_USER...
require_once '../config/database.php'; // Để lấy Class Database
require_once '../models/AccountModel.php';

header('Content-Type: application/json');

// 2. KẾT NỐI DATABASE (KIỂU MỚI)
try {
    // Vì Database giờ là Class, phải khởi tạo nó bằng 'new'
    $db = new Database(); 
    $pdo = $db->getConnection(); 
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi kết nối CSDL: ' . $e->getMessage()]);
    exit;
}

// 3. NHẬN DỮ LIỆU TỪ CLIENT
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['credential'])) {
    echo json_encode(['success' => false, 'message' => 'Không tìm thấy Token']);
    exit;
}

// 4. GIẢI MÃ TOKEN (Giữ nguyên code của bạn)
function decode_google_token($jwt) {
    $parts = explode('.', $jwt);
    if (count($parts) != 3) return null;
    $payload = base64_decode(str_replace(['-', '_'], ['+', '/'], $parts[1]));
    return json_decode($payload, true);
}

$googleUser = decode_google_token($input['credential']);

if (!$googleUser) {
    echo json_encode(['success' => false, 'message' => 'Token không hợp lệ']);
    exit;
}

// 5. GỌI MODEL XỬ LÝ
try {
    $accountModel = new AccountModel($pdo); // Bây giờ biến $pdo đã có giá trị đúng
    
    // Xử lý lưu user
    $user = $accountModel->handleGoogleUser($googleUser);

    if ($user) {
        // Tái tạo Session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['avatar'] = !empty($user['avatar']) ? $user['avatar'] : null;
        $_SESSION['user_level'] = $user['target_level'] ?? 'A1'; // Hoặc current_level

        // Xử lý chuyển hướng
        $redirect = $_SESSION['redirect_url'] ?? 'index.php?page=home';
        unset($_SESSION['redirect_url']);

        echo json_encode([
            'success' => true, 
            'message' => 'Đăng nhập thành công',
            'redirect' => $redirect 
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Lỗi DB: Không thể lưu user']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()]);
}
?>