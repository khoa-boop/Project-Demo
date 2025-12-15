<?php
require_once 'models/ReadingModel.php';
require_once 'helpers/Auth.php';

class ReadingController {
    private $model;

    public function __construct($pdo) {
        $this->model = new ReadingModel($pdo);
    }

    // Trang chủ Reading
    public function index() {
        // ADMIN: Vào trang quản lý
        if (Auth::isAdmin()) {
            $tests = $this->model->getAll();
            include 'views/reading/admin_list.php';
        } 
        // USER: Xem danh sách bài theo level
        else {
            $level = isset($_GET['level']) ? strtoupper($_GET['level']) : 'A1';
            $allowed = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];
            if (!in_array($level, $allowed)) $level = 'A1';

            $tests = $this->model->getAllByLevel($level);
            include 'views/reading/topic.php';
        }
    }

    // Trang chọn Level (User)
    public function levels() {
        include 'views/reading/levels.php';
    }

    // ... (Các hàm khác giữ nguyên) ...

    // 3. Trang làm bài thi (Đã cập nhật logic lưu điểm)
    public function test() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $test = $this->model->getById($id);

        if (!$test) {
            header("Location: index.php?page=reading");
            exit;
        }

        // XỬ LÝ KHI NỘP BÀI
        $score = 0;
        $total = 0;
        $isSubmitted = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_test'])) {
            $isSubmitted = true;
            $questions = json_decode($test['questions'], true);
            $total = count($questions);

            // Tính điểm
            foreach ($questions as $i => $q) {
                if (isset($_POST["q$i"]) && (int)$_POST["q$i"] === (int)$q['correct']) {
                    $score++;
                }
            }

            // [QUAN TRỌNG] Lưu vào Database nếu đã đăng nhập
            if (isset($_SESSION['user_id'])) {
                $this->model->saveResult($_SESSION['user_id'], $id, $score, $total);
            }
        }

        // Truyền biến sang View
        include 'views/reading/test.php';
    }
    // --- ADMIN ACTIONS ---
    public function add() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $thumb = $this->handleUpload();
            $questionsJSON = $_POST['questions_json']; // JSON từ client gửi lên
            
            $this->model->add($_POST['title'], $_POST['passage'], $questionsJSON, $_POST['level'], $thumb);
            
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Thêm bài đọc thành công!'];
            header("Location: index.php?page=reading");
            exit;
        }
    }

    public function edit() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $thumb = $this->handleUpload();
            $questionsJSON = $_POST['questions_json'];
            
            $this->model->update($_POST['id'], $_POST['title'], $_POST['passage'], $questionsJSON, $_POST['level'], $thumb);
            
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Cập nhật thành công!'];
            header("Location: index.php?page=reading");
            exit;
        }
    }

    public function delete() {
        Auth::requireAdmin();
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Đã xóa bài đọc!'];
        }
        header("Location: index.php?page=reading");
        exit;
    }

    private function handleUpload() {
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
            $dir = 'assets/reading_thumbnails/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $name = time() . '_' . basename($_FILES['thumbnail']['name']);
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $dir . $name)) return $name;
        }
        return null;
    }
}
?>