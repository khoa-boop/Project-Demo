<?php
class WritingModel {
    public $pdo; 
    private $apiKey;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->apiKey = defined('GROQ_API_KEY') ? GROQ_API_KEY : '';
    }

    public function getAllTopics() {
        $stmt = $this->pdo->query("SELECT * FROM writing_topics ORDER BY category DESC, level ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTopicById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM writing_topics WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function analyzeEssayWithGemini($essayContent, $topicQuestion, $taskType, $targetLevel) {
        if (empty($this->apiKey)) return ['error' => 'Chưa cấu hình API Key.'];

        // PROMPT ĐƯỢC NÂNG CẤP: Yêu cầu Song ngữ & Mảng lỗi chi tiết
        $prompt = "
        Role: Strict IELTS Examiner. Target Level: $targetLevel.
        Task: Grade this $taskType essay.
        Question: \"$topicQuestion\"
        Student Essay: \"$essayContent\"
        
        Analyze carefully and return ONLY a valid JSON object (no markdown) with this exact structure:
        {
            \"overall_score\": (float 0-9.0),
            \"criteria\": {
                \"task_response\": (float 0-9),
                \"coherence\": (float 0-9),
                \"lexical\": (float 0-9),
                \"grammar\": (float 0-9)
            },
            \"feedback_en\": \"(General feedback in English - HTML allowed <br>)\",
            \"feedback_vi\": \"(Dịch phần nhận xét trên sang Tiếng Việt - HTML allowed)\",
            \"improved_version\": \"(A rewritten Band 9.0 version)\",
            \"mistakes\": [
                {
                    \"original\": \"(short phrase with error)\",
                    \"fixed\": \"(corrected phrase)\",
                    \"explanation\": \"(Explain why in Vietnamese)\"
                }
            ]
        }
        Limit mistakes to top 5 most important errors.";

        $url = "https://api.groq.com/openai/v1/chat/completions";
        $data = [
            "model" => "llama-3.1-8b-instant", // Hoặc model tốt hơn nếu có
            "messages" => [["role" => "user", "content" => $prompt]],
            "response_format" => ["type" => "json_object"],
            "temperature" => 0.2,
            "max_tokens" => 2500
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Authorization: Bearer " . $this->apiKey, "Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($response, true);
        
        if (isset($json['choices'][0]['message']['content'])) {
            $content = $json['choices'][0]['message']['content'];
            $result = json_decode($content, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                return ['error' => 'Lỗi phân tích JSON từ AI.'];
            }

            // Map dữ liệu để tránh lỗi undefined index
            return [
                'overall_score' => $result['overall_score'] ?? 0,
                'criteria' => [
                    'task_response' => $result['criteria']['task_response'] ?? 0,
                    'coherence' => $result['criteria']['coherence'] ?? 0,
                    'lexical' => $result['criteria']['lexical'] ?? 0,
                    'grammar' => $result['criteria']['grammar'] ?? 0,
                ],
                'feedback_en' => $result['feedback_en'] ?? '',
                'feedback_vi' => $result['feedback_vi'] ?? '',
                'improved_version' => $result['improved_version'] ?? '',
                'mistakes' => $result['mistakes'] ?? []
            ];
        }
        return ['error' => 'AI không phản hồi dữ liệu hợp lệ.'];
    }

    public function saveSubmission($userId, $topicId, $content, $aiResult, $score) {
        try {
            $jsonResult = json_encode($aiResult, JSON_UNESCAPED_UNICODE);
            $stmt = $this->pdo->prepare("INSERT INTO writing_submissions (user_id, topic_id, content, ai_response, score, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$userId, $topicId, $content, $jsonResult, $score]);
            
            // Logic cập nhật tiến độ học tập (giữ nguyên)
            // ...
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>