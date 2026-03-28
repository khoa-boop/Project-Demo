<?php
require_once 'models/AccountModel.php'; 

class PlacementController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new AccountModel($pdo);
    }

    // --- 1. HIỂN THỊ BẢN ĐỒ (MAP) ---
    public function index() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user_id'])) { header('Location: index.php?page=login'); exit; }

        $user = $this->userModel->getUserInfo($_SESSION['user_id']);
        $currentLevel = $user['current_level'] ?? 'A1';
        $currentXP = $user['xp'] ?? 0;

        include 'views/placement/map.php';
    }

    // --- 2. VÀO PHÒNG THI (BOSS FIGHT MODE) ---
    public function take_test() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user_id'])) { 
            header('Location: index.php?page=login'); exit; 
        }

        $userId = $_SESSION['user_id'];
        $user = $this->userModel->getUserInfo($userId);
        $currentLvl = $user['current_level'] ?? 'A1';
        $xp = $user['xp'] ?? 0;

        // Xử lý Logic Replay (Đấu lại)
        $requestedTarget = $_GET['target'] ?? null;
        $isReplay = false;
        
        // Đảm bảo LEVEL_MAP trong config của bạn đã có key 'C2'
        $levels = array_keys(LEVEL_MAP); 
        
        if ($requestedTarget) {
            $targetIndex = array_search($requestedTarget, $levels);
            $currentIndex = array_search($currentLvl, $levels);

            if ($targetIndex !== false && $targetIndex <= $currentIndex + 1) {
                $nextLvl = $requestedTarget;
                if ($targetIndex <= $currentIndex) $isReplay = true;
            } else {
                $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => "Bạn chưa mở khóa Boss này!"];
                header("Location: index.php?page=placement");
                exit;
            }
        } else {
            $key = array_search($currentLvl, $levels);
            $nextLvl = ($key !== false && isset($levels[$key + 1])) ? $levels[$key + 1] : null;
        }

        if (!$nextLvl) {
            // Trường hợp người dùng đã ở Max Level (C2) và bấm thi tiếp mà không chọn target
            // Mặc định cho đấu lại Boss cuối (C2)
            if ($currentLvl == 'C2') {
                $nextLvl = 'C2';
                $isReplay = true;
            } else {
                $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Bạn đã đạt đỉnh cao danh vọng!'];
                header("Location: index.php?page=placement");
                exit;
            }
        }

        if (!$isReplay) {
            $reqXP = LEVEL_MAP[$nextLvl]['xp_required'];
            if ($xp < $reqXP) {
                $_SESSION['flash_msg'] = ['type' => 'danger', 'text' => "Chưa đủ XP đánh Boss! Cần " . number_format($reqXP) . " XP."];
                header("Location: index.php?page=placement");
                exit;
            }
        }

        // --- A. CHUẨN BỊ DỮ LIỆU BOSS ---
        $bossImages = [
            'A1' => 'https://cdn-icons-png.flaticon.com/512/14993/14993329.png', // Egg/Baby (Mới bắt đầu)
            'B1' => 'https://cdn-icons-png.flaticon.com/512/8352/8352429.png', // Goblin
            'A2' => 'https://cdn-icons-png.flaticon.com/512/1236/1236413.png', // Slime
            'B2' => 'https://cdn-icons-png.flaticon.com/512/1137/1137128.png', // Monster
            'C1' => 'https://cdn-icons-png.flaticon.com/512/1016/1016742.png', // Dragon
            'C2' => 'https://cdn-icons-png.flaticon.com/512/16493/16493652.png', // Void Lord
        ];

        $bossNames = [
            'A1' => 'Tân Binh (Rookie)',
            'A2' => 'Yêu Tinh (Goblin)',
            'B1' => 'Quái Vật Nhầy (Slime)',
            'B2' => 'Quái Vật Xúc Tu (Monster)',
            'C1' => 'Hỏa Long (Dragon)',
            'C2' => 'Chúa Tể Hư Không (Void Lord)',
        ];
        
        $bossData = [
            'name' => $bossNames[$nextLvl] ?? (LEVEL_MAP[$nextLvl]['boss'] ?? 'Unknown Boss'),
            'hp'   => 100, 
            'image' => $bossImages[$nextLvl] ?? 'https://cdn-icons-png.flaticon.com/512/166/166344.png',
            'bg_color' => ($nextLvl == 'C2') ? '#000000' : '#2c3e50',
            'level_target' => $nextLvl,
            'is_replay' => $isReplay
        ];

        // --- B. NGÂN HÀNG CÂU HỎI (QUESTION BANK) ---
        $questionBank = [
            // --- LEVEL A1 (Mới bắt đầu - Basic Grammar & Vocab) ---
            'A1' => [
                ['q' => 'Hello. I ___ to meet you.', 'opts' => ['am', 'is', 'are', 'be'], 'correct' => 0],
                ['q' => '___ is your name?', 'opts' => ['Who', 'What', 'Where', 'How'], 'correct' => 1],
                ['q' => 'This is my brother. ___ name is John.', 'opts' => ['Her', 'His', 'He', 'She'], 'correct' => 1],
                ['q' => 'They ___ from Vietnam.', 'opts' => ['is', 'am', 'are', 'be'], 'correct' => 2],
                ['q' => 'I usually get up ___ 6 o\'clock.', 'opts' => ['on', 'in', 'at', 'to'], 'correct' => 2],
                ['q' => '___ you like apple juice?', 'opts' => ['Do', 'Does', 'Are', 'Is'], 'correct' => 0],
                ['q' => 'She ___ a teacher.', 'opts' => ['is', 'are', 'am', 'be'], 'correct' => 0],
                ['q' => 'There are two ___ in the room.', 'opts' => ['cat', 'cats', 'cates', 'catts'], 'correct' => 1],
                ['q' => '___ old are you?', 'opts' => ['Who', 'What', 'How', 'Where'], 'correct' => 2],
                ['q' => 'Goodbye! See you ___.', 'opts' => ['later', 'yesterday', 'last week', 'ago'], 'correct' => 0],
            ],

            // --- LEVEL A2 ---
            'A2' => [
                ['q' => 'Choose the noun: "The ___ runs fast."', 'opts' => ['quickly', 'run', 'cat', 'blue'], 'correct' => 2],
                ['q' => 'I ___ watching TV now.', 'opts' => ['is', 'are', 'am', 'be'], 'correct' => 2],
                ['q' => 'She ___ not like coffee.', 'opts' => ['do', 'does', 'is', 'are'], 'correct' => 1],
                ['q' => 'We go to school ___ bus.', 'opts' => ['on', 'in', 'by', 'at'], 'correct' => 2],
                ['q' => 'Where ___ you yesterday?', 'opts' => ['was', 'were', 'is', 'are'], 'correct' => 1],
                ['q' => '___ you help me please?', 'opts' => ['Can', 'Do', 'Are', 'Have'], 'correct' => 0],
                ['q' => 'He is the ___ student in class.', 'opts' => ['tall', 'taller', 'tallest', 'tallly'], 'correct' => 2],
                ['q' => 'My father is a doctor. ___ works in a hospital.', 'opts' => ['He', 'She', 'It', 'They'], 'correct' => 0],
                ['q' => 'Look! It is ___.', 'opts' => ['rain', 'rains', 'raining', 'rained'], 'correct' => 2],
                ['q' => 'Opposite of "Happy"?', 'opts' => ['Sad', 'Good', 'Nice', 'Hungry'], 'correct' => 0],
            ],

            // --- LEVEL B1 ---
            'B1' => [
                ['q' => 'I have lived here ___ 2010.', 'opts' => ['for', 'since', 'in', 'ago'], 'correct' => 1],
                ['q' => 'If it rains, we ___ at home.', 'opts' => ['stay', 'will stay', 'stayed', 'staying'], 'correct' => 1],
                ['q' => 'You ___ smoke here. It is forbidden.', 'opts' => ['must not', 'don\'t have to', 'should not', 'need not'], 'correct' => 0],
                ['q' => 'This car is ___ than that one.', 'opts' => ['expensive', 'more expensive', 'expensiver', 'most expensive'], 'correct' => 1],
                ['q' => 'She enjoys ___ books.', 'opts' => ['read', 'to read', 'reading', 'reads'], 'correct' => 2],
                ['q' => 'I was sleeping when the phone ___.', 'opts' => ['ring', 'rings', 'rang', 'rung'], 'correct' => 2],
                ['q' => 'Have you ___ been to Paris?', 'opts' => ['ever', 'never', 'yet', 'just'], 'correct' => 0],
                ['q' => 'I look forward ___ you.', 'opts' => ['see', 'to see', 'to seeing', 'seeing'], 'correct' => 2],
                ['q' => 'The book ___ was written by JK Rowling.', 'opts' => ['who', 'which', 'where', 'whose'], 'correct' => 1],
                ['q' => 'He gave up ___ two years ago.', 'opts' => ['smoke', 'to smoke', 'smoking', 'smoked'], 'correct' => 2],
            ],

            // --- LEVEL B2 ---
            'B2' => [
                ['q' => 'If I ___ you, I would accept the offer.', 'opts' => ['was', 'were', 'am', 'be'], 'correct' => 1],
                ['q' => 'The house ___ built in 1990.', 'opts' => ['is', 'was', 'has been', 'had been'], 'correct' => 1],
                ['q' => 'I suggest that he ___ a doctor immediately.', 'opts' => ['see', 'sees', 'saw', 'seeing'], 'correct' => 0],
                ['q' => 'Unless you ___, you will be late.', 'opts' => ['hurry', 'don\'t hurry', 'will hurry', 'hurried'], 'correct' => 0],
                ['q' => 'She is responsible ___ the project.', 'opts' => ['of', 'for', 'with', 'to'], 'correct' => 1],
                ['q' => 'The meeting was called ___ due to the storm.', 'opts' => ['on', 'off', 'in', 'out'], 'correct' => 1],
                ['q' => 'I wish I ___ harder for the exam.', 'opts' => ['study', 'have studied', 'had studied', 'studied'], 'correct' => 2],
                ['q' => 'By the time we arrived, the film ___.', 'opts' => ['started', 'has started', 'had started', 'starts'], 'correct' => 2],
                ['q' => 'Despite ___ tired, he finished the work.', 'opts' => ['be', 'being', 'he was', 'was'], 'correct' => 1],
                ['q' => 'It\'s high time we ___ home.', 'opts' => ['go', 'went', 'gone', 'going'], 'correct' => 1],
            ],

            // --- LEVEL C1 ---
            'C1' => [
                ['q' => 'Not only ___ beautiful, but she is also intelligent.', 'opts' => ['she is', 'is she', 'she was', 'was she'], 'correct' => 1],
                ['q' => 'Rarely ___ such a magnificent view.', 'opts' => ['have I seen', 'I have seen', 'did I see', 'I saw'], 'correct' => 0],
                ['q' => 'It is vital that the document ___ signed immediately.', 'opts' => ['be', 'is', 'was', 'were'], 'correct' => 0],
                ['q' => 'He was caught red-___ stealing the money.', 'opts' => ['faced', 'handed', 'eyed', 'armed'], 'correct' => 1],
                ['q' => 'Had I known about the party, I ___ there.', 'opts' => ['would be', 'will be', 'would have been', 'had been'], 'correct' => 2],
                ['q' => 'The plan is subject to ___ by the committee.', 'opts' => ['approve', 'approval', 'approving', 'approved'], 'correct' => 1],
                ['q' => '___ it rain, the event will be cancelled.', 'opts' => ['Should', 'If', 'Unless', 'Had'], 'correct' => 0],
                ['q' => 'No sooner had he arrived ___ the phone rang.', 'opts' => ['when', 'than', 'then', 'that'], 'correct' => 1],
                ['q' => 'She has a ___ for languages.', 'opts' => ['flair', 'flare', 'flyer', 'floor'], 'correct' => 0],
                ['q' => 'Under no circumstances ___ you open this door.', 'opts' => ['should', 'you should', 'you must', 'must'], 'correct' => 0],
            ],

            // --- LEVEL C2 ---
            'C2' => [
                ['q' => '___, the project was a resounding success.', 'opts' => ['Be that as it may', 'By and large', 'All in all', 'To all intents and purposes'], 'correct' => 3],
                ['q' => 'Were it ___ for his help, we wouldn\'t have succeeded.', 'opts' => ['not', 'no', 'never', 'none'], 'correct' => 0],
                ['q' => 'He was ___ aback by her sudden resignation.', 'opts' => ['taken', 'thrown', 'drawn', 'moved'], 'correct' => 0],
                ['q' => 'There is a huge ___ between the two versions of the story.', 'opts' => ['discrepancy', 'distraction', 'diversion', 'dispersion'], 'correct' => 0],
                ['q' => 'I don\'t think you can ___ for his integrity.', 'opts' => ['support', 'vouch', 'back', 'stand'], 'correct' => 1],
                ['q' => 'Little ___ he know that the police were watching him.', 'opts' => ['did', 'does', 'has', 'was'], 'correct' => 0],
                ['q' => 'It is rumored that the CEO is on the ___ of resigning.', 'opts' => ['rim', 'verge', 'border', 'edge'], 'correct' => 1],
                ['q' => 'She didn\'t turn a ___ when he shouted at her.', 'opts' => ['hair', 'head', 'hand', 'leaf'], 'correct' => 0],
                ['q' => 'Whatever the outcome, we must ___ the consequences.', 'opts' => ['confront', 'encounter', 'face', 'meet'], 'correct' => 2],
                ['q' => 'He is regarded as the ___ of the modern art movement.', 'opts' => ['epiphany', 'epitome', 'epitaph', 'epigram'], 'correct' => 1],
            ]
        ];

        // Lấy bộ câu hỏi tương ứng
        // Nếu không tìm thấy, mặc định lấy bộ A2
        $rawQuestions = $questionBank[$nextLvl] ?? $questionBank['A2'];

        // Xáo trộn câu hỏi
        shuffle($rawQuestions);
        
        // Lấy 10 câu đầu tiên
        $questions = array_slice($rawQuestions, 0, 10);

        // Load giao diện Game
        include 'views/placement/boss_fight.php';
    }

    // --- 3. XỬ LÝ KHI THẮNG BOSS (GỌI QUA AJAX) ---
    public function win_boss() {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = $_SESSION['user_id'];
            $nextLevel = $_POST['level'] ?? 'A2'; 
            
            $user = $this->userModel->getUserInfo($userId);
            $currentLevel = $user['current_level'] ?? 'A1';
            
            $levels = array_keys(LEVEL_MAP);
            $currentIndex = array_search($currentLevel, $levels);
            $nextIndex = array_search($nextLevel, $levels);

            if ($nextIndex !== false && $nextIndex > $currentIndex) {
                // Thăng hạng
                $this->userModel->updateUserLevel($userId, $nextLevel, 100); 
                $_SESSION['current_level'] = $nextLevel;
                
                if ($nextLevel == 'C2') {
                    $msg = "HUYỀN THOẠI! Bạn đã chinh phục Chúa Tể Hư Không và đạt cấp độ C2 - Proficiency!";
                } else {
                    $msg = "Tuyệt vời! Bạn đã đánh bại Boss và thăng hạng lên $nextLevel.";
                }
                
                $_SESSION['flash_msg'] = ['type' => 'success', 'text' => $msg];
            } else {
                // Đánh lại (Replay)
                $_SESSION['flash_msg'] = ['type' => 'info', 'text' => "Bạn vẫn giữ vững phong độ! Đã đánh bại Boss $nextLevel một lần nữa."];
            }
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid Request']);
        }
        exit; 
    }
}
?>