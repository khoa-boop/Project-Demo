<?php
require_once 'models/ReadingModel.php';
require_once 'models/AccountModel.php'; // [MỚI]
require_once 'helpers/Auth.php';

class ReadingController {
    private $model;
    private $accountModel; // [MỚI]

    public function __construct($pdo) {
        $this->model = new ReadingModel($pdo);
        $this->accountModel = new AccountModel($pdo); // [MỚI]
    }

    public function index() {
        if (Auth::isAdmin()) {
            $tests = $this->model->getAll();
            include 'views/reading/admin_list.php';
        } else {
            $level = isset($_GET['level']) ? strtoupper($_GET['level']) : 'A1';
            $allowed = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];
            if (!in_array($level, $allowed)) $level = 'A1';
            $tests = $this->model->getAllByLevel($level);
            include 'views/reading/topic.php';
        }
    }

    public function levels() {
        include 'views/reading/levels.php';
    }

    // [LOGIC MỚI] Test + XP Reward
    public function test() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $test = $this->model->getById($id);

        if (!$test) { header("Location: index.php?page=reading"); exit; }

        $score = 0;
        $total = 0;
        $isSubmitted = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_test'])) {
            $isSubmitted = true;
            $questions = json_decode($test['questions'], true);
            $total = count($questions);

            foreach ($questions as $i => $q) {
                if (isset($_POST["q$i"]) && (int)$_POST["q$i"] === (int)$q['correct']) {
                    $score++;
                }
            }

            if (isset($_SESSION['user_id'])) {
                $this->model->saveResult($_SESSION['user_id'], $id, $score, $total);

                // [LOGIC XP MỚI] Nếu làm đúng > 50% số câu -> Cộng 30 XP
                if ($total > 0 && ($score / $total) >= 0.5) {
                    $this->accountModel->updateXP($_SESSION['user_id'], XP_REWARDS['READING_PASS']);
                }
            }
        }

        include 'views/reading/test.php';
    }

    // ... (Các hàm Admin Add/Edit/Delete giữ nguyên) ...
    public function add() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $thumb = $this->handleUpload();
            $questionsJSON = $_POST['questions_json'];
            $this->model->add($_POST['title'], $_POST['passage'], $questionsJSON, $_POST['level'], $thumb);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Thêm bài đọc thành công!']; header("Location: index.php?page=reading"); exit;
        }
    }
    public function edit() {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $thumb = $this->handleUpload();
            $questionsJSON = $_POST['questions_json'];
            $this->model->update($_POST['id'], $_POST['title'], $_POST['passage'], $questionsJSON, $_POST['level'], $thumb);
            $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Cập nhật thành công!']; header("Location: index.php?page=reading"); exit;
        }
    }
    public function delete() {
        Auth::requireAdmin();
        if (isset($_GET['id'])) { $this->model->delete($_GET['id']); $_SESSION['flash_msg'] = ['type' => 'success', 'text' => 'Đã xóa bài đọc!']; }
        header("Location: index.php?page=reading"); exit;
    }
    private function handleUpload() {
        if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == 0) {
            $dir = 'assets/reading_thumbnails/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $name = time() . '_' . basename($_FILES['thumbnail']['name']);
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $dir . $name)) return $name;
        }
        return null;
    }
}
?>