<?php
class AccountModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // --- 1. AUTHENTICATION & USER INFO ---

    // Kiểm tra user tồn tại
    public function userExists($username, $email) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :u OR email = :e");
        $stmt->execute([':u' => $username, ':e' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    // Đăng ký tài khoản mới (Đã cập nhật để nhận target_level)
    public function register($username, $email, $password, $avatar, $targetLevel = 'A1') {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Nếu không có avatar thì tạo avatar mặc định
            if (empty($avatar)) {
                $avatar = "https://ui-avatars.com/api/?name=" . urlencode($username) . "&background=random";
            }

            // SQL: Thay 'A1' cứng bằng tham số :lvl
            $sql = "INSERT INTO users (username, email, password, role, avatar, target_level) 
                    VALUES (:u, :e, :p, 'user', :a, :lvl)";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':u' => $username, 
                ':e' => $email, 
                ':p' => $hashedPassword, 
                ':a' => $avatar,
                ':lvl' => $targetLevel // Truyền giá trị level vào đây
            ]);
        } catch (PDOException $e) {
            // Ghi log lỗi để debug nếu cần
            error_log("Register Error: " . $e->getMessage());
            return false;
        }
    }

    // Lấy user để login
    public function getUserByLogin($identifier) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = :id OR email = :id");
        $stmt->execute([':id' => $identifier]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy user theo ID
    public function getUserById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

   public function getUserInfo($user_id) {
        // Thêm current_level vào câu SELECT
        $stmt = $this->pdo->prepare("SELECT id, username, email, avatar, role, created_at, bio, target_level, current_level FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- 2. GOOGLE LOGIN ---
    public function handleGoogleUser($googleData) {
        try {
            $email = $googleData['email'];
            $googleId = $googleData['sub']; 
            $picture = $googleData['picture'];
            
            // Kiểm tra email
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // User ĐÃ tồn tại -> Cập nhật Google ID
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
                // User CHƯA tồn tại -> Tạo mới
                $baseName = explode('@', $email)[0];
                $newUsername = $baseName . rand(100, 999);

                $stmt = $this->pdo->prepare("INSERT INTO users (username, email, google_id, avatar, role, password, target_level) VALUES (:u, :e, :gid, :avt, 'user', NULL, 'A1')");
                $stmt->execute([
                    ':u' => $newUsername, ':e' => $email, 
                    ':gid' => $googleId, ':avt' => $picture
                ]);
                return $this->getUserById($this->pdo->lastInsertId());
            }
        } catch (PDOException $e) {
            return false;
        }
    }

    // --- 3. PROFILE UPDATES ---

    // Cập nhật thông tin cá nhân (Bio, Level, Avatar)
    public function updateProfile($user_id, $avatarPath, $bio, $targetLevel) {
        try {
            $sql = "UPDATE users SET bio = :bio, target_level = :lvl";
            $params = [':bio' => $bio, ':lvl' => $targetLevel, ':id' => $user_id];
            
            if ($avatarPath) {
                $sql .= ", avatar = :avatar";
                $params[':avatar'] = $avatarPath;
            }
            
            $sql .= " WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (Exception $e) {
            error_log("Update Profile Error: " . $e->getMessage());
            return false;
        }
    }

    // Đổi mật khẩu
    public function changePassword($user_id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->pdo->prepare("UPDATE users SET password = :p WHERE id = :id");
        return $stmt->execute([':p' => $hash, ':id' => $user_id]);
    }

    // --- 4. STATISTICS & HISTORY ---

    // Lấy thống kê tổng quan (Dashboard)
    public function getStats($user_id) {
        $sql = "SELECT skill_type, COUNT(*) as count, SUM(score) as total_score 
                FROM study_results 
                WHERE user_id = :uid 
                GROUP BY skill_type";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy chi tiết lịch sử học tập (Dùng cho Modal)
    public function getHistoryDetail($userId, $skill) {
        $sql = "";
        
        if ($skill === 'vocabulary') {
            $sql = "SELECT v.word as title, v.meaning as subtitle, s.completed_at 
                    FROM study_results s
                    JOIN vocabulary v ON s.item_id = v.id
                    WHERE s.user_id = :uid AND s.skill_type = 'vocab_word'
                    ORDER BY s.completed_at DESC";
        } 
        elseif ($skill === 'reading') {
            $sql = "SELECT r.title, CONCAT('Điểm: ', s.score, '/', s.total_questions) as subtitle, s.completed_at 
                    FROM study_results s
                    JOIN reading_tests r ON s.item_id = r.id
                    WHERE s.user_id = :uid AND s.skill_type = 'reading'
                    ORDER BY s.completed_at DESC";
        }
        elseif ($skill === 'listening') {
            $sql = "SELECT l.title as title, CONCAT(s.score, '%') as subtitle, s.completed_at
                    FROM study_results s
                    JOIN listening_exercises l ON s.item_id = l.id
                    WHERE s.user_id = :uid AND s.skill_type = 'listening'
                    ORDER BY s.completed_at DESC";
        }
        elseif ($skill === 'grammar') {
            $sql = "SELECT g.title, '' as subtitle, s.completed_at
                    FROM study_results s
                    JOIN grammar g ON s.item_id = g.id
                    WHERE s.user_id = :uid AND s.skill_type = 'grammar'
                    ORDER BY s.completed_at DESC";
        }
        // [CẬP NHẬT] WRITING: Hiển thị Band Score
        elseif ($skill === 'writing') {
            // Lấy từ study_results join với writing_topics
            $sql = "SELECT w.title, CONCAT('Band ', FORMAT(s.score, 1)) as subtitle, s.completed_at 
                    FROM study_results s
                    JOIN writing_topics w ON s.item_id = w.id
                    WHERE s.user_id = :uid AND s.skill_type = 'writing'
                    ORDER BY s.completed_at DESC";
        }
        // [CẬP NHẬT] SPEAKING: Hiển thị Band Score
        elseif ($skill === 'speaking') {
            $sql = "SELECT sp.title, CONCAT('Band ', FORMAT(s.score, 1)) as subtitle, s.completed_at 
                    FROM study_results s
                    JOIN speaking_topics sp ON s.item_id = sp.id
                    WHERE s.user_id = :uid AND s.skill_type = 'speaking'
                    ORDER BY s.completed_at DESC";
        }

        if ($sql) {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':uid' => $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        return [];
    }

    // Trong file models/AccountModel.php

public function updateUserLevel($userId, $level, $score) {
        try {
            // SỬA: update current_level thay vì target_level
            $sql = "UPDATE users SET current_level = :lvl WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':lvl' => $level,
                ':id' => $userId
            ]);
        } catch (PDOException $e) {
            return false;
        }
}
}
?>