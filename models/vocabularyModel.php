<?php
class VocabularyModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    // --- 1. LẤY DỮ LIỆU ---
    public function getAllVocab() {
        $stmt = $this->pdo->query("SELECT * FROM vocabulary ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVocabByTopic($category) {
        $stmt = $this->pdo->prepare("SELECT * FROM vocabulary WHERE category = :category");
        $stmt->execute([':category' => $category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // --- 2. QUẢN TRỊ (ADMIN CRUD) ---
    public function add($word, $meaning, $ipa, $example, $image_url, $category, $audio_url, $word_type) {
        try {
            $sql = "INSERT INTO vocabulary (word, meaning, ipa, example, image_url, category, audio_url, word_type) 
                    VALUES (:w, :m, :i, :e, :img, :c, :au, :wt)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':w' => $word, ':m' => $meaning, ':i' => $ipa, ':e' => $example, 
                ':img' => $image_url, ':c' => $category, ':au' => $audio_url, ':wt' => $word_type
            ]);
        } catch (PDOException $e) { return false; }
    }

    public function update($id, $word, $meaning, $ipa, $example, $image_url, $category, $audio_url, $word_type) {
        try {
            $sql = "UPDATE vocabulary SET word=:w, meaning=:m, ipa=:i, example=:e, category=:c, word_type=:wt";
            $params = [
                ':w' => $word, ':m' => $meaning, ':i' => $ipa, ':e' => $example, 
                ':c' => $category, ':wt' => $word_type, ':id' => $id
            ];
            
            if (!empty($image_url)) { $sql .= ", image_url=:img"; $params[':img'] = $image_url; }
            if (!empty($audio_url)) { $sql .= ", audio_url=:au"; $params[':au'] = $audio_url; }
            
            $sql .= " WHERE id=:id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) { return false; }
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM vocabulary WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // --- 3. LƯU TIẾN ĐỘ HỌC (USER PROGRESS) ---
    
    // Hàm này được gọi khi User lật thẻ (AJAX)
    // Lưu với skill_type = 'vocab_word' để Dashboard đếm được từng từ
    public function saveWordProgress($userId, $vocabId, $status) {
        try {
            if ($status) {
                // Kiểm tra xem đã lưu chưa để tránh trùng lặp
                $check = $this->pdo->prepare("SELECT id FROM study_results WHERE user_id=? AND skill_type='vocab_word' AND item_id=?");
                $check->execute([$userId, $vocabId]);
                
                if ($check->rowCount() == 0) {
                    // Chưa có -> Thêm mới
                    $sql = "INSERT INTO study_results (user_id, skill_type, item_id, score, total_questions) 
                            VALUES (?, 'vocab_word', ?, 100, 1)";
                    $this->pdo->prepare($sql)->execute([$userId, $vocabId]);
                }
            } else {
                // Nếu User bỏ đánh dấu -> Xóa khỏi DB
                $sql = "DELETE FROM study_results WHERE user_id=? AND skill_type='vocab_word' AND item_id=?";
                $this->pdo->prepare($sql)->execute([$userId, $vocabId]);
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
?>