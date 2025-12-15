<?php
class ListeningModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Lấy tất cả (Cho Admin)
    public function getAllExercises() {
        $stmt = $this->pdo->query("SELECT * FROM listening_exercises ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy danh sách Topic + Số lượng bài (Cho User chọn)
    public function getTopicsWithCount($level) {
        $sql = "SELECT topic, COUNT(*) as total 
                FROM listening_exercises 
                WHERE level = ? 
                GROUP BY topic 
                ORDER BY topic";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$level]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy bài tập theo Topic (Cho User luyện)
    public function getExercisesByTopic($level, $topic) {
        $sql = "SELECT * FROM listening_exercises 
                WHERE level = ? AND topic = ? 
                ORDER BY id ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$level, $topic]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- ADMIN: THÊM BÀI ---
    public function add($title, $audio_url, $transcript, $level, $topic) {
        $sql = "INSERT INTO listening_exercises (title, audio_url, transcript, level, topic) 
                VALUES (:t, :a, :tr, :l, :top)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':t' => $title, ':a' => $audio_url, ':tr' => $transcript, 
            ':l' => $level, ':top' => $topic
        ]);
    }

    // --- ADMIN: SỬA BÀI ---
    public function update($id, $title, $audio_url, $transcript, $level, $topic) {
        $sql = "UPDATE listening_exercises SET title=:t, transcript=:tr, level=:l, topic=:top";
        $params = [':t' => $title, ':tr' => $transcript, ':l' => $level, ':top' => $topic, ':id' => $id];
        
        if ($audio_url) {
            $sql .= ", audio_url=:a";
            $params[':a'] = $audio_url;
        }
        
        $sql .= " WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    // --- ADMIN: XÓA BÀI ---
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM listening_exercises WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    // Lấy 1 bài theo ID (để sửa)
    public function getExerciseById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM listening_exercises WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ... (Các hàm cũ) ...

    // [MỚI] Lưu kết quả Listening
    public function saveResult($userId, $exerciseId, $score) {
        // Listening Dictation tính điểm theo %, nên total_questions ta để là 100 cho dễ hiểu
        $sql = "INSERT INTO study_results (user_id, skill_type, item_id, score, total_questions) 
                VALUES (:uid, 'listening', :iid, :score, 100)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':uid' => $userId,
            ':iid' => $exerciseId,
            ':score' => $score
        ]);
    }

}
?>