<?php
require_once 'models/SpeakingModel.php';
require_once 'models/AccountModel.php'; // [MỚI]
require_once 'helpers/Auth.php';

class SpeakingController {
    private $model;
    private $accountModel; // [MỚI]

    public function __construct($pdo) {
        $this->model = new SpeakingModel($pdo);
        $this->accountModel = new AccountModel($pdo); // [MỚI]
    }

    private function getUserLevel($userId) {
        if ($userId == 0) return 'Intermediate';
        try {
            $stmt = $this->model->pdo->prepare("SELECT target_level FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            return $user['target_level'] ?? 'Intermediate';
        } catch (Exception $e) { return 'Intermediate'; }
    }

    public function index() {
        $topics = $this->model->getAllTopics();
        $groupedTopics = [];
        foreach ($topics as $t) $groupedTopics[$t['part']][] = $t;
        include 'views/speaking/index.php';
    }

    public function practice() {
        $id = $_GET['id'] ?? 0;
        $topic = $this->model->getTopicById($id);
        if (!$topic) { header("Location: index.php?page=speaking"); exit; }
        $userId = $_SESSION['user_id'] ?? 0;
        $latestUserLevel = $this->getUserLevel($userId);
        include 'views/speaking/practice.php';
    }

    // [LOGIC MỚI] Analyze + XP Reward
    public function analyze() {
        if (ob_get_length()) ob_clean(); 
        header('Content-Type: application/json'); 

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false, 'message' => 'Invalid Request']); exit; }
        if (!isset($_FILES['audio_file']) || $_FILES['audio_file']['error'] !== UPLOAD_ERR_OK) { echo json_encode(['success' => false, 'message' => 'Lỗi upload file ghi âm']); exit; }

        $topicId = $_POST['topic_id'] ?? 0;
        $userId = $_SESSION['user_id'] ?? 0;

        $uploadDir = 'assets/uploads/audio/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = 'speak_' . time() . '_' . uniqid() . '.webm';
        $filePath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['audio_file']['tmp_name'], $filePath)) {
            $currentTopic = $this->model->getTopicById($topicId);
            $partName = $currentTopic['part'] ?? 'Part 1';
            $questionText = $currentTopic['question'] ?? "Describe a topic.";
            $userLevel = $this->getUserLevel($userId);

            $aiResult = $this->model->analyzeAudioWithGemini($filePath, $questionText, $partName, $userLevel);

            if (isset($aiResult['error'])) {
                echo json_encode(['success' => false, 'message' => $aiResult['error']]);
            } else {
                $score = $aiResult['score'] ?? 0;
                
                if ($userId > 0) {
                    $this->model->saveSubmission($userId, $topicId, $filePath, $aiResult, $score);
                    
                    // [LOGIC XP MỚI] Nộp bài nói thành công -> Cộng 50 XP
                    $this->accountModel->updateXP($userId, XP_REWARDS['SPEAKING_DONE']);
                }
                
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