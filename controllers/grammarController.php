<?php
require_once 'models/GrammarModel.php';
require_once 'models/AccountModel.php'; // Import AccountModel để cộng XP
require_once 'helpers/Auth.php';

class GrammarController {
    private $grammarModel;
    private $accountModel;

    public function __construct($pdo) {
        $this->grammarModel = new Grammar($pdo);
        $this->accountModel = new AccountModel($pdo);
    }

    public function index() {
        $grammarList = $this->grammarModel->getAllGrammar();
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            include 'views/grammar/admin_list.php';
        } else {
            $categories = $this->grammarModel->getAllCategories();
            include 'views/grammar/user_list.php';
        }
    }

    // [CẬP NHẬT] Logic: Nộp bài là có XP (Bất kể đúng sai)
    public function showLesson($id) {
        $lesson = $this->grammarModel->getGrammarById($id);
        
        if ($lesson) {
            $grammarList = [$lesson];
            $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
            
            // 1. Giải mã JSON câu hỏi từ Database
            $questions = json_decode($lesson['questions'], true);
            
            if (!is_array($questions)) {
                $questions = [];
            }

            $totalQuestions = count($questions);
            $isSubmitted = false;
            $score = 0;
            $userAnswers = []; 

            // 2. Xử lý khi user bấm nút "Nộp bài"
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_practice'])) {
                $isSubmitted = true;
                
                // Duyệt qua từng câu hỏi để chấm điểm (để hiển thị kết quả)
                foreach ($questions as $index => $q) {
                    $userAns = $_POST['q_' . $index] ?? -1; 
                    $userAnswers[$index] = $userAns;

                    if ((int)$userAns === (int)$q['correct']) {
                        $score++;
                    }
                }

                // 3. Lưu kết quả và Cộng XP (Nếu đã đăng nhập)
                if (isset($_SESSION['user_id'])) {
                    // Lưu vào bảng study_results
                    $this->grammarModel->saveResult($_SESSION['user_id'], $id, $score, $totalQuestions);
                    
                    // [THAY ĐỔI Ở ĐÂY] Cộng XP ngay lập tức, không cần kiểm tra điểm số
                    $this->accountModel->updateXP($_SESSION['user_id'], XP_REWARDS['GRAMMAR_DONE']);
                }
            }
            
            include 'views/grammar/detail.php';
        } else {
            $_SESSION['message'] = "Không tìm thấy bài học!";
            header("Location: index.php?page=grammar");
            exit;
        }
    }
    
    // --- CÁC HÀM ADMIN (ADD, EDIT, DELETE) GIỮ NGUYÊN ---

    public function addGrammar() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $image_url = $this->handleUpload();
            $questionsJSON = $_POST['questions_json'] ?? '[]';

            $this->grammarModel->addGrammar(
                $_POST['title'], 
                $_POST['description'], 
                $_POST['affirmative'], 
                $_POST['negative'], 
                $_POST['question'], 
                $_POST['signs'], 
                $_POST['notes'], 
                $questionsJSON, 
                $image_url, 
                $_POST['category']
            );
            $_SESSION['message'] = "Thêm bài học thành công!";
            header("Location: index.php?page=grammar");
            exit;
        }
    }

    public function editGrammar() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $image_url = $_POST['current_image'] ?? '';
            $newImage = $this->handleUpload();
            if ($newImage) $image_url = $newImage;
            
            $questionsJSON = $_POST['questions_json'] ?? '[]';

            $this->grammarModel->updateGrammar(
                $id, 
                $_POST['title'], 
                $_POST['description'], 
                $_POST['affirmative'], 
                $_POST['negative'], 
                $_POST['question'], 
                $_POST['signs'], 
                $_POST['notes'], 
                $questionsJSON, 
                $image_url, 
                $_POST['category']
            );
            $_SESSION['message'] = "Cập nhật thành công!";
            header("Location: index.php?page=grammar");
            exit;
        }
    }

    public function deleteGrammar($id) {
        Auth::requireAdmin();
        $this->grammarModel->deleteGrammar($id);
        $_SESSION['message'] = "Đã xóa bài học!";
        header("Location: index.php?page=grammar");
        exit;
    }

    private function handleUpload() {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $dir = 'assets/images/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $name = time() . '_' . basename($_FILES['image']['name']);
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . $name)) return $dir . $name;
        }
        return null;
    }
}
?>