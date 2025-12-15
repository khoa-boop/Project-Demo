<?php
require_once 'models/GrammarModel.php';
require_once 'helpers/Auth.php';

class GrammarController {
    private $grammarModel;

    public function __construct($pdo) {
        $this->grammarModel = new Grammar($pdo);
    }

    // HIỂN THỊ
    public function index() {
        $grammarList = $this->grammarModel->getAllGrammar();
        
        // Phân quyền giao diện
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            include 'views/grammar/admin_list.php';
        } else {
            $categories = $this->grammarModel->getAllCategories();
            include 'views/grammar/user_list.php';
        }
    }

    // ... (Code cũ) ...

    public function showLesson($id) {
        $lesson = $this->grammarModel->getGrammarById($id);
        
        if ($lesson) {
            $grammarList = [$lesson];
            $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
            
            // --- [MỚI] XỬ LÝ NỘP BÀI TẬP ---
            $userAnswer = $_POST['user_answer'] ?? '';
            $isSubmitted = !empty($userAnswer);
            $checkResult = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_practice'])) {
                // Lấy đáp án đúng từ DB (Format: Câu hỏi|Đáp án)
                $parts = explode('|', $lesson['practice']);
                $correctAnswer = trim($parts[1] ?? '');
                
                // So sánh (không phân biệt hoa thường)
                if (strcasecmp(trim($userAnswer), $correctAnswer) === 0) {
                    $checkResult = true; // Đúng
                    $score = 100;
                } else {
                    $checkResult = false; // Sai
                    $score = 0;
                }

                // Lưu vào DB nếu đã đăng nhập
                if (isset($_SESSION['user_id'])) {
                    $this->grammarModel->saveResult($_SESSION['user_id'], $id, $score);
                }
            }
            
            include 'views/grammar/detail.php';
        } else {
            $_SESSION['message'] = "Không tìm thấy bài học!";
            header("Location: index.php?page=grammar");
            exit;
        }
    }
    
    // ... (Các hàm add/edit/delete cũ giữ nguyên) ...

    // THÊM MỚI
    public function addGrammar() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image_url = $this->handleUpload();
            
            $this->grammarModel->addGrammar(
                $_POST['title'], $_POST['description'], $_POST['affirmative'], 
                $_POST['negative'], $_POST['question'], $_POST['signs'], 
                $_POST['notes'], $_POST['practice'], $image_url, $_POST['category']
            );
            
            $_SESSION['message'] = "Thêm bài học thành công!";
            header("Location: index.php?page=grammar");
            exit;
        }
    }

    // CHỈNH SỬA
    public function editGrammar() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            
            // Logic ảnh: Mặc định lấy ảnh cũ
            $image_url = $_POST['current_image'] ?? '';
            
            // Nếu có upload ảnh mới -> Ghi đè
            $newImage = $this->handleUpload();
            if ($newImage) {
                $image_url = $newImage;
            }

            $this->grammarModel->updateGrammar(
                $id, $_POST['title'], $_POST['description'], $_POST['affirmative'], 
                $_POST['negative'], $_POST['question'], $_POST['signs'], 
                $_POST['notes'], $_POST['practice'], $image_url, $_POST['category']
            );
            
            $_SESSION['message'] = "Cập nhật thành công!";
            header("Location: index.php?page=grammar"); // Quay về danh sách admin
            exit;
        }
    }

    // XÓA
    public function deleteGrammar($id) {
        Auth::requireAdmin();
        $this->grammarModel->deleteGrammar($id);
        $_SESSION['message'] = "Đã xóa bài học!";
        header("Location: index.php?page=grammar");
        exit;
    }

    // HÀM UPLOAD (Tự tạo thư mục)
    private function handleUpload() {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $dir = 'assets/images/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            
            $name = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . $name)) {
                return $dir . $name;
            }
        }
        return null;
    }
}
?>