<?php
class SpeakingModel {
    public $pdo; 
    private $apiKey;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->apiKey = defined('GROQ_API_KEY') ? GROQ_API_KEY : '';
    }

    // --- LƯU DATABASE & TÍCH HỢP GAMIFICATION ---
    public function saveSubmission($userId, $topicId, $audioPath, $aiResponse, $score) {
        try {
            $aiData = is_array($aiResponse) ? json_encode($aiResponse, JSON_UNESCAPED_UNICODE) : $aiResponse;
            
            // 1. Lưu bài nói chi tiết
            $stmt = $this->pdo->prepare("INSERT INTO speaking_submissions (user_id, topic_id, audio_path, ai_response, score, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$userId, $topicId, $audioPath, $aiData, $score]);
            
            // 2. Lưu lịch sử chung (Dashboard)
            $check = $this->pdo->prepare("SELECT id FROM study_results WHERE user_id=? AND skill_type='speaking' AND item_id=?");
            $check->execute([$userId, $topicId]);
            
            if ($check->rowCount() > 0) {
                $this->pdo->prepare("UPDATE study_results SET score=?, completed_at=NOW() WHERE user_id=? AND skill_type='speaking' AND item_id=?")->execute([$score, $userId, $topicId]);
            } else {
                $this->pdo->prepare("INSERT INTO study_results (user_id, skill_type, item_id, score, total_questions, completed_at) VALUES (?, 'speaking', ?, ?, 1, NOW())")->execute([$userId, $topicId, $score]);
            }

            

            return $this->pdo->lastInsertId();
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAllTopics() {
        $stmt = $this->pdo->query("SELECT * FROM speaking_topics ORDER BY part ASC, id ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopicById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM speaking_topics WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- HÀM GỌI AI (SONG NGỮ + LÀM TRÒN) ---
    public function analyzeAudioWithGemini($audioPath, $topicQuestion, $topicPart = 'Part 1', $targetLevel = 'Intermediate') {
        if (empty($this->apiKey)) return ['error' => 'Chưa cấu hình API Key.'];

        // 1. Transcription (Whisper)
        $transcribeUrl = "https://api.groq.com/openai/v1/audio/transcriptions";
        $cFile = new CURLFile($audioPath);
        $postFields = ['file' => $cFile, 'model' => 'whisper-large-v3', 'response_format' => 'json'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $transcribeUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $this->apiKey]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $responseAudio = curl_exec($ch);
        curl_close($ch);

        $jsonAudio = json_decode($responseAudio, true);
        if (!isset($jsonAudio['text'])) return ['error' => 'Không nghe rõ giọng nói.'];
        $transcript = $jsonAudio['text'];

        // 2. Evaluation (Llama 3.1) - SONG NGỮ
        $prompt = "
        Role: IELTS Speaking Examiner. Target Level: $targetLevel.
        Part: $topicPart. Question: \"$topicQuestion\".
        Transcript: \"$transcript\".

        RETURN ONLY JSON in this exact format:
        {
            \"transcript\": \"$transcript\",
            \"score\": (0-9.0, step 0.5),
            \"detailed_scores\": {
                \"fluency_coherence\": (0-9.0),
                \"lexical_resource\": (0-9.0),
                \"grammatical_range\": (0-9.0),
                \"pronunciation\": (0-9.0)
            },
            \"overall_comment_en\": \"(Constructive feedback in English)\",
            \"overall_comment_vi\": \"(Dịch nhận xét sang Tiếng Việt)\",
            \"better_response\": \"(Sample answer in English)\",
            \"mistakes\": [
                {
                    \"original\": \"(Wrong phrase)\", 
                    \"fixed\": \"(Correct phrase)\", 
                    \"explanation\": \"(Explain in Vietnamese)\"
                }
            ]
        }";

        $chatUrl = "https://api.groq.com/openai/v1/chat/completions";
        $chatData = [
            "model" => "llama-3.1-8b-instant",
            "messages" => [["role" => "user", "content" => $prompt]],
            "response_format" => ["type" => "json_object"],
            "temperature" => 0.3
        ];

        $ch2 = curl_init($chatUrl);
        curl_setopt($ch2, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch2, CURLOPT_POST, 1);
        curl_setopt($ch2, CURLOPT_POSTFIELDS, json_encode($chatData));
        curl_setopt($ch2, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $this->apiKey, "Content-Type: application/json"]);
        curl_setopt($ch2, CURLOPT_SSL_VERIFYPEER, false);
        $responseChat = curl_exec($ch2);
        curl_close($ch2);

        $jsonChat = json_decode($responseChat, true);
        
        if (isset($jsonChat['choices'][0]['message']['content'])) {
            $result = json_decode($jsonChat['choices'][0]['message']['content'], true);
            
            // 1. Làm tròn điểm
            $score = isset($result['score']) ? round(floatval($result['score']) * 2) / 2 : 5.0;
            $result['score'] = $score;
            
            // 2. Fallback điểm thành phần
            if(!isset($result['detailed_scores'])) {
                $result['detailed_scores'] = [
                    'fluency_coherence' => $score, 'lexical_resource' => $score,
                    'grammatical_range' => $score, 'pronunciation' => $score
                ];
            }
            return $result;
        } else {
            return ['error' => 'Lỗi chấm điểm AI.'];
        }
    }
}
?>