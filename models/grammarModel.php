<?php
class Grammar {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllGrammar() {
        $stmt = $this->pdo->query("SELECT * FROM grammar ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getGrammarById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM grammar WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAllCategories() {
        $stmt = $this->pdo->query("SELECT DISTINCT category FROM grammar");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // [CẬP NHẬT] Đổi tham số $practice thành $questions
    public function addGrammar($title, $description, $affirmative, $negative, $question, $signs, $notes, $questionsJSON, $image_url, $category) {
        $sql = "INSERT INTO grammar (title, description, affirmative, negative, question, signs, notes, questions, image_url, category) 
                VALUES (:title, :desc, :aff, :neg, :ques, :signs, :notes, :quiz, :img, :cat)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':title' => $title, ':desc' => $description, ':aff' => $affirmative,
            ':neg' => $negative, ':ques' => $question, ':signs' => $signs,
            ':notes' => $notes, ':quiz' => $questionsJSON, // JSON
            ':img' => $image_url, ':cat' => $category
        ]);
    }

    // [CẬP NHẬT]
    public function updateGrammar($id, $title, $description, $affirmative, $negative, $question, $signs, $notes, $questionsJSON, $image_url, $category) {
        $sql = "UPDATE grammar SET title=:title, description=:desc, affirmative=:aff, negative=:neg, question=:ques, 
                signs=:signs, notes=:notes, questions=:quiz, image_url=:img, category=:cat WHERE id=:id";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':id' => $id, ':title' => $title, ':desc' => $description, ':aff' => $affirmative,
            ':neg' => $negative, ':ques' => $question, ':signs' => $signs,
            ':notes' => $notes, ':quiz' => $questionsJSON,
            ':img' => $image_url, ':cat' => $category
        ]);
    }

    public function deleteGrammar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM grammar WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    // [CẬP NHẬT] Lưu điểm số (có thêm tổng số câu)
    public function saveResult($userId, $lessonId, $score, $totalQuestions) {
        try {
            $sql = "INSERT INTO study_results (user_id, skill_type, item_id, score, total_questions) 
                    VALUES (:uid, 'grammar', :iid, :score, :total)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':uid' => $userId, ':iid' => $lessonId, ':score' => $score, ':total' => $totalQuestions
            ]);
        } catch (Exception $e) { return false; }
    }
}
?>