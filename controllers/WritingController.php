<?php
require_once 'models/WritingModel.php';
require_once 'helpers/Auth.php'; 

class WritingController {
    private $model;

    public function __construct($pdo) {
        $this->model = new WritingModel($pdo);
    }

    private function getUserLevel($userId) {
        if ($userId == 0) return 'Intermediate';
        try {
            $stmt = $this->model->pdo->prepare("SELECT target_level FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            return $user['target_level'] ?? 'Intermediate';
        } catch (Exception $e) {
            return 'Intermediate';
        }
    }

    public function index() {
        $topics = $this->model->getAllTopics();
        include 'views/writing/index.php';
    }

    public function create_custom() {
        include 'views/writing/create_custom.php';
    }

    public function practice_custom() {
        // ... (Giữ nguyên logic upload ảnh của bạn) ...
        // Để ngắn gọn, tôi giữ nguyên phần xử lý POST practice_custom cũ của bạn ở đây
        // Nếu cần sửa phần này hãy báo tôi, nhưng logic chính nằm ở submit()
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? 'Custom Topic';
            $type = $_POST['type'] ?? 'General';
            $question = $_POST['question'] ?? '';
            $image_url = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'assets/images/writing/uploads/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $image_name = time() . '_' . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name)) {
                    $image_url = $upload_dir . $image_name;
                }
            }
            $topic = ['id' => 0, 'title' => $title, 'task_type' => $type, 'type' => $type, 'question' => $question, 'image_url' => $image_url];
            $userId = $_SESSION['user_id'] ?? 0;
            $latestUserLevel = $this->getUserLevel($userId);
            include 'views/writing/practice.php';
        } else {
            header("Location: index.php?page=writing");
        }
    }

    public function practice() {
        $id = $_GET['id'] ?? 0;
        $topic = $this->model->getTopicById($id);
        if (!$topic) { header("Location: index.php?page=writing"); exit; }

        $userId = $_SESSION['user_id'] ?? 0;
        $latestUserLevel = $this->getUserLevel($userId);

        include 'views/writing/practice.php';
    }

    // --- [FIX LỖI KẾT NỐI] ---
    public function submit() {
        // 1. Bật bộ đệm đầu ra để hứng mọi lỗi/warning
        ob_start();
        
        // Tắt hiển thị lỗi ra màn hình (chỉ log lại nếu cần)
        error_reporting(0);
        ini_set('display_errors', 0);

        header('Content-Type: application/json; charset=utf-8');

        $response = ['success' => false, 'message' => 'Unknown error'];

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                throw new Exception('Invalid request method');
            }

            $topicId = $_POST['topic_id'] ?? 0;
            $content = $_POST['essay_content'] ?? '';
            $userId  = $_SESSION['user_id'] ?? 0;

            if (empty($content) || strlen(trim($content)) < 10) {
                throw new Exception('Bài viết quá ngắn. Hãy viết ít nhất 10 từ.');
            }

            // Lấy thông tin đề bài
            if ($topicId == 0) {
                $topicType = $_POST['topic_type'] ?? 'Task 2';
                $question = $_POST['topic_question'] ?? '';
            } else {
                $topic = $this->model->getTopicById($topicId);
                if ($topic) {
                    $topicType = $topic['task_type'] ?? 'Task 2';
                    $question = $topic['question'];
                } else {
                    throw new Exception('Không tìm thấy đề bài.');
                }
            }

            $userTargetLevel = $this->getUserLevel($userId);
            
            // Gọi AI
            $result = $this->model->analyzeEssayWithGemini($content, $question, $topicType, $userTargetLevel);

            if (isset($result['error'])) {
                throw new Exception($result['error']);
            }

            // Lưu Database
            if ($userId > 0) {
                $score = $result['overall_score'] ?? 0;
                $this->model->saveSubmission($userId, $topicId, $content, $result, $score);
            }

            $response = ['success' => true, 'data' => $result];

        } catch (Exception $e) {
            $response = ['success' => false, 'message' => $e->getMessage()];
        }

        // 2. XÓA SẠCH BỘ ĐỆM trước khi in JSON (Fix triệt để lỗi kết nối)
        ob_clean(); 
        echo json_encode($response, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
?>