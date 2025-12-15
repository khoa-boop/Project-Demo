<?php
require_once 'models/AccountModel.php';

class AccountController {
    private $model;

    public function __construct($pdo) {
        $this->model = new AccountModel($pdo);
    }

    // --- HELPER: TẠO SESSION USER ---
    private function createUserSession($user) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['avatar'] = !empty($user['avatar']) ? $user['avatar'] : null;
        $_SESSION['user_level'] = $user['target_level'] ?? 'A1';
        $_SESSION['target_level'] = $user['target_level'] ?? 'A1';
        $_SESSION['current_level'] = $user['current_level'] ?? 'A1';
        $redirect = $_SESSION['redirect_url'] ?? 'index.php?page=home';
        unset($_SESSION['redirect_url']);
        
        header("Location: " . $redirect);
        exit;
    }

    // --- 1. ĐĂNG KÝ (Đã tích hợp Placement Test) ---
    public function register() {
        // Nếu đã đăng nhập thì đá về Home
        if (isset($_SESSION['user_id'])) { header("Location: index.php?page=home"); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim(htmlspecialchars($_POST['username']));
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];

            // Validation
            if ($password !== $confirm) {
                $_SESSION['flash_msg'] = ['type' => 'warning', 'text' => 'Mật khẩu xác nhận không khớp!'];
            } elseif ($this->model->userExists($username, $email)) {
                $_SESSION['flash_msg'] = ['type' => 'warning', 'text' => 'Tên đăng nhập hoặc Email đã tồn tại!'];
            } else {
                $defaultAvatar = 'https://cdn-icons-png.flaticon.com/512/4712/4712027.png';

                // --- [LOGIC QUAN TRỌNG] LẤY LEVEL TỪ BÀI TEST ---
                $initialLevel = 'A1'; // Mặc định
                if (isset($_SESSION['placement_level'])) {
                    $initialLevel = $_SESSION['placement_level'];
                }
                // ------------------------------------------------

                // Gọi hàm register trong Model (cần đảm bảo Model nhận thêm $initialLevel)
                // Giả sử hàm register của bạn là: register($username, $email, $password, $avatar, $level)
                if ($this->model->register($username, $email, $password, $defaultAvatar, $initialLevel)) {
                    
                    // Xóa session bài test sau khi lưu thành công
                    unset($_SESSION['placement_level']);
                    unset($_SESSION['placement_score']);

                    $_SESSION['flash_msg'] = ['type' => 'success', 'text' => "Đăng ký thành công! Trình độ của bạn là $initialLevel. Hãy đăng nhập ngay."];
                    header("Location: index.php?page=login");
                    exit;
                } else {
                    $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => 'Đăng ký thất bại!'];
                }
            }
        }
        include 'views/account/register.php';
    }

    // --- 2. ĐĂNG NHẬP ---
    public function login() {
        if (isset($_SESSION['user_id'])) { header("Location: index.php?page=home"); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $identifier = trim($_POST['identifier']);
            $password = $_POST['password'];
            $user = $this->model->getUserByLogin($identifier);

            if ($user && password_verify($password, $user['password'])) {
                $this->createUserSession($user);
            } else {
                $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => 'Sai tên đăng nhập hoặc mật khẩu!'];
                header("Location: index.php?page=login");
                exit;
            }
        }
        include 'views/account/login.php';
    }

    // --- 3. DASHBOARD ---
    public function dashboard() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?page=login"); exit; }

        $userId = $_SESSION['user_id'];
        $user = $this->model->getUserInfo($userId);
        
        $_SESSION['avatar'] = !empty($user['avatar']) ? $user['avatar'] : null;
        $_SESSION['user_level'] = $user['target_level'] ?? 'A1';

        $stats = $this->model->getStats($userId);
        $summary = [
            'reading' => 0, 'listening' => 0, 'vocabulary' => 0, 
            'grammar' => 0, 'writing' => 0, 'speaking' => 0
        ];
        
        if ($stats) {
            foreach ($stats as $row) {
                $type = $row['skill_type'];
                $count = $row['count'];
                if ($type === 'vocab_word') $summary['vocabulary'] += $count;
                elseif (isset($summary[$type])) $summary[$type] = $count;
            }
        }

        include 'views/account/dashboard.php';
    }

    // ... (Các hàm update_profile, get_history, logout giữ nguyên như cũ) ...
    // --- 4. CẬP NHẬT PROFILE ---
    public function update_profile() {
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?page=login"); exit; }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $bio = trim(htmlspecialchars($_POST['bio'] ?? ''));
            $targetLevel = $_POST['target_level'] ?? 'A1';
            
            // Lấy thông tin cũ
            $currentUser = $this->model->getUserInfo($userId);
            $finalAvatar = $currentUser['avatar'] ?? null;

            // Xử lý upload ảnh
            if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
                $dir = 'assets/uploads/avatars/';
                if (!is_dir($dir)) mkdir($dir, 0777, true);
                
                $ext = pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION);
                $name = 'user_' . $userId . '_' . time() . '.' . $ext;
                
                if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], $dir . $name)) {
                    $finalAvatar = $dir . $name;
                }
            } elseif (!empty($_POST['system_avatar'])) {
                $finalAvatar = $_POST['system_avatar'];
            }

            // Xử lý đổi mật khẩu
            if (!empty($_POST['new_password'])) {
                $this->model->changePassword($userId, $_POST['new_password']);
            }

            // Lưu DB
            $result = $this->model->updateProfile($userId, $finalAvatar, $bio, $targetLevel);
            
            if ($result) {
                $_SESSION['avatar'] = $finalAvatar;
                $_SESSION['user_level'] = $targetLevel;
                $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Cập nhật hồ sơ thành công!'];
            } else {
                $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => 'Lỗi hệ thống! Không thể lưu dữ liệu.'];
            }

            header("Location: index.php?page=dashboard");
            exit;
        }
    }

    // --- 5. API LẤY LỊCH SỬ (AJAX) ---
    public function get_history() {
        if (!isset($_SESSION['user_id'])) exit;

        $skill = $_GET['skill'] ?? '';
        $data = $this->model->getHistoryDetail($_SESSION['user_id'], $skill);

        if (empty($data)) {
            echo '<div class="text-center p-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i><p>Chưa có dữ liệu lịch sử.</p></div>';
        } else {
            echo '<div class="list-group list-group-flush">';
            foreach ($data as $row) {
                $date = date('d/m H:i', strtotime($row['completed_at']));
                
                // Logic hiển thị Badge màu cho điểm Band
                $subtitleHtml = "";
                if (!empty($row['subtitle'])) {
                    $subText = $row['subtitle'];
                    
                    if (strpos($subText, 'Band') !== false) {
                        // Trích xuất điểm số
                        $scoreVal = floatval(preg_replace('/[^0-9.]/', '', $subText));
                        
                        $badgeColor = 'bg-secondary';
                        if ($scoreVal >= 7.0) $badgeColor = 'bg-success'; 
                        elseif ($scoreVal >= 5.5) $badgeColor = 'bg-primary';
                        elseif ($scoreVal >= 4.0) $badgeColor = 'bg-warning text-dark';
                        else $badgeColor = 'bg-danger';

                        $subtitleHtml = "<span class='badge {$badgeColor} rounded-pill mt-1'>{$subText}</span>";
                    } else {
                        $subtitleHtml = "<small class='text-muted d-block'>{$subText}</small>";
                    }
                }

                echo "
                <div class='list-group-item'>
                    <div class='d-flex justify-content-between align-items-center'>
                        <div style='max-width: 80%;'>
                            <h6 class='mb-1 fw-bold text-dark'>{$row['title']}</h6>
                            {$subtitleHtml}
                        </div>
                        <span class='badge bg-light text-secondary border fw-normal'>$date</span>
                    </div>
                </div>";
            }
            echo '</div>';
        }
        exit;
    }

    // --- 6. ĐĂNG XUẤT ---
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: index.php?page=home");
        exit;
    }
}
?>