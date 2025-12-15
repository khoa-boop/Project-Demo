<?php
require_once 'models/ListeningModel.php';
require_once 'helpers/Auth.php';

class ListeningController {
    private $model;

    public function __construct($pdo) {
        $this->model = new ListeningModel($pdo);
    }

    // --- TRANG CHỦ LISTENING ---
    public function index() {
        // Nếu là Admin -> Vào trang quản lý
        if (Auth::isAdmin()) {
            $exercises = $this->model->getAllExercises();
            include 'views/listening/admin_list.php';
        } 
        // Nếu là User -> Vào trang chọn Level
        else {
            include 'views/listening/levels.php';
        }
    }

    // --- USER: XEM TOPIC THEO LEVEL ---
    public function showLevel() {
        $level = $_GET['level'] ?? 'A1';
        $topics = $this->model->getTopicsWithCount($level);
        include 'views/listening/topics.php';
    }

    // ... (Các hàm khác) ...

    // Hàm Practice (Đã cập nhật logic lưu)
    public function practice() {
        $level = $_GET['level'] ?? null;
        $topic = $_GET['topic'] ?? null;
        // ... (Đoạn validate cũ giữ nguyên) ...

        $exercises = $this->model->getExercisesByTopic($level, $topic);
        
        // Logic phân trang
        $total = count($exercises);
        $currentIndex = isset($_GET['idx']) ? (int)$_GET['idx'] : 0;
        if ($currentIndex < 0) $currentIndex = 0;
        if ($currentIndex >= $total) $currentIndex = $total - 1;

        $ex = $exercises[$currentIndex];
        
        // XỬ LÝ NỘP BÀI
        $inputName = 'user_text_' . $ex['id'];
        $userText = $_POST[$inputName] ?? '';
        $isSubmitted = !empty($userText);

        if ($isSubmitted && isset($_SESSION['user_id'])) {
            // Tính % chính xác để lưu
            $clean = fn($s) => trim(strtolower(preg_replace('/[[:punct:]]/', '', $s)));
            $target = $clean($ex['transcript']);
            $input = $clean($userText);
            
            similar_text($target, $input, $percent);
            $score = round($percent); // Điểm là số % (0-100)

            // Lưu vào DB
            $this->model->saveResult($_SESSION['user_id'], $ex['id'], $score);
        }

        // Truyền biến vào view
        // Lưu ý: View cũ dùng $GLOBALS['exercises'], ta đổi sang include bình thường cho chuẩn
        $prevLink = ($currentIndex > 0) ? "index.php?page=listening&level=$level&topic=" . urlencode($topic) . "&idx=" . ($currentIndex - 1) : "#";
        $nextLink = ($currentIndex < $total - 1) ? "index.php?page=listening&level=$level&topic=" . urlencode($topic) . "&idx=" . ($currentIndex + 1) : "#";
        $backLink = "index.php?page=listening&level=" . urlencode($level) . "&topic=" . urlencode($topic);

        require 'views/listening/practice.php';
    }

    // --- ADMIN: THÊM BÀI ---
    public function add() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $audioPath = $this->handleUpload();
            if (!$audioPath) {
                $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => 'Vui lòng chọn file Audio!'];
                header("Location: index.php?page=listening");
                exit;
            }

            $this->model->add($_POST['title'], $audioPath, $_POST['transcript'], $_POST['level'], $_POST['topic']);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Thêm bài nghe thành công!'];
            header("Location: index.php?page=listening");
            exit;
        }
    }

    // --- ADMIN: SỬA BÀI ---
    public function edit() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $audioPath = $this->handleUpload(); // Có thể null nếu không chọn file mới
            
            $this->model->update($_POST['id'], $_POST['title'], $audioPath, $_POST['transcript'], $_POST['level'], $_POST['topic']);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Cập nhật thành công!'];
            header("Location: index.php?page=listening");
            exit;
        }
    }

    // --- ADMIN: XÓA BÀI ---
    public function delete() {
        Auth::requireAdmin();
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Đã xóa bài nghe!'];
        }
        header("Location: index.php?page=listening");
        exit;
    }

    // Hàm Upload
    private function handleUpload() {
        if (isset($_FILES['audio']) && $_FILES['audio']['error'] == 0) {
            $dir = 'assets/audio/listening/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            
            $name = time() . '_' . basename($_FILES['audio']['name']);
            if (move_uploaded_file($_FILES['audio']['tmp_name'], $dir . $name)) {
                return $dir . $name;
            }
        }
        return null;
    }

    
}
?>