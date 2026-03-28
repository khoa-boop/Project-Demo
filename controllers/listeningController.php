<?php
require_once 'models/ListeningModel.php';
require_once 'models/AccountModel.php'; // [MỚI] Để cộng XP
require_once 'helpers/Auth.php';

class ListeningController {
    private $model;
    private $accountModel; // [MỚI]

    public function __construct($pdo) {
        $this->model = new ListeningModel($pdo);
        $this->accountModel = new AccountModel($pdo); // [MỚI]
    }

    public function index() {
        if (Auth::isAdmin()) {
            $exercises = $this->model->getAllExercises();
            include 'views/listening/admin_list.php';
        } else {
            include 'views/listening/levels.php';
        }
    }

    public function showLevel() {
        $level = $_GET['level'] ?? 'A1';
        $topics = $this->model->getTopicsWithCount($level);
        include 'views/listening/topics.php';
    }

    // [CẬP NHẬT] Logic Practice + Chấm điểm + Cộng XP
    public function practice() {
        $level = $_GET['level'] ?? null;
        $topic = $_GET['topic'] ?? null;
        
        $exercises = $this->model->getExercisesByTopic($level, $topic);
        
        if (empty($exercises)) {
            $_SESSION['flash_msg'] = ['type' => 'warning', 'text' => 'Chưa có bài tập nào cho chủ đề này.'];
            header("Location: index.php?page=listening&level=$level");
            exit;
        }

        $total = count($exercises);
        $currentIndex = isset($_GET['idx']) ? (int)$_GET['idx'] : 0;
        if ($currentIndex < 0) $currentIndex = 0;
        if ($currentIndex >= $total) $currentIndex = $total - 1;

        $ex = $exercises[$currentIndex];
        
        // XỬ LÝ NỘP BÀI (Chấm điểm Dictation)
        $inputName = 'user_text_' . $ex['id'];
        $userText = $_POST[$inputName] ?? '';
        $isSubmitted = !empty($userText);
        $percent = 0; // Biến lưu điểm số

        if ($isSubmitted && isset($_SESSION['user_id'])) {
            // Hàm làm sạch chuỗi (bỏ dấu câu, chuyển về thường) để so sánh
            $clean = fn($s) => trim(strtolower(preg_replace('/[[:punct:]]/', '', $s)));
            
            $target = $clean($ex['transcript']);
            $input = $clean($userText);
            
            // Tính độ giống nhau (%)
            similar_text($target, $input, $percent);
            $score = round($percent); 

            // Lưu kết quả vào DB
            $this->model->saveResult($_SESSION['user_id'], $ex['id'], $score);

            // [LOGIC CỘNG XP] Nếu điểm > 50% -> Cộng 30 XP
            if ($score >= 50) {
                $this->accountModel->updateXP($_SESSION['user_id'], XP_REWARDS['LISTENING_PASS']);
            }
        }

        // Tạo link điều hướng
        $prevLink = ($currentIndex > 0) ? "index.php?page=listening&level=$level&topic=" . urlencode($topic) . "&idx=" . ($currentIndex - 1) : "#";
        $nextLink = ($currentIndex < $total - 1) ? "index.php?page=listening&level=$level&topic=" . urlencode($topic) . "&idx=" . ($currentIndex + 1) : "#";
        $backLink = "index.php?page=listening&level=" . urlencode($level); // Quay về danh sách Topic

        require 'views/listening/practice.php';
    }

    // ... (Các hàm Admin Add/Edit/Delete giữ nguyên như cũ) ...
    public function add() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $audioPath = $this->handleUpload();
            if (!$audioPath) { $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => 'Vui lòng chọn file Audio!']; header("Location: index.php?page=listening"); exit; }
            $this->model->add($_POST['title'], $audioPath, $_POST['transcript'], $_POST['level'], $_POST['topic']);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Thêm thành công!']; header("Location: index.php?page=listening"); exit;
        }
    }
    public function edit() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $audioPath = $this->handleUpload();
            $this->model->update($_POST['id'], $_POST['title'], $audioPath, $_POST['transcript'], $_POST['level'], $_POST['topic']);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Cập nhật thành công!']; header("Location: index.php?page=listening"); exit;
        }
    }
    public function delete() {
        Auth::requireAdmin();
        if (isset($_GET['id'])) { $this->model->delete($_GET['id']); $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Đã xóa!']; }
        header("Location: index.php?page=listening"); exit;
    }
    private function handleUpload() {
        if (isset($_FILES['audio']) && $_FILES['audio']['error'] == 0) {
            $dir = 'assets/audio/listening/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $name = time() . '_' . basename($_FILES['audio']['name']);
            if (move_uploaded_file($_FILES['audio']['tmp_name'], $dir . $name)) return $dir . $name;
        }
        return null;
    }
}
?>