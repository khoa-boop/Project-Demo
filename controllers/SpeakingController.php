<?php
require_once 'models/SpeakingModel.php';
require_once 'helpers/Auth.php';

class SpeakingController {
    private $model;

    public function __construct($pdo) {
        $this->model = new SpeakingModel($pdo);
    }

    // --- HELPER: LẤY LEVEL MỚI NHẤT TỪ DB ---
    // Hàm này buộc query DB để đảm bảo dữ liệu realtime khi user đổi setting
    private function getUserLevel($userId) {
        if ($userId == 0) return 'Intermediate'; // Khách
        
        try {
            // Cần đảm bảo tên cột 'target_level' đúng với DB của bạn (ví dụ: 'level', 'target_level', 'current_level')
            $stmt = $this->model->pdo->prepare("SELECT target_level FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if ($user && !empty($user['target_level'])) {
                return $user['target_level'];
            }
        } catch (Exception $e) {
            // Nếu lỗi query (vd bảng chưa có cột này) thì fallback
        }

        return 'Intermediate'; // Mặc định nếu không tìm thấy
    }

    // --- 1. HIỂN THỊ DANH SÁCH CHỦ ĐỀ ---
    public function index() {
        $topics = $this->model->getAllTopics();
        
        $groupedTopics = [];
        foreach ($topics as $t) {
            $groupedTopics[$t['part']][] = $t;
        }

        include 'views/speaking/index.php';
    }

    // --- 2. VÀO PHÒNG LUYỆN TẬP ---
    public function practice() {
        $id = $_GET['id'] ?? 0;
        $topic = $this->model->getTopicById($id);

        if (!$topic) {
            header("Location: index.php?page=speaking");
            exit;
        }
        
        // Lấy Level mới nhất từ DB để hiển thị ra View
        $userId = $_SESSION['user_id'] ?? 0;
        $latestUserLevel = $this->getUserLevel($userId);

        include 'views/speaking/practice.php';
    }

    // --- 3. XỬ LÝ CHẤM ĐIỂM (AJAX) ---
    public function analyze() {
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json'); 

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid Request']); exit;
        }

        if (!isset($_FILES['audio_file']) || $_FILES['audio_file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'Lỗi upload file ghi âm']); exit;
        }

        $topicId = $_POST['topic_id'] ?? 0;
        $userId = $_SESSION['user_id'] ?? 0;

        $uploadDir = 'assets/uploads/audio/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = 'speak_' . time() . '_' . uniqid() . '.webm';
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['audio_file']['tmp_name'], $filePath)) {
            
            // 2. Lấy thông tin đề bài
            $currentTopic = $this->model->getTopicById($topicId);
            $partName = $currentTopic['part'] ?? 'Part 1';
            $questionText = $currentTopic['question'] ?? "Describe a topic.";

            // 3. Lấy Level MỚI NHẤT để gửi cho AI
            $userLevel = $this->getUserLevel($userId);

            // 4. GỌI MODEL
            $aiResult = $this->model->analyzeAudioWithGemini($filePath, $questionText, $partName, $userLevel);

            if (isset($aiResult['error'])) {
                echo json_encode(['success' => false, 'message' => $aiResult['error']]);
            } else {
                // 5. Lưu kết quả
                $score = $aiResult['score'] ?? 0;
                
                if ($userId > 0) {
                    $this->model->saveSubmission($userId, $topicId, $filePath, $aiResult, $score);
                }
                
                // Trả về level để Client biết mình vừa được chấm theo thang nào
                $aiResult['applied_level'] = $userLevel;

                echo json_encode(['success' => true, 'data' => $aiResult]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Không thể lưu file vào server']);
        }
        exit; 
    }
}
?>