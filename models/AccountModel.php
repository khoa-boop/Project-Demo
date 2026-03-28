<?php
class AccountModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // --- 1. AUTHENTICATION & USER INFO ---
    public function userExists($username, $email) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :u OR email = :e");
        $stmt->execute([':u' => $username, ':e' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    public function register($username, $email, $password, $avatar, $targetLevel = 'A1') {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            if (empty($avatar)) {
                $avatar = "https://ui-avatars.com/api/?name=" . urlencode($username) . "&background=random";
            }
            $sql = "INSERT INTO users (username, email, password, role, avatar, target_level, xp) 
                    VALUES (:u, :e, :p, 'user', :a, :lvl, 0)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':u' => $username, ':e' => $email, ':p' => $hashedPassword, 
                ':a' => $avatar, ':lvl' => $targetLevel
            ]);
        } catch (PDOException $e) {
            error_log("Register Error: " . $e->getMessage());
            return false;
        }
    }

    public function getUserByLogin($identifier) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :id OR email = :id");
        $stmt->execute([':id' => $identifier]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUserInfo($user_id) {
        $stmt = $this->pdo->prepare("SELECT id, username, email, avatar, role, created_at, bio, target_level, current_level, xp FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateXP($userId, $amount) {
        try {
            $sql = "UPDATE users SET xp = GREATEST(0, xp + :amt) WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':amt' => $amount, ':id' => $userId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // --- [MỚI] HÀM LƯU KẾT QUẢ HỌC TẬP ---
    public function saveStudyResult($userId, $itemId, $skillType, $score, $totalQuestions = 100) {
        try {
            // Insert kết quả vào bảng study_results
            $sql = "INSERT INTO study_results (user_id, item_id, skill_type, score, total_questions, completed_at) 
                    VALUES (:uid, :iid, :skill, :score, :total, NOW())";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':uid' => $userId,
                ':iid' => $itemId,
                ':skill' => $skillType,
                ':score' => $score,
                ':total' => $totalQuestions
            ]);
        } catch (PDOException $e) {
            // Có thể log lỗi nếu cần
            return false;
        }
    }

    // --- 2. GOOGLE LOGIN & PROFILE ---
    public function handleGoogleUser($googleData) {
        try {
            $email = $googleData['email'];
            $googleId = $googleData['sub']; 
            $picture = $googleData['picture'];
            
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $sql = "UPDATE users SET google_id = :gid";
                $params = [':gid' => $googleId, ':id' => $user['id']];
                if (empty($user['avatar'])) {
                    $sql .= ", avatar = :avt";
                    $params[':avt'] = $picture;
                }
                $sql .= " WHERE id = :id";
                $this->pdo->prepare($sql)->execute($params);
                return $this->getUserById($user['id']);
            } else {
                $baseName = explode('@', $email)[0];
                $newUsername = $baseName . rand(100, 999);
                $stmt = $this->pdo->prepare("INSERT INTO users (username, email, google_id, avatar, role, password, target_level, xp) VALUES (:u, :e, :gid, :avt, 'user', NULL, 'A1', 0)");
                $stmt->execute([':u' => $newUsername, ':e' => $email, ':gid' => $googleId, ':avt' => $picture]);
                return $this->getUserById($this->pdo->lastInsertId());
            }
        } catch (PDOException $e) { return false; }
    }

    public function updateProfile($user_id, $avatarPath, $bio, $targetLevel) {
        try {
            $sql = "UPDATE users SET bio = :bio, target_level = :lvl";
            $params = [':bio' => $bio, ':lvl' => $targetLevel, ':id' => $user_id];
            if ($avatarPath) {
                $sql .= ", avatar = :avatar";
                $params[':avatar'] = $avatarPath;
            }
            $sql .= " WHERE id = :id";
            return $this->pdo->prepare($sql)->execute($params);
        } catch (Exception $e) { return false; }
    }

    public function changePassword($user_id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = :p WHERE id = :id");
        return $stmt->execute([':p' => $hash, ':id' => $user_id]);
    }

    public function updateUserLevel($userId, $level, $score) {
        try {
            $sql = "UPDATE users SET current_level = :lvl WHERE id = :id";
            return $this->pdo->prepare($sql)->execute([':lvl' => $level, ':id' => $userId]);
        } catch (PDOException $e) { return false; }
    }

    // --- 4. STATISTICS & HISTORY ---
    public function getStats($user_id) {
        $sql = "SELECT skill_type, COUNT(*) as count, SUM(score) as total_score 
                FROM study_results 
                WHERE user_id = :uid 
                GROUP BY skill_type";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getHistoryDetail($userId, $skill) {
        $sql = "";
        if ($skill === 'vocabulary') {
            $sql = "SELECT v.word as title, v.meaning as subtitle, s.completed_at FROM study_results s JOIN vocabulary v ON s.item_id = v.id WHERE s.user_id = :uid AND s.skill_type = 'vocab_word' ORDER BY s.completed_at DESC";
        } elseif ($skill === 'reading') {
            $sql = "SELECT r.title, CONCAT('Điểm: ', s.score, '/', s.total_questions) as subtitle, s.completed_at FROM study_results s JOIN reading_tests r ON s.item_id = r.id WHERE s.user_id = :uid AND s.skill_type = 'reading' ORDER BY s.completed_at DESC";
        } elseif ($skill === 'listening') {
            $sql = "SELECT l.title as title, CONCAT(s.score, '%') as subtitle, s.completed_at FROM study_results s JOIN listening_exercises l ON s.item_id = l.id WHERE s.user_id = :uid AND s.skill_type = 'listening' ORDER BY s.completed_at DESC";
        } elseif ($skill === 'grammar') {
            $sql = "SELECT g.title, '' as subtitle, s.completed_at FROM study_results s JOIN grammar g ON s.item_id = g.id WHERE s.user_id = :uid AND s.skill_type = 'grammar' ORDER BY s.completed_at DESC";
        } elseif ($skill === 'writing') {
            // [CẬP NHẬT] Query cho Writing
            $sql = "SELECT w.title, CONCAT('Band ', FORMAT(s.score, 1)) as subtitle, s.completed_at FROM study_results s JOIN writing_topics w ON s.item_id = w.id WHERE s.user_id = :uid AND s.skill_type = 'writing' ORDER BY s.completed_at DESC";
        } elseif ($skill === 'speaking') {
            // [CẬP NHẬT] Query cho Speaking
            $sql = "SELECT sp.title, CONCAT('Band ', FORMAT(s.score, 1)) as subtitle, s.completed_at FROM study_results s JOIN speaking_topics sp ON s.item_id = sp.id WHERE s.user_id = :uid AND s.skill_type = 'speaking' ORDER BY s.completed_at DESC";
        }

        if ($sql) {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    }
}
?>