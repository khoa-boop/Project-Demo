<?php
require_once 'models/GroqQuizService.php';
require_once 'models/AccountModel.php'; 

class PlacementController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new AccountModel($pdo);
    }

    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_msg'] = ['type' => 'warning', 'text' => 'Vui lòng đăng nhập!'];
            header('Location: index.php?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
            $this->calculateResult();
            return;
        } 
        
        unset($_SESSION['full_test_data']);
        $this->showTest();
    }

    private function showTest() {
        $groq = new GroqQuizService();
        $testData = $groq->generateFullPlacementTest();
        $_SESSION['full_test_data'] = $testData; 
        include 'views/placement/test_full.php'; 
    }

    private function cleanString($str) {
        return trim(strtolower(html_entity_decode($str, ENT_QUOTES | ENT_HTML5)));
    }

    private function calculateResult() {
        $testData = $_SESSION['full_test_data'] ?? null;
        if (!$testData) { header('Location: index.php?page=placement'); exit; }

        $groq = new GroqQuizService();
        
        // Biến lưu điểm thành phần
        $scoreReading = 0;
        $scoreListening = 0;
        $scoreWriting = 0;
        $scoreSpeaking = 0;
        
        // 1. READING (10 câu -> Max 10 điểm)
        if (isset($testData['reading'])) {
            foreach ($testData['reading'] as $pIdx => $passage) {
                if(isset($passage['questions'])) {
                    foreach ($passage['questions'] as $qIdx => $q) {
                        $userAns = $_POST["reading_{$pIdx}_{$qIdx}"] ?? '';
                        if ($this->cleanString($userAns) === $this->cleanString($q['correct'])) {
                            $scoreReading++;
                        }
                    }
                }
            }
        }

        // 2. LISTENING (10 câu -> Max 10 điểm)
        if (isset($testData['listening'])) {
            foreach ($testData['listening'] as $pIdx => $part) {
                if(isset($part['questions'])) {
                    foreach ($part['questions'] as $qIdx => $q) {
                        $userAns = $_POST["listening_{$pIdx}_{$qIdx}"] ?? '';
                        if ($this->cleanString($userAns) === $this->cleanString($q['correct'])) {
                            $scoreListening++;
                        }
                    }
                }
            }
        }

        // 3. WRITING (1 Task -> Max 10 điểm)
        $userEssay = $_POST['writing_essay'] ?? '';
        if (!empty($userEssay) && strlen($userEssay) > 20) {
            $grade = $groq->gradeEssay($testData['writing']['topic'], $userEssay);
            $scoreWriting = ($grade['score'] ?? 0);
        }

        // 4. SPEAKING (1 Task -> Max 10 điểm)
        $userSpeech = $_POST['speaking_text'] ?? '';
        if (!empty($userSpeech) && strlen($userSpeech) > 10) {
            $grade = $groq->gradeEssay($testData['speaking']['topic'], $userSpeech);
            $scoreSpeaking = ($grade['score'] ?? 0);
        }

        // Tổng điểm
        $totalUserScore = $scoreReading + $scoreListening + $scoreWriting + $scoreSpeaking;
        $totalMaxScore = 40; // 10*4

        // XẾP LOẠI
        $ratio = ($totalMaxScore > 0) ? ($totalUserScore / $totalMaxScore) : 0;
        if ($ratio <= 0.25) $level = 'A1';
        elseif ($ratio <= 0.45) $level = 'A2';
        elseif ($ratio <= 0.65) $level = 'B1';
        elseif ($ratio <= 0.85) $level = 'B2';
        else $level = 'C1';

        // LƯU SESSION (QUAN TRỌNG: Lưu chi tiết từng phần)
        $_SESSION['placement_level'] = $level;
        $_SESSION['placement_score'] = round($totalUserScore, 1);
        $_SESSION['placement_total'] = $totalMaxScore;
        $_SESSION['placement_detail'] = [
            'reading' => $scoreReading,
            'listening' => $scoreListening,
            'writing' => $scoreWriting,
            'speaking' => $scoreSpeaking
        ];
        
        $this->userModel->updateUserLevel($_SESSION['user_id'], $level, round($totalUserScore, 1));
        $_SESSION['current_level'] = $level;

        unset($_SESSION['full_test_data']);
        include 'views/placement/result.php';
    }
}
?>