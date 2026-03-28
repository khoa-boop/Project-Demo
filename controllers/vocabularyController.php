<?php
require_once 'models/VocabularyModel.php';
require_once 'models/AccountModel.php'; // [MỚI] Import AccountModel
require_once 'helpers/Auth.php';

class VocabularyController {
    private $model;
    private $accountModel; // [MỚI]

    public function __construct($pdo) {
        $this->model = new VocabularyModel($pdo);
        $this->accountModel = new AccountModel($pdo); // [MỚI]
    }

    // --- HÀM INDEX ---
    public function index() {
        
        // 1. XỬ LÝ AJAX: LƯU TỪ VỰNG
        if (isset($_GET['action']) && $_GET['action'] === 'mark_word') {
            if (!isset($_SESSION['user_id'])) exit; 
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if ($input && isset($input['vocab_id'])) {
                $vocabId = $input['vocab_id'];
                $status = $input['status']; // true = đã học

                // Lưu vào DB
                $this->model->saveWordProgress($_SESSION['user_id'], $vocabId, $status);

                // [LOGIC XP MỚI] Nếu đánh dấu là "Đã thuộc" -> Cộng XP
                if ($status == true) {
                    $this->accountModel->updateXP($_SESSION['user_id'], XP_REWARDS['VOCAB_LEARNED']);
                }
            }
            exit; 
        }

        // ... (Phần hiển thị View giữ nguyên) ...
        // 2. HIỂN THỊ TRANG HỌC CHI TIẾT
        if (isset($_GET['category'])) {
            $selectedCategory = $_GET['category'];
            $vocabList = $this->model->getVocabByTopic($selectedCategory);
            $isAdmin = Auth::isAdmin();
            
            if(file_exists('views/vocabulary/vocabulary_detail.php')) {
                include 'views/vocabulary/vocabulary_detail.php';
            } else {
                echo "Lỗi: Thiếu file view detail.";
            }
        } 
        // 3. HIỂN THỊ DANH SÁCH CHỦ ĐỀ
        else {
            if (Auth::isAdmin()) {
                $vocabs = $this->model->getAllVocab();
                include 'views/vocabulary/admin_index.php';
            } else {
                include 'views/vocabulary/user_index.php';
            }
        }
    }

    // ... (Các hàm Admin Add/Edit/Delete giữ nguyên) ...
    // --- ADMIN: THÊM ---
    public function add() {
        Auth::requireAdmin(); 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imagePath = $this->handleUpload('image', 'assets/images/');
            $audioPath = $this->handleUpload('audio', 'assets/audio/');
            
            $this->model->add(
                $_POST['word'], $_POST['meaning'], $_POST['ipa'] ?? '', $_POST['example'], 
                $imagePath, $_POST['category'], $audioPath, $_POST['word_type']
            );
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Thêm thành công!'];
            header("Location: index.php?page=vocabulary");
            exit;
        }
    }

    // --- ADMIN: SỬA ---
    public function edit() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $imagePath = $this->handleUpload('image', 'assets/images/');
            $audioPath = $this->handleUpload('audio', 'assets/audio/');
            
            $this->model->update(
                $_POST['id'], $_POST['word'], $_POST['meaning'], $_POST['ipa'] ?? '', $_POST['example'], 
                $imagePath, $_POST['category'], $audioPath, $_POST['word_type']
            );
            
            $backLink = "index.php?page=vocabulary";
            if (!empty($_POST['redirect_category'])) {
                $backLink .= "&category=" . urlencode($_POST['redirect_category']);
            }
            header("Location: " . $backLink);
            exit;
        }
    }

    // --- ADMIN: XÓA ---
    public function delete() {
        Auth::requireAdmin();
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            if(isset($_GET['category'])) {
                header("Location: index.php?page=vocabulary&category=" . urlencode($_GET['category']));
            } else {
                header("Location: index.php?page=vocabulary");
            }
            exit;
        }
    }

    private function handleUpload($fieldName, $targetDir) {
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES[$fieldName]["name"], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'mp3', 'wav', 'ogg'];
            if (in_array($ext, $allowed)) {
                $fileName = time() . "_" . uniqid() . "." . $ext; 
                if (move_uploaded_file($_FILES[$fieldName]["tmp_name"], $targetDir . $fileName)) {
                    return $targetDir . $fileName;
                }
            }
        }
        return null;
    }
}
?>