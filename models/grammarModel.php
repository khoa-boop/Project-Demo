<?php
class Grammar {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAllGrammar() {
        $stmt = $this->pdo->query("SELECT id, title, description, affirmative, negative, question, signs, notes, practice, image_url, category FROM grammar ORDER BY created_at DESC");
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

    public function addGrammar($title, $description, $affirmative, $negative, $question, $signs, $notes, $practice, $image_url, $category) {
        $stmt = $this->pdo->prepare("INSERT INTO grammar (title, description, affirmative, negative, question, signs, notes, practice, image_url, category) VALUES (:title, :description, :affirmative, :negative, :question, :signs, :notes, :practice, :image_url, :category)");
        $stmt->execute([
            ':title' => $title,
            ':description' => $description,
            ':affirmative' => $affirmative,
            ':negative' => $negative,
            ':question' => $question,
            ':signs' => $signs,
            ':notes' => $notes,
            ':practice' => $practice,
            ':image_url' => $image_url,
            ':category' => $category
        ]);
    }

    public function updateGrammar($id, $title, $description, $affirmative, $negative, $question, $signs, $notes, $practice, $image_url, $category) {
        $stmt = $this->pdo->prepare("UPDATE grammar SET title = :title, description = :description, affirmative = :affirmative, negative = :negative, question = :question, signs = :signs, notes = :notes, practice = :practice, image_url = :image_url, category = :category WHERE id = :id");
        $stmt->execute([
            ':id' => $id,
            ':title' => $title,
            ':description' => $description,
            ':affirmative' => $affirmative,
            ':negative' => $negative,
            ':question' => $question,
            ':signs' => $signs,
            ':notes' => $notes,
            ':practice' => $practice,
            ':image_url' => $image_url,
            ':category' => $category
        ]);
    }

    public function deleteGrammar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM grammar WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    // ... (Các hàm cũ) ...

    // [MỚI] Lưu kết quả làm bài ngữ pháp
    public function saveResult($userId, $lessonId, $score) {
        try {
            $sql = "INSERT INTO study_results (user_id, skill_type, item_id, score, total_questions) 
                    VALUES (:uid, 'grammar', :iid, :score, 1)"; // Grammar bài tập đơn nên total=1
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':uid' => $userId,
                ':iid' => $lessonId,
                ':score' => $score
            ]);
        } catch (Exception $e) {
            return false;
        }
    }

}
?>
