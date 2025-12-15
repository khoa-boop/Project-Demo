<?php
class ReadingModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lấy tất cả (Admin)
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM reading_tests ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy theo Level (User)
    public function getAllByLevel($level) {
        $stmt = $this->pdo->prepare("SELECT * FROM reading_tests WHERE level = ?");
        $stmt->execute([$level]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM reading_tests WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- ADMIN CRUD ---
    public function add($title, $passage, $questions, $level, $thumbnail) {
        // Tự động đếm số từ
        $word_count = str_word_count(strip_tags($passage));
        
        $sql = "INSERT INTO reading_tests (title, passage, questions, level, thumbnail, word_count) 
                VALUES (:t, :p, :q, :l, :img, :wc)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':t' => $title, ':p' => $passage, ':q' => $questions, 
            ':l' => $level, ':img' => $thumbnail, ':wc' => $word_count
        ]);
    }

    public function update($id, $title, $passage, $questions, $level, $thumbnail) {
        $word_count = str_word_count(strip_tags($passage));
        
        $sql = "UPDATE reading_tests SET title=:t, passage=:p, questions=:q, level=:l, word_count=:wc";
        $params = [':t'=>$title, ':p'=>$passage, ':q'=>$questions, ':l'=>$level, ':wc'=>$word_count, ':id'=>$id];
        
        if ($thumbnail) {
            $sql .= ", thumbnail=:img";
            $params[':img'] = $thumbnail;
        }
        
        $sql .= " WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM reading_tests WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // ... (Các hàm cũ giữ nguyên) ...

    // [MỚI] Lưu kết quả làm bài
    public function saveResult($userId, $testId, $score, $total) {
        try {
            $sql = "INSERT INTO study_results (user_id, skill_type, item_id, score, total_questions) 
                    VALUES (:uid, 'reading', :iid, :score, :total)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':uid' => $userId,
                ':iid' => $testId,
                ':score' => $score,
                ':total' => $total
            ]);
        } catch (Exception $e) {
            // Có thể log lỗi nếu cần
            return false;
        }
    }
}
?>